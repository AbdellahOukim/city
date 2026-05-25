<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\Setting;
use App\Services\WhatsAppOrderMessageBuilder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function cart(): View
    {
        $recommendedProducts = Product::with('primaryImage', 'category')
            ->where('is_active', true)
            ->inRandomOrder()
            ->take(4)
            ->get();

        return view('storefront.cart', compact('recommendedProducts'));
    }

    public function create(): View
    {
        return view('storefront.checkout');
    }

    public function store(Request $request, WhatsAppOrderMessageBuilder $builder): RedirectResponse
    {
        $data = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_phone' => ['required', 'string', 'max:40'],
            'customer_city' => ['nullable', 'string', 'max:255'],
            'customer_address' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'cart' => ['required', 'array', 'min:1'],
            'cart.*.id' => ['required', 'integer', 'exists:products,id'],
            'cart.*.qty' => ['required', 'integer', 'min:1', 'max:99'],
        ]);

        $products = Product::whereIn('id', collect($data['cart'])->pluck('id'))->get()->keyBy('id');
        $subtotal = collect($data['cart'])->sum(fn ($item) => (float) $products[$item['id']]->price * (int) $item['qty']);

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
                $quantity = (int) $item['qty'];

                $order->items()->create([
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'product_sku' => $product->sku,
                    'unit_price' => $product->price,
                    'quantity' => $quantity,
                    'line_total' => (float) $product->price * $quantity,
                ]);
            }

            return $order->load('items');
        });

        return redirect()
            ->route('checkout.success', $order)
            ->with('whatsapp_url', $builder->urlFor($order, Setting::valueFor('whatsapp_number', '+212600000000')));
    }

    public function success(Order $order): View
    {
        $order->load('items');

        return view('storefront.order-success', [
            'order' => $order,
            'whatsappUrl' => session('whatsapp_url'),
        ]);
    }
}
