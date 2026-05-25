@extends('layouts.admin')

@section('title', $order->order_number)
@section('heading', $order->order_number)

@section('content')
<section class="order-grid">
    <div class="panel">
        <h2>Command details</h2>
        <p><strong>Customer:</strong> {{ $order->customer_name }}</p>
        <p><strong>Phone:</strong> {{ $order->customer_phone }}</p>
        <p><strong>City:</strong> {{ $order->customer_city ?: '-' }}</p>
        <p><strong>Address:</strong> {{ $order->customer_address ?: '-' }}</p>
        <p><strong>Notes:</strong> {{ $order->notes ?: '-' }}</p>
        <a class="btn" href="{{ $whatsappUrl }}" target="_blank" rel="noopener">Contact on WhatsApp</a>
    </div>
    <div class="panel">
        <h2>Status</h2>
        <form method="post" action="{{ route('admin.orders.update-status', $order) }}">
            @csrf @method('patch')
            <select name="status">
                @foreach($statuses as $status)
                    <option value="{{ $status }}" @selected($order->status === $status)>{{ ucfirst($status) }}</option>
                @endforeach
            </select>
            <button class="btn small" type="submit">Update</button>
        </form>
    </div>
</section>
<section class="panel">
    <h2>Items</h2>
    <table class="admin-table">
        <thead><tr><th>Product</th><th>SKU</th><th>Qty</th><th>Unit</th><th>Total</th></tr></thead>
        <tbody>
        @foreach($order->items as $item)
            <tr>
                <td>{{ $item->product_name }}</td>
                <td>{{ $item->product_sku }}</td>
                <td>{{ $item->quantity }}</td>
                <td>${{ number_format((float) $item->unit_price, 2) }}</td>
                <td>${{ number_format((float) $item->line_total, 2) }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
    <h3>Total: ${{ number_format((float) $order->total, 2) }}</h3>
</section>
@endsection
