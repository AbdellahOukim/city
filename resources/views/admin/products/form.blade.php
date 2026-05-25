@extends('layouts.admin')

@section('title', $product->exists ? 'Edit Product' : 'Add Product')
@section('heading', $product->exists ? 'Edit Product' : 'Add Product')

@section('content')
<form class="panel form-grid" method="post" enctype="multipart/form-data" action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}">
    @csrf
    @if($product->exists) @method('put') @endif
    @if($errors->any()) <div class="form-error wide">{{ $errors->first() }}</div> @endif
    <label>Name<input name="name" value="{{ old('name', $product->name) }}" required></label>
    <label>Slug<input name="slug" value="{{ old('slug', $product->slug) }}"></label>
    <label>SKU<input name="sku" value="{{ old('sku', $product->sku) }}" required></label>
    <label>Category
        <select name="category_id">
            <option value="">No category</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id) == $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
    </label>
    <label>Tag<input name="tag" value="{{ old('tag', $product->tag) }}"></label>
    <label>Price<input name="price" type="number" step="0.01" value="{{ old('price', $product->price) }}" required></label>
    <label>Old price<input name="old_price" type="number" step="0.01" value="{{ old('old_price', $product->old_price) }}"></label>
    <label>Stock<input name="stock_quantity" type="number" value="{{ old('stock_quantity', $product->stock_quantity ?? 0) }}" required></label>
    <label class="wide">Short description<input name="short_description" value="{{ old('short_description', $product->short_description) }}"></label>
    <label class="wide">Description<textarea name="description">{{ old('description', $product->description) }}</textarea></label>
    <label class="wide">Specs, one per line as key: value<textarea name="specs_text">{{ old('specs_text', collect($product->specs ?? [])->map(fn($v,$k) => $k.': '.$v)->implode("\n")) }}</textarea></label>
    <label>Image<input name="image" type="file" accept="image/*"></label>
    <label class="check"><input name="is_active" type="checkbox" value="1" @checked(old('is_active', $product->is_active))> Active</label>
    <label class="check"><input name="is_featured" type="checkbox" value="1" @checked(old('is_featured', $product->is_featured))> Featured</label>
    <div class="wide form-actions">
        <button class="btn" type="submit">Save product</button>
        <a class="btn ghost" href="{{ route('admin.products.index') }}">Cancel</a>
    </div>
</form>
@endsection
