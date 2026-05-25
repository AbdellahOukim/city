<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $oil = Category::where('slug', 'huiles-moteur')->firstOrFail();
        $products = [
            ['name' => 'ProGuard 5W-40', 'slug' => 'proguard-5w-40', 'sku' => 'PG-540-5L', 'tag' => 'BEST SELLER', 'price' => 48, 'old_price' => 56, 'image' => 'images/product_1.png', 'specs' => ['viscosite' => '5W-40', 'volume' => '5L', 'type' => '100% synthetique']],
            ['name' => 'Titanium Edge 5W-30', 'slug' => 'titanium-edge-5w-30', 'sku' => 'TE-530-5L', 'tag' => 'NOUVEAU', 'price' => 52, 'old_price' => null, 'image' => 'images/product_2.png', 'specs' => ['viscosite' => '5W-30', 'volume' => '5L', 'type' => 'Faible friction']],
            ['name' => 'SuperTech 5W-30', 'slug' => 'supertech-5w-30', 'sku' => 'ST-530-5L', 'tag' => 'POPULAIRE', 'price' => 44, 'old_price' => 49, 'image' => 'images/product_3.png', 'specs' => ['viscosite' => '5W-30', 'volume' => '5L', 'type' => 'Haut kilometrage']],
            ['name' => 'Xtreme Force 5W-40', 'slug' => 'xtreme-force-5w-40', 'sku' => 'XF-540-5L', 'tag' => 'PRO', 'price' => 58, 'old_price' => null, 'image' => 'images/product_4.png', 'specs' => ['viscosite' => '5W-40', 'volume' => '5L', 'type' => 'Turbo & GDI']],
            ['name' => 'Max Power 5W-30', 'slug' => 'max-power-5w-30', 'sku' => 'MP-530-5L', 'tag' => 'BON PRIX', 'price' => 39, 'old_price' => 45, 'image' => 'images/product_5.png', 'specs' => ['viscosite' => '5W-30', 'volume' => '5L', 'type' => 'Usage quotidien']],
            ['name' => 'Mega Shield 0W-20', 'slug' => 'mega-shield-0w-20', 'sku' => 'MS-020-5L', 'tag' => 'NOUVEAU', 'price' => 62, 'old_price' => null, 'image' => 'images/product_6.png', 'specs' => ['viscosite' => '0W-20', 'volume' => '5L', 'type' => 'Hybride']],
            ['name' => 'Ultra Boost 5W-30', 'slug' => 'ultra-boost-5w-30', 'sku' => 'UB-530-5L', 'tag' => 'CIRCUIT', 'price' => 68, 'old_price' => 74, 'image' => 'images/product_7.png', 'specs' => ['viscosite' => '5W-30', 'volume' => '5L', 'type' => 'Haute performance']],
            ['name' => 'Pro Perform 5W-30', 'slug' => 'pro-perform-5w-30', 'sku' => 'PP-530-5L', 'tag' => 'DIESEL', 'price' => 54, 'old_price' => null, 'image' => 'images/product_8.png', 'specs' => ['viscosite' => '5W-30', 'volume' => '5L', 'type' => 'Diesel']],
        ];

        foreach ($products as $item) {
            $product = Product::updateOrCreate(
                ['sku' => $item['sku']],
                [
                    'category_id' => $oil->id,
                    'name' => $item['name'],
                    'slug' => $item['slug'],
                    'tag' => $item['tag'],
                    'short_description' => $item['specs']['type'].' - '.$item['specs']['volume'],
                    'description' => 'Produit premium City Auto Tech pret pour commande WhatsApp.',
                    'price' => $item['price'],
                    'old_price' => $item['old_price'],
                    'stock_quantity' => 10,
                    'specs' => $item['specs'],
                    'is_active' => true,
                    'is_featured' => in_array($item['sku'], ['PG-540-5L', 'TE-530-5L', 'UB-530-5L', 'XF-540-5L'], true),
                ]
            );

            $product->images()->updateOrCreate(
                ['is_primary' => true],
                ['path' => $item['image'], 'alt_text' => $item['name'], 'sort_order' => 0]
            );
        }
    }
}
