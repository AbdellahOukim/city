# Laravel Ecommerce Dashboard Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Convert the current static City Auto Tech website into a Laravel full-stack ecommerce catalog with WhatsApp ordering, product management, order tracking, and dashboard statistics.

**Architecture:** Build a Laravel app that preserves the current storefront design while moving products, prices, categories, images, and commands/orders into the database. The customer side remains a catalog and cart flow, but checkout creates an internal order record and opens WhatsApp with a prepared message. The admin side is protected by authentication and provides CRUD screens, order management, and statistics.

**Tech Stack:** Laravel, Blade, Vite, MySQL or MariaDB, Laravel authentication starter kit, Eloquent, file uploads via Laravel storage, PHPUnit or Pest feature tests, vanilla JavaScript for cart and WhatsApp handoff.

---

## Current Project Context

The existing project is a static HTML storefront:

- `index.html`: landing page, featured products, services, contact.
- `products.html`: product listing with hardcoded JavaScript product data.
- `product.html`: product detail page driven by URL query parameter and hardcoded product data.
- `panier.html`: cart page using `localStorage`.
- `images/`: product images.
- `preloader.css` and `preloader.js`: shared preloader assets.

The Laravel conversion should keep the visual identity and reuse the current HTML/CSS as Blade views first. Do not redesign the website during the backend conversion.

## Target Feature Set

- Public storefront:
  - Home page with featured products from database.
  - Products listing with categories, search, filters, sorting.
  - Product details from database slug.
  - Cart page using browser storage initially, then submit to Laravel.
  - Checkout form for customer name, phone, city, address, notes.
  - Checkout stores order in dashboard and opens WhatsApp request message.

- Admin dashboard:
  - Login/logout.
  - Dashboard stats: total products, active products, total orders, new orders, monthly orders, estimated revenue from order totals.
  - Product CRUD: name, slug, category, SKU, short description, full description, specs, price, old price, stock status, featured flag, active flag, images.
  - Category CRUD.
  - Orders page: new commands, status updates, order details, WhatsApp contact link.
  - Settings page: WhatsApp number, currency, store name, low stock threshold.

- Order statuses:
  - `new`
  - `contacted`
  - `confirmed`
  - `preparing`
  - `completed`
  - `cancelled`

## Proposed Laravel File Structure

Create or modify these key files:

```text
app/
  Http/
    Controllers/
      Storefront/
        HomeController.php
        ProductController.php
        CartController.php
        CheckoutController.php
      Admin/
        DashboardController.php
        ProductController.php
        CategoryController.php
        OrderController.php
        SettingController.php
    Requests/
      Admin/
        StoreProductRequest.php
        UpdateProductRequest.php
        StoreCategoryRequest.php
        UpdateCategoryRequest.php
        UpdateOrderStatusRequest.php
        UpdateSettingsRequest.php
      Storefront/
        StoreOrderRequest.php
  Models/
    Category.php
    Product.php
    ProductImage.php
    Order.php
    OrderItem.php
    Setting.php
  Services/
    CartPayloadValidator.php
    DashboardStatsService.php
    WhatsAppOrderMessageBuilder.php
database/
  migrations/
    create_categories_table.php
    create_products_table.php
    create_product_images_table.php
    create_orders_table.php
    create_order_items_table.php
    create_settings_table.php
  seeders/
    AdminUserSeeder.php
    CategorySeeder.php
    ProductSeeder.php
    SettingSeeder.php
resources/
  views/
    layouts/
      app.blade.php
      admin.blade.php
      partials/preloader.blade.php
    storefront/
      home.blade.php
      products/index.blade.php
      products/show.blade.php
      cart.blade.php
      checkout.blade.php
      order-success.blade.php
    admin/
      dashboard.blade.php
      products/index.blade.php
      products/create.blade.php
      products/edit.blade.php
      categories/index.blade.php
      categories/create.blade.php
      categories/edit.blade.php
      orders/index.blade.php
      orders/show.blade.php
      settings/edit.blade.php
resources/
  css/app.css
  js/app.js
  js/cart.js
routes/
  web.php
tests/
  Feature/
    Storefront/
      ProductCatalogTest.php
      CheckoutOrderTest.php
    Admin/
      DashboardAccessTest.php
      ProductManagementTest.php
      OrderManagementTest.php
      SettingsManagementTest.php
```

---

## Phase 1: Laravel Scaffold

### Task 1: Create Laravel App Shell

**Files:**

- Create Laravel project files in current repository root.
- Keep existing static files available until Blade migration is complete.

- [ ] **Step 1: Verify PHP, Composer, and Node are installed**

Run:

```bash
php -v
composer -V
node -v
npm -v
```

Expected: each command prints a version.

- [ ] **Step 2: Create Laravel project in a temporary sibling directory**

Run:

```bash
composer create-project laravel/laravel cityautotech-laravel
```

Expected: `cityautotech-laravel` exists and contains `artisan`.

- [ ] **Step 3: Move Laravel project files into this repository**

Copy Laravel files into `C:\Developement\Espace_personal\CityAutoTech\CITY`, preserving:

```text
images/
uploads/
index.html
products.html
product.html
panier.html
preloader.css
preloader.js
```

Expected: `artisan`, `app/`, `routes/`, `resources/`, `database/`, `composer.json`, and `package.json` exist in the repository root.

- [ ] **Step 4: Install frontend and PHP dependencies**

Run:

```bash
composer install
npm install
```

Expected: both commands finish with exit code `0`.

- [ ] **Step 5: Configure environment**

Modify `.env`:

```env
APP_NAME="City Auto Tech"
APP_URL=http://127.0.0.1:8000
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3307
DB_DATABASE=city_auto_tech
DB_USERNAME=root
DB_PASSWORD=
FILESYSTEM_DISK=public
```

- [ ] **Step 6: Generate app key**

Run:

```bash
php artisan key:generate
```

Expected: `APP_KEY` is populated in `.env`.

- [ ] **Step 7: Commit scaffold**

```bash
git add .
git commit -m "chore: scaffold Laravel app"
```

### Task 2: Add Authentication

**Files:**

- Modify: `routes/web.php`
- Create or modify auth scaffolding files generated by chosen Laravel starter.
- Test: `tests/Feature/Admin/DashboardAccessTest.php`

- [ ] **Step 1: Install Laravel auth starter**

Use a simple Blade-compatible starter. Run:

```bash
composer require laravel/breeze --dev
php artisan breeze:install blade
npm install
npm run build
```

Expected: auth routes and views are generated.

- [ ] **Step 2: Write failing dashboard access test**

Create `tests/Feature/Admin/DashboardAccessTest.php`:

```php
<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_admin_dashboard(): void
    {
        $this->get('/admin')->assertRedirect('/login');
    }

    public function test_authenticated_user_can_view_admin_dashboard(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/admin')
            ->assertOk()
            ->assertSee('Dashboard');
    }
}
```

- [ ] **Step 3: Run test to verify it fails**

Run:

```bash
php artisan test tests/Feature/Admin/DashboardAccessTest.php
```

Expected: failure because `/admin` route does not exist.

- [ ] **Step 4: Add admin route**

Modify `routes/web.php`:

```php
use App\Http\Controllers\Admin\DashboardController;

Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', DashboardController::class)->name('dashboard');
});
```

Create `app/Http/Controllers/Admin/DashboardController.php`:

```php
<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard');
    }
}
```

Create `resources/views/admin/dashboard.blade.php`:

```blade
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Dashboard</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">Dashboard</div>
            </div>
        </div>
    </div>
</x-app-layout>
```

- [ ] **Step 5: Run test to verify it passes**

Run:

```bash
php artisan test tests/Feature/Admin/DashboardAccessTest.php
```

Expected: `PASS`.

- [ ] **Step 6: Commit auth setup**

```bash
git add .
git commit -m "feat: add admin authentication shell"
```

---

## Phase 2: Database Model

### Task 3: Categories

**Files:**

- Create: `database/migrations/*_create_categories_table.php`
- Create: `app/Models/Category.php`
- Create: `database/factories/CategoryFactory.php`
- Test: `tests/Feature/Admin/CategoryManagementTest.php`

- [ ] **Step 1: Write failing model persistence test**

Create `tests/Feature/Admin/CategoryManagementTest.php`:

```php
<?php

namespace Tests\Feature\Admin;

use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_category_can_be_persisted(): void
    {
        $category = Category::create([
            'name' => 'Huiles moteur',
            'slug' => 'huiles-moteur',
            'description' => 'Lubrifiants moteur premium',
            'is_active' => true,
            'sort_order' => 10,
        ]);

        $this->assertDatabaseHas('categories', [
            'id' => $category->id,
            'slug' => 'huiles-moteur',
            'is_active' => true,
        ]);
    }
}
```

- [ ] **Step 2: Run test to verify it fails**

Run:

```bash
php artisan test tests/Feature/Admin/CategoryManagementTest.php
```

Expected: failure because `Category` model or table does not exist.

- [ ] **Step 3: Create category model and migration**

Run:

```bash
php artisan make:model Category -mf
```

Migration schema:

```php
Schema::create('categories', function (Blueprint $table) {
    $table->id();
    $table->string('name');
    $table->string('slug')->unique();
    $table->text('description')->nullable();
    $table->boolean('is_active')->default(true);
    $table->unsignedInteger('sort_order')->default(0);
    $table->timestamps();
});
```

Model fillable:

```php
protected $fillable = [
    'name',
    'slug',
    'description',
    'is_active',
    'sort_order',
];

protected $casts = [
    'is_active' => 'boolean',
];
```

- [ ] **Step 4: Run test to verify it passes**

Run:

```bash
php artisan test tests/Feature/Admin/CategoryManagementTest.php
```

Expected: `PASS`.

- [ ] **Step 5: Commit categories**

```bash
git add .
git commit -m "feat: add product categories"
```

### Task 4: Products and Product Images

**Files:**

- Create: `database/migrations/*_create_products_table.php`
- Create: `database/migrations/*_create_product_images_table.php`
- Create: `app/Models/Product.php`
- Create: `app/Models/ProductImage.php`
- Test: `tests/Feature/Admin/ProductManagementTest.php`

- [ ] **Step 1: Write failing product persistence test**

Create `tests/Feature/Admin/ProductManagementTest.php`:

```php
<?php

namespace Tests\Feature\Admin;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_product_can_be_persisted_with_category(): void
    {
        $category = Category::create([
            'name' => 'Huiles moteur',
            'slug' => 'huiles-moteur',
            'is_active' => true,
        ]);

        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'ProGuard 5W-40',
            'slug' => 'proguard-5w-40',
            'sku' => 'PG-540-5L',
            'short_description' => '100% synthetique 5L',
            'description' => 'Huile moteur premium.',
            'price' => 48.00,
            'old_price' => 56.00,
            'stock_quantity' => 12,
            'is_active' => true,
            'is_featured' => true,
            'specs' => ['viscosite' => '5W-40', 'volume' => '5L'],
        ]);

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'sku' => 'PG-540-5L',
            'price' => 48.00,
        ]);

        $this->assertTrue($product->category->is($category));
    }
}
```

- [ ] **Step 2: Run test to verify it fails**

Run:

```bash
php artisan test tests/Feature/Admin/ProductManagementTest.php
```

Expected: failure because product model/table does not exist.

- [ ] **Step 3: Create product model and migration**

Run:

```bash
php artisan make:model Product -mf
php artisan make:model ProductImage -m
```

Product migration schema:

```php
Schema::create('products', function (Blueprint $table) {
    $table->id();
    $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
    $table->string('name');
    $table->string('slug')->unique();
    $table->string('sku')->unique();
    $table->string('tag')->nullable();
    $table->string('short_description')->nullable();
    $table->text('description')->nullable();
    $table->decimal('price', 10, 2);
    $table->decimal('old_price', 10, 2)->nullable();
    $table->unsignedInteger('stock_quantity')->default(0);
    $table->json('specs')->nullable();
    $table->boolean('is_active')->default(true);
    $table->boolean('is_featured')->default(false);
    $table->timestamps();
});
```

Product image migration schema:

```php
Schema::create('product_images', function (Blueprint $table) {
    $table->id();
    $table->foreignId('product_id')->constrained()->cascadeOnDelete();
    $table->string('path');
    $table->string('alt_text')->nullable();
    $table->boolean('is_primary')->default(false);
    $table->unsignedInteger('sort_order')->default(0);
    $table->timestamps();
});
```

Product model:

```php
protected $fillable = [
    'category_id',
    'name',
    'slug',
    'sku',
    'tag',
    'short_description',
    'description',
    'price',
    'old_price',
    'stock_quantity',
    'specs',
    'is_active',
    'is_featured',
];

protected $casts = [
    'price' => 'decimal:2',
    'old_price' => 'decimal:2',
    'specs' => 'array',
    'is_active' => 'boolean',
    'is_featured' => 'boolean',
];

public function category()
{
    return $this->belongsTo(Category::class);
}

public function images()
{
    return $this->hasMany(ProductImage::class);
}

public function primaryImage()
{
    return $this->hasOne(ProductImage::class)->where('is_primary', true);
}
```

Product image model:

```php
protected $fillable = [
    'product_id',
    'path',
    'alt_text',
    'is_primary',
    'sort_order',
];

protected $casts = [
    'is_primary' => 'boolean',
];
```

- [ ] **Step 4: Run test to verify it passes**

Run:

```bash
php artisan test tests/Feature/Admin/ProductManagementTest.php
```

Expected: `PASS`.

- [ ] **Step 5: Commit products schema**

```bash
git add .
git commit -m "feat: add products data model"
```

### Task 5: Orders and Order Items

**Files:**

- Create: `database/migrations/*_create_orders_table.php`
- Create: `database/migrations/*_create_order_items_table.php`
- Create: `app/Models/Order.php`
- Create: `app/Models/OrderItem.php`
- Test: `tests/Feature/Storefront/CheckoutOrderTest.php`

- [ ] **Step 1: Write failing order persistence test**

Create `tests/Feature/Storefront/CheckoutOrderTest.php`:

```php
<?php

namespace Tests\Feature\Storefront;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CheckoutOrderTest extends TestCase
{
    use RefreshDatabase;

    public function test_checkout_creates_new_order_with_items(): void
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

        $order = Order::create([
            'customer_name' => 'Ahmed',
            'customer_phone' => '+212600000000',
            'customer_city' => 'Casablanca',
            'customer_address' => 'Maarif',
            'notes' => 'Call before delivery',
            'status' => 'new',
            'subtotal' => 96,
            'total' => 96,
        ]);

        $order->items()->create([
            'product_id' => $product->id,
            'product_name' => $product->name,
            'product_sku' => $product->sku,
            'unit_price' => 48,
            'quantity' => 2,
            'line_total' => 96,
        ]);

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => 'new',
            'total' => 96,
        ]);

        $this->assertDatabaseHas('order_items', [
            'order_id' => $order->id,
            'product_sku' => 'PG-540-5L',
            'quantity' => 2,
        ]);
    }
}
```

- [ ] **Step 2: Run test to verify it fails**

Run:

```bash
php artisan test tests/Feature/Storefront/CheckoutOrderTest.php
```

Expected: failure because order models/tables do not exist.

- [ ] **Step 3: Create order models and migrations**

Run:

```bash
php artisan make:model Order -mf
php artisan make:model OrderItem -m
```

Orders schema:

```php
Schema::create('orders', function (Blueprint $table) {
    $table->id();
    $table->string('order_number')->unique();
    $table->string('customer_name');
    $table->string('customer_phone');
    $table->string('customer_city')->nullable();
    $table->string('customer_address')->nullable();
    $table->text('notes')->nullable();
    $table->string('status')->default('new');
    $table->decimal('subtotal', 10, 2)->default(0);
    $table->decimal('total', 10, 2)->default(0);
    $table->timestamp('contacted_at')->nullable();
    $table->timestamps();
});
```

Order items schema:

```php
Schema::create('order_items', function (Blueprint $table) {
    $table->id();
    $table->foreignId('order_id')->constrained()->cascadeOnDelete();
    $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
    $table->string('product_name');
    $table->string('product_sku');
    $table->decimal('unit_price', 10, 2);
    $table->unsignedInteger('quantity');
    $table->decimal('line_total', 10, 2);
    $table->timestamps();
});
```

Order model:

```php
protected $fillable = [
    'order_number',
    'customer_name',
    'customer_phone',
    'customer_city',
    'customer_address',
    'notes',
    'status',
    'subtotal',
    'total',
    'contacted_at',
];

protected $casts = [
    'subtotal' => 'decimal:2',
    'total' => 'decimal:2',
    'contacted_at' => 'datetime',
];

protected static function booted(): void
{
    static::creating(function (Order $order) {
        if (!$order->order_number) {
            $order->order_number = 'CAT-' . now()->format('Ymd') . '-' . str_pad((string) random_int(1, 9999), 4, '0', STR_PAD_LEFT);
        }
    });
}

public function items()
{
    return $this->hasMany(OrderItem::class);
}
```

Order item model:

```php
protected $fillable = [
    'order_id',
    'product_id',
    'product_name',
    'product_sku',
    'unit_price',
    'quantity',
    'line_total',
];

protected $casts = [
    'unit_price' => 'decimal:2',
    'line_total' => 'decimal:2',
];
```

- [ ] **Step 4: Run test to verify it passes**

Run:

```bash
php artisan test tests/Feature/Storefront/CheckoutOrderTest.php
```

Expected: `PASS`.

- [ ] **Step 5: Commit order model**

```bash
git add .
git commit -m "feat: add order data model"
```

### Task 6: Settings

**Files:**

- Create: `database/migrations/*_create_settings_table.php`
- Create: `app/Models/Setting.php`
- Test: `tests/Feature/Admin/SettingsManagementTest.php`

- [ ] **Step 1: Write failing settings test**

Create `tests/Feature/Admin/SettingsManagementTest.php`:

```php
<?php

namespace Tests\Feature\Admin;

use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SettingsManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_setting_value_can_be_read_by_key(): void
    {
        Setting::create(['key' => 'whatsapp_number', 'value' => '+212600000000']);

        $this->assertSame('+212600000000', Setting::valueFor('whatsapp_number'));
    }
}
```

- [ ] **Step 2: Run test to verify it fails**

Run:

```bash
php artisan test tests/Feature/Admin/SettingsManagementTest.php
```

Expected: failure because `Setting` does not exist.

- [ ] **Step 3: Create Setting model**

Run:

```bash
php artisan make:model Setting -m
```

Migration:

```php
Schema::create('settings', function (Blueprint $table) {
    $table->id();
    $table->string('key')->unique();
    $table->text('value')->nullable();
    $table->timestamps();
});
```

Model:

```php
protected $fillable = ['key', 'value'];

public static function valueFor(string $key, ?string $default = null): ?string
{
    return static::query()->where('key', $key)->value('value') ?? $default;
}
```

- [ ] **Step 4: Run test to verify it passes**

Run:

```bash
php artisan test tests/Feature/Admin/SettingsManagementTest.php
```

Expected: `PASS`.

- [ ] **Step 5: Commit settings**

```bash
git add .
git commit -m "feat: add store settings model"
```

---

## Phase 3: Seed Current Static Products

### Task 7: Seed Categories, Products, Settings, and Admin User

**Files:**

- Create: `database/seeders/AdminUserSeeder.php`
- Create: `database/seeders/CategorySeeder.php`
- Create: `database/seeders/ProductSeeder.php`
- Create: `database/seeders/SettingSeeder.php`
- Modify: `database/seeders/DatabaseSeeder.php`

- [ ] **Step 1: Create seeders**

Run:

```bash
php artisan make:seeder AdminUserSeeder
php artisan make:seeder CategorySeeder
php artisan make:seeder ProductSeeder
php artisan make:seeder SettingSeeder
```

- [ ] **Step 2: Add admin user seeder**

`database/seeders/AdminUserSeeder.php`:

```php
User::updateOrCreate(
    ['email' => 'admin@cityautotech.local'],
    [
        'name' => 'City Auto Tech Admin',
        'password' => Hash::make('password'),
    ]
);
```

- [ ] **Step 3: Add category seeder**

`database/seeders/CategorySeeder.php`:

```php
$categories = [
    ['name' => 'Huiles moteur', 'slug' => 'huiles-moteur', 'sort_order' => 10],
    ['name' => 'Filtres', 'slug' => 'filtres', 'sort_order' => 20],
    ['name' => 'Liquides', 'slug' => 'liquides', 'sort_order' => 30],
    ['name' => 'Additifs', 'slug' => 'additifs', 'sort_order' => 40],
];

foreach ($categories as $category) {
    Category::updateOrCreate(['slug' => $category['slug']], $category + ['is_active' => true]);
}
```

- [ ] **Step 4: Add settings seeder**

`database/seeders/SettingSeeder.php`:

```php
$settings = [
    'store_name' => 'City Auto Tech',
    'currency' => '$',
    'whatsapp_number' => '+212600000000',
    'low_stock_threshold' => '5',
];

foreach ($settings as $key => $value) {
    Setting::updateOrCreate(['key' => $key], ['value' => $value]);
}
```

- [ ] **Step 5: Add product seeder from static product data**

Seed the current eight oil products with:

```php
$oil = Category::where('slug', 'huiles-moteur')->firstOrFail();

$products = [
    ['name' => 'ProGuard 5W-40', 'slug' => 'proguard-5w-40', 'sku' => 'PG-540-5L', 'tag' => 'BEST SELLER', 'price' => 48, 'old_price' => 56, 'image' => 'images/product_1.png'],
    ['name' => 'Titanium Edge 5W-30', 'slug' => 'titanium-edge-5w-30', 'sku' => 'TE-530-5L', 'tag' => 'NOUVEAU', 'price' => 52, 'old_price' => null, 'image' => 'images/product_2.png'],
    ['name' => 'SuperTech 5W-30', 'slug' => 'supertech-5w-30', 'sku' => 'ST-530-5L', 'tag' => 'POPULAIRE', 'price' => 44, 'old_price' => 49, 'image' => 'images/product_3.png'],
    ['name' => 'Xtreme Force 5W-40', 'slug' => 'xtreme-force-5w-40', 'sku' => 'XF-540-5L', 'tag' => 'PRO', 'price' => 58, 'old_price' => null, 'image' => 'images/product_4.png'],
    ['name' => 'Max Power 5W-30', 'slug' => 'max-power-5w-30', 'sku' => 'MP-530-5L', 'tag' => 'BON PRIX', 'price' => 39, 'old_price' => 45, 'image' => 'images/product_5.png'],
    ['name' => 'Mega Shield 0W-20', 'slug' => 'mega-shield-0w-20', 'sku' => 'MS-020-5L', 'tag' => 'NOUVEAU', 'price' => 62, 'old_price' => null, 'image' => 'images/product_6.png'],
    ['name' => 'Ultra Boost 5W-30', 'slug' => 'ultra-boost-5w-30', 'sku' => 'UB-530-5L', 'tag' => 'CIRCUIT', 'price' => 68, 'old_price' => 74, 'image' => 'images/product_7.png'],
    ['name' => 'Pro Perform 5W-30', 'slug' => 'pro-perform-5w-30', 'sku' => 'PP-530-5L', 'tag' => 'DIESEL', 'price' => 54, 'old_price' => null, 'image' => 'images/product_8.png'],
];

foreach ($products as $item) {
    $product = Product::updateOrCreate(
        ['sku' => $item['sku']],
        [
            'category_id' => $oil->id,
            'name' => $item['name'],
            'slug' => $item['slug'],
            'tag' => $item['tag'],
            'short_description' => 'Huile moteur premium 5L',
            'description' => 'Produit premium City Auto Tech pret pour commande WhatsApp.',
            'price' => $item['price'],
            'old_price' => $item['old_price'],
            'stock_quantity' => 10,
            'is_active' => true,
            'is_featured' => in_array($item['sku'], ['PG-540-5L', 'TE-530-5L', 'UB-530-5L'], true),
            'specs' => ['volume' => '5L'],
        ]
    );

    $product->images()->updateOrCreate(
        ['is_primary' => true],
        ['path' => $item['image'], 'alt_text' => $item['name'], 'sort_order' => 0]
    );
}
```

- [ ] **Step 6: Wire DatabaseSeeder**

```php
$this->call([
    AdminUserSeeder::class,
    CategorySeeder::class,
    ProductSeeder::class,
    SettingSeeder::class,
]);
```

- [ ] **Step 7: Run migrations and seeders**

Run:

```bash
php artisan migrate:fresh --seed
```

Expected: database tables created and eight products seeded.

- [ ] **Step 8: Commit seed data**

```bash
git add .
git commit -m "feat: seed initial store data"
```

---

## Phase 4: Storefront Blade Conversion

### Task 8: Shared Storefront Layout

**Files:**

- Create: `resources/views/layouts/storefront.blade.php`
- Create: `resources/views/layouts/partials/preloader.blade.php`
- Move static CSS into: `resources/css/storefront.css`
- Move cart JS into: `resources/js/cart.js`
- Modify: `vite.config.js`

- [ ] **Step 1: Create Blade layout from current HTML shell**

Use the current `<head>`, navigation, footer, preloader, and custom scrollbar structure. Replace static title with:

```blade
<title>@yield('title', 'City Auto Tech')</title>
```

Add:

```blade
@vite(['resources/css/storefront.css', 'resources/js/app.js'])
```

Yield content:

```blade
<main>
    @yield('content')
</main>
```

- [ ] **Step 2: Move preloader partial**

`resources/views/layouts/partials/preloader.blade.php`:

```blade
<div class="site-preloader" id="sitePreloader" role="status" aria-live="polite" aria-label="Chargement du site">
    <div class="preloader-panel">
        <div class="preloader-mark">C</div>
        <div class="preloader-copy">
            <div class="preloader-brand">CITY<span>.</span>AUTOTECH</div>
            <div class="preloader-label">Preparation atelier</div>
        </div>
        <div class="preloader-bar" aria-hidden="true"><span></span></div>
    </div>
</div>
```

- [ ] **Step 3: Build assets**

Run:

```bash
npm run build
```

Expected: Vite build succeeds.

- [ ] **Step 4: Commit layout**

```bash
git add .
git commit -m "feat: add storefront layout"
```

### Task 9: Product Catalog Routes

**Files:**

- Create: `app/Http/Controllers/Storefront/HomeController.php`
- Create: `app/Http/Controllers/Storefront/ProductController.php`
- Modify: `routes/web.php`
- Create: `resources/views/storefront/home.blade.php`
- Create: `resources/views/storefront/products/index.blade.php`
- Create: `resources/views/storefront/products/show.blade.php`
- Test: `tests/Feature/Storefront/ProductCatalogTest.php`

- [ ] **Step 1: Write failing catalog tests**

Create `tests/Feature/Storefront/ProductCatalogTest.php`:

```php
<?php

namespace Tests\Feature\Storefront;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductCatalogTest extends TestCase
{
    use RefreshDatabase;

    public function test_products_page_shows_active_products(): void
    {
        $category = Category::create(['name' => 'Huiles', 'slug' => 'huiles']);
        Product::create([
            'category_id' => $category->id,
            'name' => 'ProGuard 5W-40',
            'slug' => 'proguard-5w-40',
            'sku' => 'PG-540-5L',
            'price' => 48,
            'is_active' => true,
        ]);

        $this->get('/products')
            ->assertOk()
            ->assertSee('ProGuard 5W-40')
            ->assertSee('$48');
    }

    public function test_product_detail_page_shows_product(): void
    {
        $category = Category::create(['name' => 'Huiles', 'slug' => 'huiles']);
        Product::create([
            'category_id' => $category->id,
            'name' => 'ProGuard 5W-40',
            'slug' => 'proguard-5w-40',
            'sku' => 'PG-540-5L',
            'price' => 48,
            'is_active' => true,
        ]);

        $this->get('/products/proguard-5w-40')
            ->assertOk()
            ->assertSee('PG-540-5L');
    }
}
```

- [ ] **Step 2: Run tests to verify failure**

Run:

```bash
php artisan test tests/Feature/Storefront/ProductCatalogTest.php
```

Expected: route not found failures.

- [ ] **Step 3: Add storefront routes**

`routes/web.php`:

```php
use App\Http\Controllers\Storefront\HomeController;
use App\Http\Controllers\Storefront\ProductController as StorefrontProductController;

Route::get('/', HomeController::class)->name('home');
Route::get('/products', [StorefrontProductController::class, 'index'])->name('products.index');
Route::get('/products/{product:slug}', [StorefrontProductController::class, 'show'])->name('products.show');
```

- [ ] **Step 4: Add controllers**

`HomeController` loads featured products:

```php
$featuredProducts = Product::query()
    ->with('primaryImage', 'category')
    ->where('is_active', true)
    ->where('is_featured', true)
    ->latest()
    ->take(8)
    ->get();

return view('storefront.home', compact('featuredProducts'));
```

`ProductController@index`:

```php
$query = Product::query()
    ->with('primaryImage', 'category')
    ->where('is_active', true);

if ($search = request('q')) {
    $query->where(function ($builder) use ($search) {
        $builder->where('name', 'like', "%{$search}%")
            ->orWhere('sku', 'like', "%{$search}%")
            ->orWhere('short_description', 'like', "%{$search}%");
    });
}

if ($category = request('category')) {
    $query->whereHas('category', fn ($builder) => $builder->where('slug', $category));
}

if (request('sort') === 'price-asc') {
    $query->orderBy('price');
} elseif (request('sort') === 'price-desc') {
    $query->orderByDesc('price');
} else {
    $query->latest();
}

$products = $query->paginate(12)->withQueryString();
$categories = Category::where('is_active', true)->orderBy('sort_order')->get();

return view('storefront.products.index', compact('products', 'categories'));
```

`ProductController@show`:

```php
$product->load('primaryImage', 'images', 'category');

abort_unless($product->is_active, 404);

$relatedProducts = Product::query()
    ->with('primaryImage')
    ->where('is_active', true)
    ->where('id', '!=', $product->id)
    ->where('category_id', $product->category_id)
    ->take(4)
    ->get();

return view('storefront.products.show', compact('product', 'relatedProducts'));
```

- [ ] **Step 5: Convert current products markup to Blade loops**

Product card must use:

```blade
@foreach($products as $product)
    <article class="card" data-product-id="{{ $product->id }}">
        <div class="card-media">
            @if($product->tag)
                <span class="badge">{{ $product->tag }}</span>
            @endif
            <img src="{{ asset($product->primaryImage?->path ?? 'images/product_1.png') }}" alt="{{ $product->name }}" loading="lazy">
        </div>
        <div class="card-meta">
            <span>{{ $product->sku }}</span>
        </div>
        <a class="card-title" href="{{ route('products.show', $product) }}">{{ $product->name }}</a>
        <div class="card-spec">{{ $product->short_description }}</div>
        <div class="card-foot">
            <div class="price">
                <span class="amt">${{ number_format($product->price, 0) }}</span>
                @if($product->old_price)
                    <span class="old">${{ number_format($product->old_price, 0) }}</span>
                @endif
            </div>
            <button class="add" type="button" data-cart-add data-product='@json([
                "id" => $product->id,
                "name" => $product->name,
                "sku" => $product->sku,
                "price" => (float) $product->price,
                "image" => asset($product->primaryImage?->path ?? "images/product_1.png"),
            ])'>+</button>
        </div>
    </article>
@endforeach
```

- [ ] **Step 6: Run tests**

Run:

```bash
php artisan test tests/Feature/Storefront/ProductCatalogTest.php
```

Expected: `PASS`.

- [ ] **Step 7: Commit storefront catalog**

```bash
git add .
git commit -m "feat: render product catalog from database"
```

---

## Phase 5: Cart and WhatsApp Ordering

### Task 10: Browser Cart

**Files:**

- Create: `resources/js/cart.js`
- Modify: `resources/views/storefront/cart.blade.php`
- Modify: `resources/views/layouts/storefront.blade.php`

- [ ] **Step 1: Implement cart storage module**

`resources/js/cart.js`:

```js
const CART_KEY = "cityautotech_cart";

export function getCart() {
  try {
    return JSON.parse(localStorage.getItem(CART_KEY)) || [];
  } catch {
    return [];
  }
}

export function saveCart(cart) {
  localStorage.setItem(CART_KEY, JSON.stringify(cart));
}

export function addToCart(product) {
  const cart = getCart();
  const existing = cart.find((item) => Number(item.id) === Number(product.id));

  if (existing) {
    existing.qty += 1;
  } else {
    cart.push({ ...product, qty: 1 });
  }

  saveCart(cart);
  updateCartCount();
}

export function removeFromCart(productId) {
  saveCart(getCart().filter((item) => Number(item.id) !== Number(productId)));
  updateCartCount();
}

export function updateCartCount() {
  const count = getCart().reduce((sum, item) => sum + item.qty, 0);
  document.querySelectorAll("[data-cart-count]").forEach((element) => {
    element.textContent = count;
    element.style.display = count > 0 ? "flex" : "none";
  });
}

document.addEventListener("click", (event) => {
  const button = event.target.closest("[data-cart-add]");
  if (!button) return;
  addToCart(JSON.parse(button.dataset.product));
});

document.addEventListener("DOMContentLoaded", updateCartCount);
```

- [ ] **Step 2: Import cart module**

`resources/js/app.js`:

```js
import "./bootstrap";
import "./cart";
```

- [ ] **Step 3: Build assets**

Run:

```bash
npm run build
```

Expected: build succeeds.

- [ ] **Step 4: Commit cart**

```bash
git add .
git commit -m "feat: add storefront cart behavior"
```

### Task 11: Checkout Creates Dashboard Order and Opens WhatsApp

**Files:**

- Create: `app/Http/Controllers/Storefront/CheckoutController.php`
- Create: `app/Http/Requests/Storefront/StoreOrderRequest.php`
- Create: `app/Services/CartPayloadValidator.php`
- Create: `app/Services/WhatsAppOrderMessageBuilder.php`
- Create: `resources/views/storefront/checkout.blade.php`
- Create: `resources/views/storefront/order-success.blade.php`
- Modify: `routes/web.php`
- Test: `tests/Feature/Storefront/CheckoutOrderTest.php`

- [ ] **Step 1: Extend failing checkout HTTP test**

Add to `CheckoutOrderTest`:

```php
public function test_checkout_endpoint_creates_order_and_returns_whatsapp_url(): void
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

    $response = $this->post('/checkout', [
        'customer_name' => 'Ahmed',
        'customer_phone' => '+212600000001',
        'customer_city' => 'Casablanca',
        'customer_address' => 'Maarif',
        'notes' => 'Call first',
        'cart' => [
            ['id' => $product->id, 'qty' => 2],
        ],
    ]);

    $response->assertRedirect();
    $this->assertDatabaseHas('orders', [
        'customer_name' => 'Ahmed',
        'customer_phone' => '+212600000001',
        'status' => 'new',
        'total' => 96,
    ]);
}
```

- [ ] **Step 2: Run test to verify failure**

Run:

```bash
php artisan test tests/Feature/Storefront/CheckoutOrderTest.php
```

Expected: failure because `/checkout` POST route does not exist.

- [ ] **Step 3: Add checkout routes**

`routes/web.php`:

```php
use App\Http\Controllers\Storefront\CheckoutController;

Route::get('/cart', [CheckoutController::class, 'cart'])->name('cart');
Route::get('/checkout', [CheckoutController::class, 'create'])->name('checkout.create');
Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
Route::get('/order-success/{order:order_number}', [CheckoutController::class, 'success'])->name('checkout.success');
```

- [ ] **Step 4: Add validation request**

`StoreOrderRequest`:

```php
public function rules(): array
{
    return [
        'customer_name' => ['required', 'string', 'max:255'],
        'customer_phone' => ['required', 'string', 'max:40'],
        'customer_city' => ['nullable', 'string', 'max:255'],
        'customer_address' => ['nullable', 'string', 'max:255'],
        'notes' => ['nullable', 'string', 'max:1000'],
        'cart' => ['required', 'array', 'min:1'],
        'cart.*.id' => ['required', 'integer', 'exists:products,id'],
        'cart.*.qty' => ['required', 'integer', 'min:1', 'max:99'],
    ];
}
```

- [ ] **Step 5: Add WhatsApp message builder**

`WhatsAppOrderMessageBuilder`:

```php
public function build(Order $order): string
{
    $lines = [
        "Nouvelle commande City Auto Tech",
        "Commande: {$order->order_number}",
        "Client: {$order->customer_name}",
        "Telephone: {$order->customer_phone}",
        "Ville: {$order->customer_city}",
        "Adresse: {$order->customer_address}",
        "",
        "Produits:",
    ];

    foreach ($order->items as $item) {
        $lines[] = "- {$item->product_name} ({$item->product_sku}) x{$item->quantity}: {$item->line_total}";
    }

    $lines[] = "";
    $lines[] = "Total: {$order->total}";

    if ($order->notes) {
        $lines[] = "Notes: {$order->notes}";
    }

    return implode("\n", $lines);
}

public function urlFor(Order $order, string $phoneNumber): string
{
    $number = preg_replace('/\D+/', '', $phoneNumber);

    return 'https://wa.me/' . $number . '?text=' . rawurlencode($this->build($order));
}
```

- [ ] **Step 6: Add checkout controller**

`CheckoutController@store`:

```php
public function store(StoreOrderRequest $request, WhatsAppOrderMessageBuilder $builder): RedirectResponse
{
    $data = $request->validated();
    $productIds = collect($data['cart'])->pluck('id')->all();
    $products = Product::whereIn('id', $productIds)->get()->keyBy('id');

    $subtotal = collect($data['cart'])->sum(function ($item) use ($products) {
        return (float) $products[$item['id']]->price * (int) $item['qty'];
    });

    $order = DB::transaction(function () use ($data, $products, $subtotal) {
        $order = Order::create([
            'customer_name' => $data['customer_name'],
            'customer_phone' => $data['customer_phone'],
            'customer_city' => $data['customer_city'] ?? null,
            'customer_address' => $data['customer_address'] ?? null,
            'notes' => $data['notes'] ?? null,
            'status' => 'new',
            'subtotal' => $subtotal,
            'total' => $subtotal,
        ]);

        foreach ($data['cart'] as $item) {
            $product = $products[$item['id']];
            $qty = (int) $item['qty'];
            $order->items()->create([
                'product_id' => $product->id,
                'product_name' => $product->name,
                'product_sku' => $product->sku,
                'unit_price' => $product->price,
                'quantity' => $qty,
                'line_total' => (float) $product->price * $qty,
            ]);
        }

        return $order->load('items');
    });

    $whatsappUrl = $builder->urlFor($order, Setting::valueFor('whatsapp_number', '+212600000000'));

    return redirect()
        ->route('checkout.success', $order)
        ->with('whatsapp_url', $whatsappUrl);
}
```

- [ ] **Step 7: Run checkout tests**

Run:

```bash
php artisan test tests/Feature/Storefront/CheckoutOrderTest.php
```

Expected: `PASS`.

- [ ] **Step 8: Commit checkout**

```bash
git add .
git commit -m "feat: create WhatsApp checkout orders"
```

---

## Phase 6: Admin Product Management

### Task 12: Product CRUD Dashboard

**Files:**

- Create: `app/Http/Controllers/Admin/ProductController.php`
- Create: `app/Http/Requests/Admin/StoreProductRequest.php`
- Create: `app/Http/Requests/Admin/UpdateProductRequest.php`
- Create: `resources/views/admin/products/index.blade.php`
- Create: `resources/views/admin/products/create.blade.php`
- Create: `resources/views/admin/products/edit.blade.php`
- Modify: `routes/web.php`
- Test: `tests/Feature/Admin/ProductManagementTest.php`

- [ ] **Step 1: Add failing admin product route test**

Add:

```php
public function test_admin_can_create_product(): void
{
    $user = User::factory()->create();
    $category = Category::create(['name' => 'Huiles', 'slug' => 'huiles']);

    $this->actingAs($user)->post('/admin/products', [
        'category_id' => $category->id,
        'name' => 'New Oil',
        'slug' => 'new-oil',
        'sku' => 'NEW-OIL',
        'price' => 99.99,
        'stock_quantity' => 5,
        'is_active' => 1,
        'is_featured' => 0,
    ])->assertRedirect('/admin/products');

    $this->assertDatabaseHas('products', [
        'sku' => 'NEW-OIL',
        'price' => 99.99,
    ]);
}
```

- [ ] **Step 2: Run test to verify failure**

Run:

```bash
php artisan test tests/Feature/Admin/ProductManagementTest.php
```

Expected: route not found.

- [ ] **Step 3: Add resource route**

```php
use App\Http\Controllers\Admin\ProductController as AdminProductController;

Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('products', AdminProductController::class);
});
```

- [ ] **Step 4: Add request validation**

Rules:

```php
return [
    'category_id' => ['nullable', 'exists:categories,id'],
    'name' => ['required', 'string', 'max:255'],
    'slug' => ['required', 'string', 'max:255', Rule::unique('products', 'slug')->ignore($this->product)],
    'sku' => ['required', 'string', 'max:255', Rule::unique('products', 'sku')->ignore($this->product)],
    'tag' => ['nullable', 'string', 'max:255'],
    'short_description' => ['nullable', 'string', 'max:255'],
    'description' => ['nullable', 'string'],
    'price' => ['required', 'numeric', 'min:0'],
    'old_price' => ['nullable', 'numeric', 'min:0'],
    'stock_quantity' => ['required', 'integer', 'min:0'],
    'is_active' => ['boolean'],
    'is_featured' => ['boolean'],
    'specs' => ['nullable', 'array'],
    'image' => ['nullable', 'image', 'max:4096'],
];
```

- [ ] **Step 5: Add controller actions**

`store`:

```php
$data = $request->validated();
$data['is_active'] = $request->boolean('is_active');
$data['is_featured'] = $request->boolean('is_featured');
$product = Product::create($data);

if ($request->hasFile('image')) {
    $path = $request->file('image')->store('products', 'public');
    $product->images()->create([
        'path' => 'storage/' . $path,
        'alt_text' => $product->name,
        'is_primary' => true,
    ]);
}

return redirect()->route('admin.products.index')->with('status', 'Product created.');
```

`update` uses the same mapping and replaces primary image only when new image is uploaded.

- [ ] **Step 6: Add admin views**

Admin product list columns:

```text
Image | Name | SKU | Category | Price | Stock | Active | Featured | Actions
```

Product form fields:

```text
name, slug, sku, category_id, tag, short_description, description, price, old_price, stock_quantity, is_active, is_featured, image
```

- [ ] **Step 7: Run test**

Run:

```bash
php artisan test tests/Feature/Admin/ProductManagementTest.php
```

Expected: `PASS`.

- [ ] **Step 8: Commit product CRUD**

```bash
git add .
git commit -m "feat: add admin product management"
```

### Task 13: Category CRUD Dashboard

**Files:**

- Create: `app/Http/Controllers/Admin/CategoryController.php`
- Create: `app/Http/Requests/Admin/StoreCategoryRequest.php`
- Create: `app/Http/Requests/Admin/UpdateCategoryRequest.php`
- Create: `resources/views/admin/categories/index.blade.php`
- Create: `resources/views/admin/categories/create.blade.php`
- Create: `resources/views/admin/categories/edit.blade.php`
- Modify: `routes/web.php`
- Test: `tests/Feature/Admin/CategoryManagementTest.php`

- [ ] **Step 1: Add category HTTP CRUD test**

Add:

```php
public function test_admin_can_create_category(): void
{
    $user = User::factory()->create();

    $this->actingAs($user)->post('/admin/categories', [
        'name' => 'Filtres',
        'slug' => 'filtres',
        'description' => 'Filtres auto',
        'is_active' => 1,
        'sort_order' => 20,
    ])->assertRedirect('/admin/categories');

    $this->assertDatabaseHas('categories', [
        'slug' => 'filtres',
        'is_active' => true,
    ]);
}
```

- [ ] **Step 2: Run test to verify failure**

Run:

```bash
php artisan test tests/Feature/Admin/CategoryManagementTest.php
```

Expected: route not found.

- [ ] **Step 3: Add category resource route**

```php
Route::resource('categories', AdminCategoryController::class)->except('show');
```

- [ ] **Step 4: Implement controller and views**

CRUD fields:

```text
name, slug, description, is_active, sort_order
```

- [ ] **Step 5: Run test**

Run:

```bash
php artisan test tests/Feature/Admin/CategoryManagementTest.php
```

Expected: `PASS`.

- [ ] **Step 6: Commit category CRUD**

```bash
git add .
git commit -m "feat: add admin category management"
```

---

## Phase 7: Admin Orders and Commands

### Task 14: New Commands Dashboard

**Files:**

- Create: `app/Http/Controllers/Admin/OrderController.php`
- Create: `app/Http/Requests/Admin/UpdateOrderStatusRequest.php`
- Create: `resources/views/admin/orders/index.blade.php`
- Create: `resources/views/admin/orders/show.blade.php`
- Modify: `routes/web.php`
- Test: `tests/Feature/Admin/OrderManagementTest.php`

- [ ] **Step 1: Write failing admin order visibility test**

Create `tests/Feature/Admin/OrderManagementTest.php`:

```php
<?php

namespace Tests\Feature\Admin;

use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_see_new_orders(): void
    {
        $user = User::factory()->create();
        Order::create([
            'customer_name' => 'Ahmed',
            'customer_phone' => '+212600000001',
            'status' => 'new',
            'subtotal' => 100,
            'total' => 100,
        ]);

        $this->actingAs($user)
            ->get('/admin/orders?status=new')
            ->assertOk()
            ->assertSee('Ahmed')
            ->assertSee('new');
    }
}
```

- [ ] **Step 2: Run test to verify failure**

Run:

```bash
php artisan test tests/Feature/Admin/OrderManagementTest.php
```

Expected: route not found.

- [ ] **Step 3: Add routes**

```php
Route::get('orders', [AdminOrderController::class, 'index'])->name('orders.index');
Route::get('orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
Route::patch('orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.update-status');
```

- [ ] **Step 4: Implement order index**

Controller:

```php
$query = Order::query()->withCount('items')->latest();

if ($status = request('status')) {
    $query->where('status', $status);
}

$orders = $query->paginate(20)->withQueryString();

return view('admin.orders.index', compact('orders'));
```

View filters:

```text
All | New | Contacted | Confirmed | Preparing | Completed | Cancelled
```

Columns:

```text
Order Number | Customer | Phone | Items | Total | Status | Created | Actions
```

- [ ] **Step 5: Implement status update**

Allowed values:

```php
Rule::in(['new', 'contacted', 'confirmed', 'preparing', 'completed', 'cancelled'])
```

Controller:

```php
$order->update([
    'status' => $request->validated('status'),
    'contacted_at' => $request->validated('status') === 'contacted' ? now() : $order->contacted_at,
]);

return back()->with('status', 'Order status updated.');
```

- [ ] **Step 6: Run order tests**

Run:

```bash
php artisan test tests/Feature/Admin/OrderManagementTest.php
```

Expected: `PASS`.

- [ ] **Step 7: Commit orders dashboard**

```bash
git add .
git commit -m "feat: add admin order management"
```

---

## Phase 8: Dashboard Statistics

### Task 15: Stats Cards and Recent Commands

**Files:**

- Create: `app/Services/DashboardStatsService.php`
- Modify: `app/Http/Controllers/Admin/DashboardController.php`
- Modify: `resources/views/admin/dashboard.blade.php`
- Test: `tests/Feature/Admin/DashboardAccessTest.php`

- [ ] **Step 1: Add failing stats test**

Add:

```php
public function test_dashboard_shows_store_stats(): void
{
    $user = User::factory()->create();
    Product::factory()->count(3)->create(['is_active' => true]);
    Order::create([
        'customer_name' => 'Ahmed',
        'customer_phone' => '+212600000001',
        'status' => 'new',
        'subtotal' => 120,
        'total' => 120,
    ]);

    $this->actingAs($user)
        ->get('/admin')
        ->assertOk()
        ->assertSee('Total Products')
        ->assertSee('New Commands')
        ->assertSee('Estimated Revenue');
}
```

- [ ] **Step 2: Run test to verify failure**

Run:

```bash
php artisan test tests/Feature/Admin/DashboardAccessTest.php
```

Expected: missing text.

- [ ] **Step 3: Implement stats service**

```php
public function summary(): array
{
    return [
        'total_products' => Product::count(),
        'active_products' => Product::where('is_active', true)->count(),
        'total_orders' => Order::count(),
        'new_orders' => Order::where('status', 'new')->count(),
        'estimated_revenue' => Order::whereNotIn('status', ['cancelled'])->sum('total'),
        'monthly_orders' => Order::where('created_at', '>=', now()->startOfMonth())->count(),
        'recent_orders' => Order::latest()->take(8)->get(),
    ];
}
```

- [ ] **Step 4: Render dashboard**

Stats cards:

```text
Total Products
Active Products
Total Commands
New Commands
Monthly Commands
Estimated Revenue
```

Recent commands table:

```text
Order Number | Customer | Total | Status | Created
```

- [ ] **Step 5: Run dashboard tests**

Run:

```bash
php artisan test tests/Feature/Admin/DashboardAccessTest.php
```

Expected: `PASS`.

- [ ] **Step 6: Commit dashboard stats**

```bash
git add .
git commit -m "feat: add dashboard stats"
```

---

## Phase 9: Settings Dashboard

### Task 16: WhatsApp and Store Settings

**Files:**

- Create: `app/Http/Controllers/Admin/SettingController.php`
- Create: `app/Http/Requests/Admin/UpdateSettingsRequest.php`
- Create: `resources/views/admin/settings/edit.blade.php`
- Modify: `routes/web.php`
- Test: `tests/Feature/Admin/SettingsManagementTest.php`

- [ ] **Step 1: Add failing settings update test**

Add:

```php
public function test_admin_can_update_whatsapp_number(): void
{
    $user = User::factory()->create();

    $this->actingAs($user)->patch('/admin/settings', [
        'store_name' => 'City Auto Tech',
        'currency' => '$',
        'whatsapp_number' => '+212611111111',
        'low_stock_threshold' => '3',
    ])->assertRedirect('/admin/settings');

    $this->assertSame('+212611111111', Setting::valueFor('whatsapp_number'));
}
```

- [ ] **Step 2: Run test to verify failure**

Run:

```bash
php artisan test tests/Feature/Admin/SettingsManagementTest.php
```

Expected: route not found.

- [ ] **Step 3: Add settings routes**

```php
Route::get('settings', [AdminSettingController::class, 'edit'])->name('settings.edit');
Route::patch('settings', [AdminSettingController::class, 'update'])->name('settings.update');
```

- [ ] **Step 4: Implement update**

```php
foreach ($request->validated() as $key => $value) {
    Setting::updateOrCreate(['key' => $key], ['value' => $value]);
}

return redirect()->route('admin.settings.edit')->with('status', 'Settings updated.');
```

- [ ] **Step 5: Run tests**

Run:

```bash
php artisan test tests/Feature/Admin/SettingsManagementTest.php
```

Expected: `PASS`.

- [ ] **Step 6: Commit settings dashboard**

```bash
git add .
git commit -m "feat: add admin store settings"
```

---

## Phase 10: Final Static File Cleanup

### Task 17: Replace Static Pages with Laravel Routes

**Files:**

- Move old static files to: `legacy-static/`
- Modify: `routes/web.php`
- Modify: Blade nav links.

- [ ] **Step 1: Confirm all Laravel routes cover old pages**

Mapping:

```text
index.html      -> /
products.html   -> /products
product.html?id -> /products/{slug}
panier.html     -> /cart
```

- [ ] **Step 2: Move legacy static pages**

Run:

```bash
mkdir legacy-static
move index.html legacy-static/
move products.html legacy-static/
move product.html legacy-static/
move panier.html legacy-static/
```

- [ ] **Step 3: Update navigation links**

Use:

```blade
{{ route('home') }}
{{ route('products.index') }}
{{ route('cart') }}
{{ route('checkout.create') }}
```

- [ ] **Step 4: Run full tests**

Run:

```bash
php artisan test
npm run build
```

Expected: all tests pass and assets build.

- [ ] **Step 5: Commit cleanup**

```bash
git add .
git commit -m "chore: replace static pages with Laravel routes"
```

---

## Phase 11: Manual QA Checklist

- [ ] Visit `/` and confirm homepage renders with seeded products.
- [ ] Visit `/products` and confirm products come from database.
- [ ] Search product by SKU and confirm filtering works.
- [ ] Open a product detail page and confirm image, price, specs, and add-to-cart work.
- [ ] Add two products to cart.
- [ ] Visit `/cart` and confirm quantities and totals.
- [ ] Submit checkout.
- [ ] Confirm order appears in `/admin/orders?status=new`.
- [ ] Confirm WhatsApp URL opens with order details.
- [ ] Login to `/admin`.
- [ ] Create a product with image.
- [ ] Edit product price and confirm storefront updates.
- [ ] Change order status to `contacted`.
- [ ] Confirm dashboard stats update.
- [ ] Update WhatsApp number in settings.
- [ ] Run `php artisan test`.
- [ ] Run `npm run build`.

## Deployment Notes

- Production server must support PHP, Composer, Node build artifacts, and MySQL/MariaDB.
- Run:

```bash
composer install --no-dev --optimize-autoloader
npm ci
npm run build
php artisan migrate --force
php artisan storage:link
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

- Ensure `APP_URL`, database credentials, and WhatsApp number setting are correct.
- Use a real admin password and delete or change seeded `admin@cityautotech.local` credentials before production.

## Self-Review

- Storefront requirements are covered by Phases 4 and 5.
- WhatsApp request flow is covered by Task 11.
- Admin product/price management is covered by Task 12.
- Dashboard stats are covered by Task 15.
- New commands/orders are covered by Task 14.
- Settings for WhatsApp and currency are covered by Task 16.
- Static-to-Laravel migration and cleanup are covered by Task 17.
- No unresolved implementation placeholders remain in this plan.
