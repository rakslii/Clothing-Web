<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Coupon extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'description',
        'type',
        'value',
        'min_order_amount',
        'max_discount_amount',
        'usage_limit',
        'used_count',
        'starts_at',
        'expires_at',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'value' => 'decimal:2',
            'min_order_amount' => 'decimal:2',
            'max_discount_amount' => 'decimal:2',
            'starts_at' => 'datetime',
            'expires_at' => 'datetime',
            'is_active' => 'boolean',
        ];
    }

    public function usages(): HasMany
    {
        return $this->hasMany(CouponUsage::class);
    }

    public function validateForSubtotal(float $subtotal): ?string
    {
        if (! $this->is_active) {
            return 'This promotional code is currently inactive.';
        }

        if ($this->starts_at && now()->lt($this->starts_at)) {
            return 'This promotional code is not active yet.';
        }

        if ($this->expires_at && now()->gt($this->expires_at)) {
            return 'This promotional code has expired.';
        }

        if ($this->usage_limit !== null && $this->used_count >= $this->usage_limit) {
            return 'This promotional code has reached its redemption limit.';
        }

        if ($subtotal < (float) $this->min_order_amount) {
            return 'Minimum order of $' . number_format((float) $this->min_order_amount, 2) . ' required for this code.';
        }

        return null;
    }

    public function calculateDiscount(float $subtotal): float
    {
        if ($this->validateForSubtotal($subtotal) !== null) {
            return 0.0;
        }

        $discount = $this->type === 'percentage'
            ? $subtotal * ((float) $this->value / 100)
            : (float) $this->value;

        if ($this->max_discount_amount !== null) {
            $discount = min($discount, (float) $this->max_discount_amount);
        }

        return round(min($discount, $subtotal), 2);
    }
}
