@extends('layouts.admin')

@section('title', 'Dashboard')
@section('heading', 'Dashboard')

@section('content')
<section class="stats-grid">
    <div class="stat-card"><span>Total Products</span><strong>{{ $stats['total_products'] }}</strong></div>
    <div class="stat-card"><span>Active Products</span><strong>{{ $stats['active_products'] }}</strong></div>
    <div class="stat-card"><span>Total Commands</span><strong>{{ $stats['total_orders'] }}</strong></div>
    <div class="stat-card urgent"><span>New Commands</span><strong>{{ $stats['new_orders'] }}</strong></div>
    <div class="stat-card"><span>Monthly Commands</span><strong>{{ $stats['monthly_orders'] }}</strong></div>
    <div class="stat-card"><span>Estimated Revenue</span><strong>${{ number_format((float) $stats['estimated_revenue'], 2) }}</strong></div>
</section>

<section class="panel">
    <div class="panel-head">
        <h2>Recent Commands</h2>
        <a href="{{ route('admin.orders.index', ['status' => 'new']) }}">View new</a>
    </div>
    <table class="admin-table">
        <thead><tr><th>Order</th><th>Customer</th><th>Total</th><th>Status</th><th>Date</th></tr></thead>
        <tbody>
        @forelse($stats['recent_orders'] as $order)
            <tr>
                <td><a href="{{ route('admin.orders.show', $order) }}">{{ $order->order_number }}</a></td>
                <td>{{ $order->customer_name }}</td>
                <td>${{ number_format((float) $order->total, 2) }}</td>
                <td><span class="status {{ $order->status }}">{{ $order->status }}</span></td>
                <td>{{ $order->created_at->format('Y-m-d H:i') }}</td>
            </tr>
        @empty
            <tr><td colspan="5">No commands yet.</td></tr>
        @endforelse
        </tbody>
    </table>
</section>
@endsection
