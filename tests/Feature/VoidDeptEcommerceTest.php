<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class VoidDeptEcommerceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_homepage_and_shop_catalog_render_database_products(): void
    {
        $response = $this->get(route('home'));
        $response->assertStatus(200);
        $response->assertSee('VOID DEPT.');
        $response->assertSee('NOT MADE');
        $response->assertSee('VOID ARCHIVE TEE');

        $shopResponse = $this->get(route('shop.index', ['category' => 'outerwear', 'sort' => 'price_desc']));
        $shopResponse->assertStatus(200);
        $shopResponse->assertSee('DECONSTRUCTED WORK JACKET');
    }

    public function test_product_detail_page_displays_variants_and_related_items(): void
    {
        $product = Product::where('slug', 'deconstructed-work-jacket')->firstOrFail();

        $response = $this->get(route('shop.show', $product->slug));
        $response->assertStatus(200);
        $response->assertSee($product->name);
        $response->assertSee($product->sku);
        $response->assertSee('Size Guide');
    }

    public function test_cart_add_coupon_and_checkout_decrements_stock_and_creates_order(): void
    {
        $product = Product::where('slug', 'void-archive-tee')->firstOrFail();
        $variant = $product->variants()->where('stock', '>=', 3)->firstOrFail();
        $initialStock = $variant->stock;

        // Add 2 items to bag
        $addResponse = $this->post(route('cart.add'), [
            'variant_id' => $variant->id,
            'quantity' => 2,
        ]);
        $addResponse->assertRedirect(route('cart.index'));

        // Apply coupon UNDEFINED15 (min order $100, 2 * $78 = $156)
        $couponResponse = $this->post(route('cart.coupon.apply'), [
            'code' => 'UNDEFINED15',
        ]);
        $couponResponse->assertRedirect();
        $couponResponse->assertSessionHas('success');

        // Checkout
        $checkoutResponse = $this->post(route('checkout.store'), [
            'customer_name' => 'Kaelen Mercer',
            'customer_email' => 'kaelen@example.com',
            'customer_phone' => '+62 812 9999 8888',
            'shipping_address' => 'Jl. Kemang Raya No. 18',
            'shipping_city' => 'Jakarta Selatan',
            'shipping_state' => 'DKI Jakarta',
            'shipping_postal_code' => '12730',
            'shipping_country' => 'Indonesia',
            'shipping_method' => 'standard',
            'payment_method' => 'bank_transfer',
        ]);

        $order = Order::where('customer_email', 'kaelen@example.com')->first();
        $this->assertNotNull($order);
        $checkoutResponse->assertRedirect(route('checkout.confirmation', $order->order_number));

        // Verify totals ($156 subtotal - 15% ($23.40) + $12 shipping = $144.60)
        $this->assertEquals(156.00, (float) $order->subtotal);
        $this->assertEquals(23.40, (float) $order->discount_amount);
        $this->assertEquals(12.00, (float) $order->shipping_cost);
        $this->assertEquals(144.60, (float) $order->grand_total);
        $this->assertEquals('awaiting_verification', $order->payment_status);
        $this->assertEquals('pending', $order->status);

        // Stock decremented atomically
        $this->assertEquals($initialStock - 2, $variant->fresh()->stock);

        // Confirmation page accessible for session owner
        $this->get(route('checkout.confirmation', $order->order_number))
            ->assertStatus(200)
            ->assertSee($order->order_number);
    }

    public function test_custom_authentication_register_login_and_account_access(): void
    {
        $registerResponse = $this->post(route('register.submit'), [
            'name' => 'Sora Takahashi',
            'email' => 'sora@example.com',
            'phone' => '+62 811 2233 4455',
            'password' => 'SecretPass99!',
            'password_confirmation' => 'SecretPass99!',
        ]);

        $registerResponse->assertRedirect(route('account.index'));
        $this->assertAuthenticated();

        $user = User::where('email', 'sora@example.com')->firstOrFail();
        $this->assertTrue(Hash::check('SecretPass99!', $user->password));
        $this->assertEquals('customer', $user->role);

        $this->post(route('logout'))->assertRedirect(route('home'));
        $this->assertGuest();

        $this->post(route('login.submit'), [
            'email' => 'sora@example.com',
            'password' => 'SecretPass99!',
        ])->assertRedirect(route('account.index'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_admin_middleware_blocks_customers_and_allows_admin_crud(): void
    {
        $customer = User::where('email', 'elena@voiddept.com')->firstOrFail();
        $this->actingAs($customer)
            ->get(route('admin.dashboard'))
            ->assertRedirect(route('home'));

        $admin = User::where('email', 'admin@voiddept.com')->firstOrFail();
        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertStatus(200)
            ->assertSee('Total Revenue');

        $category = Category::firstOrFail();
        $createRes = $this->actingAs($admin)->post(route('admin.products.store'), [
            'category_id' => $category->id,
            'name' => 'TEST ARCHIVE PIECE',
            'sku' => 'VD-TEST-999',
            'description' => 'Test editorial piece description.',
            'price' => 120.00,
            'initial_color_name' => 'Oxblood',
            'initial_color_hex' => '#55232D',
            'initial_stock' => 10,
            'initial_sizes' => ['M', 'L'],
            'is_active' => '1',
        ]);

        $product = Product::where('sku', 'VD-TEST-999')->firstOrFail();
        $createRes->assertRedirect(route('admin.products.edit', $product));
        $this->assertEquals(2, $product->variants()->count());

        // Test order cancellation restores stock
        $order = Order::with('items')->firstOrFail();
        $firstItem = $order->items->first();
        $variantBefore = ProductVariant::findOrFail($firstItem->product_variant_id)->stock;

        $this->actingAs($admin)->patch(route('admin.orders.status', $order), [
            'status' => 'cancelled',
            'payment_status' => 'refunded',
        ])->assertRedirect();

        $this->assertEquals('cancelled', $order->fresh()->status);
        $this->assertEquals(
            $variantBefore + $firstItem->quantity,
            ProductVariant::findOrFail($firstItem->product_variant_id)->stock
        );
    }
}
