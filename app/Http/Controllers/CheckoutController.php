<?php

namespace App\Http\Controllers;

use App\Models\Address;
use App\Models\Coupon;
use App\Models\CouponUsage;
use App\Models\Order;
use App\Models\ProductVariant;
use App\Services\CartService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function __construct(protected CartService $cartService)
    {
    }

    public function index()
    {
        $cart = $this->cartService->getCart();

        if ($cart->items->isEmpty()) {
            return redirect()->route('shop.index')->with('error', 'Your shopping bag is currently empty.');
        }

        $subtotal = $cart->subtotal();
        $discount = $cart->discountAmount();
        $defaultShipping = $subtotal >= 250 ? 0.00 : 12.00;
        $addresses = Auth::check() ? Auth::user()->addresses : collect();

        return view('checkout.index', compact('cart', 'subtotal', 'discount', 'defaultShipping', 'addresses'));
    }

    public function store(Request $request)
    {
        $cart = $this->cartService->getCart();

        if ($cart->items->isEmpty()) {
            return redirect()->route('shop.index')->with('error', 'Your shopping bag is empty.');
        }

        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_email' => ['required', 'email', 'max:255'],
            'customer_phone' => ['required', 'string', 'max:30'],
            'shipping_address' => ['required', 'string', 'max:255'],
            'shipping_city' => ['required', 'string', 'max:100'],
            'shipping_state' => ['nullable', 'string', 'max:100'],
            'shipping_postal_code' => ['required', 'string', 'max:30'],
            'shipping_country' => ['required', 'string', 'max:80'],
            'shipping_method' => ['required', 'in:standard,express'],
            'payment_method' => ['required', 'in:bank_transfer,cod'],
            'coupon_code' => ['nullable', 'string', 'max:50'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'save_address' => ['nullable', 'boolean'],
        ]);

        try {
            $order = DB::transaction(function () use ($cart, $validated) {
                $subtotal = 0.0;
                $orderLines = [];

                foreach ($cart->items as $item) {
                    $variant = ProductVariant::with('product')
                        ->lockForUpdate()
                        ->findOrFail($item->product_variant_id);

                    if (! $variant->is_active || ! $variant->product->is_active) {
                        throw new \RuntimeException("{$variant->product->name} is no longer available.");
                    }

                    if ($variant->stock < $item->quantity) {
                        throw new \RuntimeException("Insufficient stock for {$variant->product->name} ({$variant->size} / {$variant->color_name}). Available: {$variant->stock}.");
                    }

                    $unitPrice = (float) $variant->effective_price;
                    $lineTotal = round($unitPrice * $item->quantity, 2);
                    $subtotal += $lineTotal;

                    $orderLines[] = [
                        'variant' => $variant,
                        'data' => [
                            'product_id' => $variant->product_id,
                            'product_variant_id' => $variant->id,
                            'product_name' => $variant->product->name,
                            'size' => $variant->size,
                            'color_name' => $variant->color_name,
                            'sku' => $variant->sku,
                            'unit_price' => $unitPrice,
                            'quantity' => $item->quantity,
                            'line_total' => $lineTotal,
                        ],
                    ];
                }

                // Determine coupon from explicit form input or cart
                $coupon = null;
                if (! empty($validated['coupon_code'])) {
                    $coupon = Coupon::where('code', strtoupper(trim($validated['coupon_code'])))->lockForUpdate()->first();
                    if (! $coupon) {
                        throw new \RuntimeException('Entered privilege code is invalid.');
                    }
                } elseif ($cart->coupon_id) {
                    $coupon = Coupon::lockForUpdate()->find($cart->coupon_id);
                }

                $discountAmount = 0.0;
                if ($coupon) {
                    $couponError = $coupon->validateForSubtotal($subtotal);
                    if ($couponError !== null) {
                        throw new \RuntimeException($couponError);
                    }
                    $discountAmount = $coupon->calculateDiscount($subtotal);
                }

                $shippingCost = $validated['shipping_method'] === 'express'
                    ? 25.00
                    : ($subtotal >= 250 ? 0.00 : 12.00);

                $grandTotal = round(max(0, $subtotal - $discountAmount + $shippingCost), 2);

                $orderNumber = 'VOID-' . now()->format('Y') . '-' . strtoupper(Str::random(6));

                $order = Order::create([
                    'order_number' => $orderNumber,
                    'user_id' => Auth::id(),
                    'coupon_id' => $coupon?->id,
                    'customer_name' => $validated['customer_name'],
                    'customer_email' => $validated['customer_email'],
                    'customer_phone' => $validated['customer_phone'],
                    'shipping_address' => $validated['shipping_address'],
                    'shipping_city' => $validated['shipping_city'],
                    'shipping_state' => $validated['shipping_state'] ?? null,
                    'shipping_postal_code' => $validated['shipping_postal_code'],
                    'shipping_country' => $validated['shipping_country'],
                    'shipping_method' => $validated['shipping_method'],
                    'payment_method' => $validated['payment_method'],
                    'payment_status' => $validated['payment_method'] === 'bank_transfer' ? 'awaiting_verification' : 'unpaid',
                    'status' => 'pending',
                    'subtotal' => $subtotal,
                    'shipping_cost' => $shippingCost,
                    'discount_amount' => $discountAmount,
                    'grand_total' => $grandTotal,
                    'notes' => $validated['notes'] ?? null,
                    'placed_at' => now(),
                ]);

                foreach ($orderLines as $line) {
                    $order->items()->create($line['data']);
                    $line['variant']->decrement('stock', $line['data']['quantity']);
                    $line['variant']->product->increment('popularity_score', $line['data']['quantity'] * 5);
                }

                if ($coupon && $discountAmount > 0) {
                    $coupon->increment('used_count');
                    CouponUsage::create([
                        'coupon_id' => $coupon->id,
                        'user_id' => Auth::id(),
                        'order_id' => $order->id,
                        'discount_amount' => $discountAmount,
                    ]);
                }

                if (Auth::check() && ! empty($validated['save_address'])) {
                    Address::create([
                        'user_id' => Auth::id(),
                        'label' => 'Checkout Address',
                        'recipient_name' => $validated['customer_name'],
                        'phone' => $validated['customer_phone'],
                        'street_address' => $validated['shipping_address'],
                        'city' => $validated['shipping_city'],
                        'state_province' => $validated['shipping_state'] ?? null,
                        'postal_code' => $validated['shipping_postal_code'],
                        'country' => $validated['shipping_country'],
                        'is_default' => Auth::user()->addresses()->count() === 0,
                    ]);
                }

                $cart->items()->delete();
                $cart->update(['coupon_id' => null]);

                return $order;
            });
        } catch (\RuntimeException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        $recentOrders = session('recent_order_numbers', []);
        $recentOrders[] = $order->order_number;
        session(['recent_order_numbers' => array_unique($recentOrders)]);

        return redirect()->route('checkout.confirmation', $order->order_number);
    }

    public function confirmation(string $orderNumber)
    {
        $order = Order::with(['items', 'coupon'])->where('order_number', $orderNumber)->firstOrFail();

        $allowedBySession = in_array($order->order_number, session('recent_order_numbers', []), true);
        $allowedByUser = Auth::check() && ($order->user_id === Auth::id() || Auth::user()->isAdmin());

        if (! $allowedBySession && ! $allowedByUser) {
            abort(403, 'Unauthorized to inspect this order record.');
        }

        return view('checkout.confirmation', compact('order'));
    }
}
