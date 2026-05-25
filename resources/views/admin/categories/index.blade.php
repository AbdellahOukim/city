@extends('layouts.admin')

@section('title', 'Categories')
@section('heading', 'Categories')

@section('content')
<section class="panel">
    <div class="panel-head">
        <h2>Categories</h2>
        <a class="btn small" href="{{ route('admin.categories.create') }}">Add category</a>
    </div>
    <table class="admin-table">
        <thead><tr><th>Name</th><th>Slug</th><th>Sort</th><th>Active</th><th></th></tr></thead>
        <tbody>
        @foreach($categories as $category)
            <tr>
                <td>{{ $category->name }}</td>
                <td>{{ $category->slug }}</td>
                <td>{{ $category->sort_order }}</td>
                <td>{{ $category->is_active ? 'Yes' : 'No' }}</td>
                <td class="row-actions">
                    <a href="{{ route('admin.categories.edit', $category) }}">Edit</a>
                    <form method="post" action="{{ route('admin.categories.destroy', $category) }}">
                        @csrf @method('delete')
                        <button type="submit">Delete</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</section>
@endsection
