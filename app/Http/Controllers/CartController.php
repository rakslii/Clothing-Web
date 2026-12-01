<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Coupon;
use App\Models\ProductVariant;
use App\Services\CartService;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function __construct(protected CartService $cartService)
    {
    }

    public function index()
    {
        $cart = $this->cartService->getCart();
        $subtotal = $cart->subtotal();
        $discount = $cart->discountAmount();
        $shipping = $subtotal > 0 ? ($subtotal >= 250 ? 0.00 : 12.00) : 0.00;
        $grandTotal = max(0, $subtotal - $discount + $shipping);

        return view('cart.index', compact('cart', 'subtotal', 'discount', 'shipping', 'grandTotal'));
    }

    public function add(Request $request)
    {
        $validated = $request->validate([
            'variant_id' => ['required', 'integer', 'exists:product_variants,id'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:20'],
        ]);

        $variant = ProductVariant::with('product')->findOrFail($validated['variant_id']);
        $quantity = (int) ($validated['quantity'] ?? 1);

        if (! $variant->is_active || ! $variant->product->is_active) {
            return $this->respondError($request, 'This garment variant is no longer available.');
        }

        if ($variant->stock < 1) {
            return $this->respondError($request, 'Selected size & colorway is currently out of stock.');
        }

        try {
            $this->cartService->addItem($variant, $quantity);
        } catch (\RuntimeException $e) {
            return $this->respondError($request, $e->getMessage());
        }

        $bagCount = $this->cartService->getItemCount();

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => "{$variant->product->name} ({$variant->size}) ADDED TO BAG",
                'bag_count' => $bagCount,
            ]);
        }

        return redirect()->route('cart.index')->with('success', "{$variant->product->name} added to your shopping bag.");
    }

    public function update(Request $request, CartItem $cartItem)
    {
        $cart = $this->cartService->getCart();
        if ($cartItem->cart_id !== $cart->id) {
            abort(403);
        }

        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:20'],
        ]);

        $cartItem->load('variant.product');
        if ($validated['quantity'] > $cartItem->variant->stock) {
            return back()->with('error', "Only {$cartItem->variant->stock} units remain in stock.");
        }

        $cartItem->update([
            'quantity' => $validated['quantity'],
            'unit_price' => $cartItem->variant->effective_price,
        ]);

        return back()->with('success', 'Bag quantity updated.');
    }

    public function remove(CartItem $cartItem)
    {
        $cart = $this->cartService->getCart();
        if ($cartItem->cart_id !== $cart->id) {
            abort(403);
        }

        $cartItem->delete();

        return back()->with('success', 'Garment removed from your bag.');
    }

    public function applyCoupon(Request $request)
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:50'],
        ]);

        $cart = $this->cartService->getCart();
        $code = strtoupper(trim($validated['code']));
        $coupon = Coupon::where('code', $code)->first();

        if (! $coupon) {
            return back()->with('error', 'Privilege code not recognized.');
        }

        $error = $coupon->validateForSubtotal($cart->subtotal());
        if ($error !== null) {
            return back()->with('error', $error);
        }

        $cart->update(['coupon_id' => $coupon->id]);

        return back()->with('success', "Privilege code {$coupon->code} applied.");
    }

    public function removeCoupon()
    {
        $cart = $this->cartService->getCart();
        $cart->update(['coupon_id' => null]);

        return back()->with('success', 'Privilege code removed.');
    }

    protected function respondError(Request $request, string $message)
    {
        if ($request->expectsJson()) {
            return response()->json([
                'success' => false,
                'message' => $message,
            ], 422);
        }

        return back()->with('error', $message);
    }
}
