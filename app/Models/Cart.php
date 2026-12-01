<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cart extends Model
{
    protected $fillable = [
        'user_id',
        'session_id',
        'coupon_id',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function coupon(): BelongsTo
    {
        return $this->belongsTo(Coupon::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(CartItem::class);
    }

    public function subtotal(): float
    {
        return round((float) $this->items->sum(fn ($item) => $item->unit_price * $item->quantity), 2);
    }

    public function discountAmount(): float
    {
        if (! $this->coupon) {
            return 0.0;
        }

        return $this->coupon->calculateDiscount($this->subtotal());
    }

    public function itemCount(): int
    {
        return (int) $this->items->sum('quantity');
    }
}
