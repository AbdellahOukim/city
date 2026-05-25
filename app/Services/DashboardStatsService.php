<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Product;

class DashboardStatsService
{
    public function summary(): array
    {
        return [
            'total_products' => Product::count(),
            'active_products' => Product::where('is_active', true)->count(),
            'total_orders' => Order::count(),
            'new_orders' => Order::where('status', 'new')->count(),
            'monthly_orders' => Order::where('created_at', '>=', now()->startOfMonth())->count(),
            'estimated_revenue' => Order::where('status', '!=', 'cancelled')->sum('total'),
            'recent_orders' => Order::latest()->take(8)->get(),
        ];
    }
}
