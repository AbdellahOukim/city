@extends('layouts.storefront')

@section('title', 'Checkout — City Auto Tech')
@section('navClass', 'scrolled')

@section('content')
{{-- ============ PAGE HEADER ============ --}}
<header class="page-header">
    <div class="page-eyebrow">FINALISER</div>
    <h1 class="page-title">Demande <span class="y">WhatsApp</span></h1>
</header>

{{-- ============ CHECKOUT ============ --}}
<section class="checkout-section">
    <div class="checkout-grid">
        <form class="form-card" method="post" action="{{ route('checkout.store') }}" id="checkoutForm">
            @csrf
            <div id="checkoutCartFields"></div>
            @if($errors->any())
                <div class="form-error">{{ $errors->first() }}</div>
            @endif
            <label>Nom complet<input name="customer_name" value="{{ old('customer_name') }}" required></label>
            <label>Téléphone<input name="customer_phone" value="{{ old('customer_phone') }}" required></label>
            <label>Ville<input name="customer_city" value="{{ old('customer_city') }}"></label>
            <label>Adresse<input name="customer_address" value="{{ old('customer_address') }}"></label>
            <label>Notes<textarea name="notes">{{ old('notes') }}</textarea></label>
            <button class="btn-y" type="submit" style="width:100%;justify-content:center;padding:16px 24px;font-size:15px;border-radius:14px">
                Créer commande et ouvrir WhatsApp
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
            </button>
        </form>
        <aside class="order-summary">
            <div class="order-summary-title">Votre panier</div>
            <div id="checkoutSummary"></div>
            <hr class="summary-divider">
            <div class="summary-total">
                <span class="label">Total</span>
                <span class="value" id="checkoutTotal">$0.00</span>
            </div>
        </aside>
    </div>
</section>
@endsection
