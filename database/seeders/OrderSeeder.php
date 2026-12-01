<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        if (Order::count() > 0) {
            return;
        }

        $elena = User::where('email', 'elena@voiddept.com')->first();
        $marcus = User::where('email', 'marcus@voiddept.com')->first();
        $jacket = Product::where('slug', 'deconstructed-work-jacket')->with('variants')->first();
        $tee = Product::where('slug', 'void-archive-tee')->with('variants')->first();
        $hoodie = Product::where('slug', 'no-signal-hoodie')->with('variants')->first();
        $denim = Product::where('slug', 'static-wide-leg-denim')->with('variants')->first();

        if (! $elena || ! $marcus || ! $jacket || ! $tee || ! $hoodie || ! $denim) {
            return;
        }

        $samples = [
            [
                'order_number' => 'VOID-2026-1001',
                'user' => $elena,
                'status' => 'completed',
                'payment_status' => 'paid',
                'payment_method' => 'bank_transfer',
                'shipping_method' => 'express',
                'shipping_cost' => 22.00,
                'placed_at' => now()->subDays(14),
                'city' => 'Jakarta Selatan',
                'address' => 'Jl. Senopati No. 48, Kebayoran Baru',
                'postal' => '12190',
                'items' => [
                    ['product' => $jacket, 'qty' => 1],
                    ['product' => $tee, 'qty' => 1],
                ],
            ],
            [
                'order_number' => 'VOID-2026-1002',
                'user' => $marcus,
                'status' => 'shipped',
                'payment_status' => 'paid',
                'payment_method' => 'bank_transfer',
                'shipping_method' => 'standard',
                'shipping_cost' => 12.00,
                'placed_at' => now()->subDays(6),
                'city' => 'Bandung',
                'address' => 'Jl. Dago Pakar Barat No. 12',
                'postal' => '40198',
                'items' => [
                    ['product' => $hoodie, 'qty' => 1],
                    ['product' => $denim, 'qty' => 1],
                ],
            ],
            [
                'order_number' => 'VOID-2026-1003',
                'user' => $elena,
                'status' => 'processing',
                'payment_status' => 'awaiting_verification',
                'payment_method' => 'bank_transfer',
                'shipping_method' => 'standard',
                'shipping_cost' => 12.00,
                'placed_at' => now()->subDays(2),
                'city' => 'Jakarta Selatan',
                'address' => 'Jl. Senopati No. 48, Kebayoran Baru',
                'postal' => '12190',
                'items' => [
                    ['product' => $tee, 'qty' => 2],
                ],
            ],
            [
                'order_number' => 'VOID-2026-1004',
                'user' => $marcus,
                'status' => 'pending',
                'payment_status' => 'unpaid',
                'payment_method' => 'cod',
                'shipping_method' => 'standard',
                'shipping_cost' => 12.00,
                'placed_at' => now()->subHours(8),
                'city' => 'Bandung',
                'address' => 'Jl. Dago Pakar Barat No. 12',
                'postal' => '40198',
                'items' => [
                    ['product' => $denim, 'qty' => 1],
                ],
            ],
        ];

        foreach ($samples as $sample) {
            $subtotal = 0;
            $lineItems = [];

            foreach ($sample['items'] as $entry) {
                $variant = $entry['product']->variants->first();
                $unitPrice = (float) $entry['product']->price;
                $lineTotal = $unitPrice * $entry['qty'];
                $subtotal += $lineTotal;

                $lineItems[] = [
                    'product_id' => $entry['product']->id,
                    'product_variant_id' => $variant?->id,
                    'product_name' => $entry['product']->name,
                    'size' => $variant?->size ?? 'L',
                    'color_name' => $variant?->color_name ?? 'Oxblood',
                    'sku' => $variant?->sku ?? $entry['product']->sku,
                    'unit_price' => $unitPrice,
                    'quantity' => $entry['qty'],
                    'line_total' => $lineTotal,
                ];
            }

            $order = Order::create([
                'order_number' => $sample['order_number'],
                'user_id' => $sample['user']->id,
                'customer_name' => $sample['user']->name,
                'customer_email' => $sample['user']->email,
                'customer_phone' => $sample['user']->phone ?? '+62 812 0000 0000',
                'shipping_address' => $sample['address'],
                'shipping_city' => $sample['city'],
                'shipping_state' => 'Indonesia',
                'shipping_postal_code' => $sample['postal'],
                'shipping_country' => 'Indonesia',
                'shipping_method' => $sample['shipping_method'],
                'payment_method' => $sample['payment_method'],
                'payment_status' => $sample['payment_status'],
                'status' => $sample['status'],
                'subtotal' => $subtotal,
                'shipping_cost' => $sample['shipping_cost'],
                'discount_amount' => 0,
                'grand_total' => $subtotal + $sample['shipping_cost'],
                'placed_at' => $sample['placed_at'],
            ]);

            foreach ($lineItems as $item) {
                $order->items()->create($item);
            }
        }
    }
}
