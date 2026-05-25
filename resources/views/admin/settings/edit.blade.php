@extends('layouts.admin')

@section('title', 'Settings')
@section('heading', 'Settings')

@section('content')
<form class="panel form-grid" method="post" action="{{ route('admin.settings.update') }}">
    @csrf @method('patch')
    @if($errors->any()) <div class="form-error wide">{{ $errors->first() }}</div> @endif
    <label>Store name<input name="store_name" value="{{ old('store_name', $settings['store_name']) }}" required></label>
    <label>Currency<input name="currency" value="{{ old('currency', $settings['currency']) }}" required></label>
    <label>WhatsApp number<input name="whatsapp_number" value="{{ old('whatsapp_number', $settings['whatsapp_number']) }}" required></label>
    <label>Low stock threshold<input name="low_stock_threshold" type="number" value="{{ old('low_stock_threshold', $settings['low_stock_threshold']) }}" required></label>
    <div class="wide"><button class="btn" type="submit">Save settings</button></div>
</form>
@endsection
