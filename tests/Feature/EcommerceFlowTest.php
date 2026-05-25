<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EcommerceFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_storefront_lists_products_and_shows_detail(): void
    {
        $category = Category::create(['name' => 'Huiles', 'slug' => 'huiles']);
        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'ProGuard 5W-40',
            'slug' => 'proguard-5w-40',
            'sku' => 'PG-540-5L',
            'price' => 48,
            'is_active' => true,
        ]);

        $this->get('/products')->assertOk()->assertSee('ProGuard 5W-40')->assertSee('PG-540-5L');
        $this->get('/products/'.$product->slug)->assertOk()->assertSee('ProGuard 5W-40')->assertSee('$48.00');
    }

    public function test_checkout_creates_order_for_dashboard(): void
    {
        Setting::create(['key' => 'whatsapp_number', 'value' => '+212600000000']);
        $category = Category::create(['name' => 'Huiles', 'slug' => 'huiles']);
        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'ProGuard 5W-40',
            'slug' => 'proguard-5w-40',
            'sku' => 'PG-540-5L',
            'price' => 48,
            'is_active' => true,
        ]);

        $this->post('/checkout', [
            'customer_name' => 'Ahmed',
            'customer_phone' => '+212600000001',
            'customer_city' => 'Casablanca',
            'customer_address' => 'Maarif',
            'cart' => [
                ['id' => $product->id, 'qty' => 2],
            ],
        ])->assertRedirect();

        $this->assertDatabaseHas('orders', [
            'customer_name' => 'Ahmed',
            'status' => 'new',
            'total' => 96,
        ]);
        $this->assertDatabaseHas('order_items', [
            'product_sku' => 'PG-540-5L',
            'quantity' => 2,
        ]);
    }

    public function test_admin_dashboard_requires_login_and_shows_stats(): void
    {
        $user = User::factory()->create();
        Order::create([
            'customer_name' => 'Ahmed',
            'customer_phone' => '+212600000001',
            'status' => 'new',
            'subtotal' => 100,
            'total' => 100,
        ]);

        $this->get('/admin')->assertRedirect('/login');
        $this->actingAs($user)->get('/admin')
            ->assertOk()
            ->assertSee('Dashboard')
            ->assertSee('New Commands')
            ->assertSee('Estimated Revenue');
    }

    public function test_admin_can_manage_products_categories_orders_and_settings(): void
    {
        $user = User::factory()->create();
        $category = Category::create(['name' => 'Huiles', 'slug' => 'huiles']);
        $order = Order::create([
            'customer_name' => 'Ahmed',
            'customer_phone' => '+212600000001',
            'status' => 'new',
            'subtotal' => 100,
            'total' => 100,
        ]);

        $this->actingAs($user)->post('/admin/products', [
            'category_id' => $category->id,
            'name' => 'New Oil',
            'slug' => 'new-oil',
            'sku' => 'NEW-OIL',
            'price' => 99.99,
            'stock_quantity' => 5,
            'is_active' => 1,
        ])->assertRedirect('/admin/products');

        $this->assertDatabaseHas('products', ['sku' => 'NEW-OIL', 'price' => 99.99]);

        $this->actingAs($user)->post('/admin/categories', [
            'name' => 'Filtres',
            'slug' => 'filtres',
            'sort_order' => 20,
            'is_active' => 1,
        ])->assertRedirect('/admin/categories');

        $this->assertDatabaseHas('categories', ['slug' => 'filtres']);

        $this->actingAs($user)->patch('/admin/orders/'.$order->id.'/status', [
            'status' => 'contacted',
        ])->assertRedirect();

        $this->assertDatabaseHas('orders', ['id' => $order->id, 'status' => 'contacted']);

        $this->actingAs($user)->patch('/admin/settings', [
            'store_name' => 'City Auto Tech',
            'currency' => '$',
            'whatsapp_number' => '+212611111111',
            'low_stock_threshold' => 3,
        ])->assertRedirect('/admin/settings');

        $this->assertSame('+212611111111', Setting::valueFor('whatsapp_number'));
    }
}
