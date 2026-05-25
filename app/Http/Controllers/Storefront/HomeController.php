<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $featuredProducts = Product::with('primaryImage', 'category')
            ->where('is_active', true)
            ->latest()
            ->take(8)
            ->get();

        $homeProducts = $featuredProducts->map(function (Product $product): array {
            $categorySlug = $product->category?->slug;
            $categoryMap = [
                'huiles-moteur' => 'oil',
                'filtres' => 'filter',
                'liquides' => 'coolant',
                'additifs' => 'addon',
            ];

            $cartProduct = [
                'id' => $product->id,
                'name' => $product->name,
                'sku' => $product->sku,
                'price' => (float) $product->price,
                'image' => $product->imageUrl(),
            ];

            return [
                'id' => $product->id,
                'img' => $product->imageUrl(),
                'title' => $product->name,
                'cat' => $categoryMap[$categorySlug] ?? 'oil',
                'spec' => $product->short_description ?: ($product->category?->name ?? 'Produit premium'),
                'tag' => $product->tag ?: 'PREMIUM',
                'price' => '$' . number_format((float) $product->price, 0),
                'old' => $product->old_price ? '$' . number_format((float) $product->old_price, 0) : null,
                'sku' => $product->sku,
                'url' => route('products.show', $product),
                'cart' => $cartProduct,
            ];
        })->values();

        return view('storefront.home', compact('featuredProducts', 'homeProducts'));
    }
}
