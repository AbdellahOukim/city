<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Setting;
use App\Services\WhatsAppOrderMessageBuilder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(): View
    {
        $query = Order::withCount('items')->latest();

        if ($status = request('status')) {
            $query->where('status', $status);
        }

        return view('admin.orders.index', [
            'orders' => $query->paginate(20)->withQueryString(),
            'statuses' => Order::STATUSES,
        ]);
    }

    public function show(Order $order, WhatsAppOrderMessageBuilder $builder): View
    {
        $order->load('items');

        return view('admin.orders.show', [
            'order' => $order,
            'statuses' => Order::STATUSES,
            'whatsappUrl' => $builder->urlFor($order, Setting::valueFor('whatsapp_number', '+212600000000')),
        ]);
    }

    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $data = $request->validate(['status' => ['required', Rule::in(Order::STATUSES)]]);
        $order->update([
            'status' => $data['status'],
            'contacted_at' => $data['status'] === 'contacted' ? now() : $order->contacted_at,
        ]);

        return back()->with('status', 'Order status updated.');
    }
}
