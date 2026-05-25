@extends('layouts.admin')

@section('title', 'Products')
@section('heading', 'Products')

@section('content')
<section class="panel">
    <div class="panel-head">
        <h2>Products</h2>
        <a class="btn small" href="{{ route('admin.products.create') }}">Add product</a>
    </div>
    <table class="admin-table">
        <thead><tr><th>Image</th><th>Name</th><th>SKU</th><th>Category</th><th>Price</th><th>Stock</th><th>State</th><th></th></tr></thead>
        <tbody>
        @foreach($products as $product)
            <tr>
                <td><img class="table-img" src="{{ $product->imageUrl() }}" alt=""></td>
                <td>{{ $product->name }}</td>
                <td>{{ $product->sku }}</td>
                <td>{{ $product->category?->name ?: '-' }}</td>
                <td>${{ number_format((float) $product->price, 2) }}</td>
                <td>{{ $product->stock_quantity }}</td>
                <td>{{ $product->is_active ? 'Active' : 'Hidden' }}</td>
                <td class="row-actions">
                    <a href="{{ route('admin.products.edit', $product) }}">Edit</a>
                    <form method="post" action="{{ route('admin.products.destroy', $product) }}">
                        @csrf @method('delete')
                        <button type="submit">Delete</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
    {{ $products->links() }}
</section>
@endsection
