@extends('layouts.storefront')

@section('title', 'Commande créée — City Auto Tech')
@section('navClass', 'scrolled')

@section('content')
<section class="success-section">
    <div class="success-box">
        <div class="page-eyebrow" style="margin-bottom:8px">COMMANDE CRÉÉE</div>
        <h1>{{ $order->order_number }}</h1>
        <p>Votre demande est enregistrée dans notre dashboard. Envoyez maintenant le message WhatsApp pour confirmer rapidement.</p>
        <div class="success-actions">
            @if($whatsappUrl)
                <a class="btn-y" href="{{ $whatsappUrl }}" target="_blank" rel="noopener" style="padding:14px 24px;font-size:15px;border-radius:14px">
                    Ouvrir WhatsApp
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                </a>
            @endif
            <a class="btn-ghost" href="{{ route('products.index') }}" style="padding:14px 24px;font-size:15px;border-radius:14px">Retour boutique</a>
        </div>
    </div>
</section>
<script>localStorage.removeItem('cityautotech_cart');</script>
@endsection
