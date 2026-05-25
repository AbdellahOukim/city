@extends('layouts.admin')

@section('title', $category->exists ? 'Edit Category' : 'Add Category')
@section('heading', $category->exists ? 'Edit Category' : 'Add Category')

@section('content')
<form class="panel form-grid" method="post" action="{{ $category->exists ? route('admin.categories.update', $category) : route('admin.categories.store') }}">
    @csrf
    @if($category->exists) @method('put') @endif
    @if($errors->any()) <div class="form-error wide">{{ $errors->first() }}</div> @endif
    <label>Name<input name="name" value="{{ old('name', $category->name) }}" required></label>
    <label>Slug<input name="slug" value="{{ old('slug', $category->slug) }}"></label>
    <label>Sort order<input name="sort_order" type="number" value="{{ old('sort_order', $category->sort_order ?? 0) }}" required></label>
    <label class="check"><input name="is_active" type="checkbox" value="1" @checked(old('is_active', $category->is_active))> Active</label>
    <label class="wide">Description<textarea name="description">{{ old('description', $category->description) }}</textarea></label>
    <div class="wide form-actions">
        <button class="btn" type="submit">Save category</button>
        <a class="btn ghost" href="{{ route('admin.categories.index') }}">Cancel</a>
    </div>
</form>
@endsection
