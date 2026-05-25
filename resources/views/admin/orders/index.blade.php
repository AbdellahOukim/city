@extends('layouts.admin')

@section('title', 'Commands')
@section('heading', 'Commands')

@section('content')
<section class="panel">
    <div class="filters">
        <a @class(['active' => !request('status')]) href="{{ route('admin.orders.index') }}">All</a>
        @foreach($statuses as $status)
            <a @class(['active' => request('status') === $status]) href="{{ route('admin.orders.index', ['status' => $status]) }}">{{ ucfirst($status) }}</a>
        @endforeach
    </div>
    <table class="admin-table">
        <thead><tr><th>Order</th><th>Customer</th><th>Phone</th><th>Items</th><th>Total</th><th>Status</th><th>Date</th><th></th></tr></thead>
        <tbody>
        @forelse($orders as $order)
            <tr>
                <td>{{ $order->order_number }}</td>
                <td>{{ $order->customer_name }}</td>
                <td>{{ $order->customer_phone }}</td>
                <td>{{ $order->items_count }}</td>
                <td>${{ number_format((float) $order->total, 2) }}</td>
                <td><span class="status {{ $order->status }}">{{ $order->status }}</span></td>
                <td>{{ $order->created_at->format('Y-m-d H:i') }}</td>
                <td><a href="{{ route('admin.orders.show', $order) }}">Open</a></td>
            </tr>
        @empty
            <tr><td colspan="8">No commands yet.</td></tr>
        @endforelse
        </tbody>
    </table>
    {{ $orders->links() }}
</section>
@endsection
