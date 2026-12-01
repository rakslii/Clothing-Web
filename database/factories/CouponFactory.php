<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Coupon>
 */
class CouponFactory extends Factory
{
    public function definition(): array
    {
        return [
            'code' => 'VOID' . strtoupper(Str::random(4)),
            'description' => 'Editorial seasonal privilege code',
            'type' => 'percentage',
            'value' => 15,
            'min_order_amount' => 100,
            'max_discount_amount' => 120,
            'usage_limit' => 100,
            'used_count' => 0,
            'starts_at' => now()->subDay(),
            'expires_at' => now()->addMonths(3),
            'is_active' => true,
        ];
    }
}
