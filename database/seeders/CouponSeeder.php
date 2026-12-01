<?php

namespace Database\Seeders;

use App\Models\Coupon;
use Illuminate\Database\Seeder;

class CouponSeeder extends Seeder
{
    public function run(): void
    {
        $coupons = [
            [
                'code' => 'UNDEFINED15',
                'description' => '15% privilege across Drop 04 Archive pieces.',
                'type' => 'percentage',
                'value' => 15.00,
                'min_order_amount' => 100.00,
                'max_discount_amount' => 150.00,
                'usage_limit' => 250,
                'used_count' => 12,
                'starts_at' => now()->subDays(10),
                'expires_at' => now()->addMonths(6),
                'is_active' => true,
            ],
            [
                'code' => 'ARCHIVE25',
                'description' => '$25 flat reduction on orders over $180.',
                'type' => 'fixed',
                'value' => 25.00,
                'min_order_amount' => 180.00,
                'max_discount_amount' => null,
                'usage_limit' => 100,
                'used_count' => 4,
                'starts_at' => now()->subDays(5),
                'expires_at' => now()->addMonths(3),
                'is_active' => true,
            ],
        ];

        foreach ($coupons as $coupon) {
            Coupon::updateOrCreate(['code' => $coupon['code']], $coupon);
        }
    }
}
