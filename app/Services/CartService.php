<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\ProductVariant;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class CartService
{
    protected function getGuestToken(bool $createIfMissing = true): ?string
    {
        $token = session('void_cart_token');

        if (! $token && $createIfMissing) {
            $token = (string) Str::uuid();
            session(['void_cart_token' => $token]);
        }

        return $token;
    }

    public function getCart(): Cart
    {
        $guestToken = $this->getGuestToken(true);

        if (Auth::check()) {
            $userCart = Cart::with(['items.product.images', 'items.variant', 'coupon'])
                ->where('user_id', Auth::id())
                ->first();

            $sessionCart = Cart::with('items')
                ->whereNull('user_id')
                ->where('session_id', $guestToken)
                ->first();

            if ($sessionCart && $sessionCart->items->isNotEmpty()) {
                if (! $userCart) {
                    $sessionCart->update(['user_id' => Auth::id()]);
                    $userCart = $sessionCart->fresh(['items.product.images', 'items.variant', 'coupon']);
                } else {
                    foreach ($sessionCart->items as $sessionItem) {
                        $existing = $userCart->items->firstWhere('product_variant_id', $sessionItem->product_variant_id);
                        if ($existing) {
                            $existing->update([
                                'quantity' => $existing->quantity + $sessionItem->quantity,
                            ]);
                        } else {
                            $sessionItem->update(['cart_id' => $userCart->id]);
                        }
                    }
                    $sessionCart->delete();
                    $userCart->refresh()->load(['items.product.images', 'items.variant', 'coupon']);
                }
            }

            if ($userCart) {
                return $userCart;
            }

            return Cart::create([
                'user_id' => Auth::id(),
                'session_id' => $guestToken,
            ])->load(['items.product.images', 'items.variant', 'coupon']);
        }

        $cart = Cart::with(['items.product.images', 'items.variant', 'coupon'])
            ->whereNull('user_id')
            ->where('session_id', $guestToken)
            ->first();

        if (! $cart) {
            $cart = Cart::create(['session_id' => $guestToken])
                ->load(['items.product.images', 'items.variant', 'coupon']);
        }

        return $cart;
    }

    public function addItem(ProductVariant $variant, int $quantity = 1): CartItem
    {
        $cart = $this->getCart();
        $variant->loadMissing('product');

        $existing = $cart->items()->where('product_variant_id', $variant->id)->first();
        $newQuantity = ($existing ? $existing->quantity : 0) + $quantity;

        if ($newQuantity > $variant->stock) {
            throw new \RuntimeException("Only {$variant->stock} units available for {$variant->product->name} ({$variant->size} / {$variant->color_name}).");
        }

        if ($existing) {
            $existing->update([
                'quantity' => $newQuantity,
                'unit_price' => $variant->effective_price,
            ]);

            return $existing->fresh();
        }

        return $cart->items()->create([
            'product_id' => $variant->product_id,
            'product_variant_id' => $variant->id,
            'quantity' => $quantity,
            'unit_price' => $variant->effective_price,
        ]);
    }

    public function getItemCount(): int
    {
        if (Auth::check()) {
            $cart = Cart::where('user_id', Auth::id())->first();

            return $cart ? (int) $cart->items()->sum('quantity') : 0;
        }

        $guestToken = $this->getGuestToken(false);
        if (! $guestToken) {
            return 0;
        }

        $cart = Cart::whereNull('user_id')->where('session_id', $guestToken)->first();

        return $cart ? (int) $cart->items()->sum('quantity') : 0;
    }
}
