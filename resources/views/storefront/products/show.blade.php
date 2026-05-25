@extends('layouts.storefront')

@section('title', $product->name.' — City Auto Tech')
@section('navClass', 'scrolled')

@section('content')
{{-- Breadcrumb --}}
<div class="product-detail-breadcrumb">
    <a href="{{ route('home') }}">Accueil</a>
    <span class="sep">&gt;</span>
    <a href="{{ route('products.index') }}">Produits</a>
    <span class="sep">&gt;</span>
    <span class="current">{{ $product->name }}</span>
</div>

{{-- Product detail --}}
<div class="product-detail">
    <div class="gallery" id="productGallery">
        @if($product->tag)
            @php $isNew = strtolower($product->tag) === 'nouveau'; @endphp
            <span class="badge {{ $isNew ? 'new' : '' }}">{{ $product->tag }}</span>
        @endif
        <button class="fav-btn" onclick="this.classList.toggle('on')" aria-label="Favoris">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2"><path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1-1.1a5.5 5.5 0 1 0-7.8 7.8l8.8 8.8 8.8-8.8a5.5 5.5 0 0 0 0-7.8Z"/></svg>
        </button>
        <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}" id="productImg">
    </div>

    <div class="product-info" id="productInfo">
        <div class="product-sku">{{ $product->sku }}</div>
        <h1 class="product-title-detail">{{ $product->name }}</h1>
        <div class="rating">
            <span class="stars">
                @for($i = 0; $i < 5; $i++)
                <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="1"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87L18.18 21 12 17.27 5.82 21 7 14.14l-5-4.87 6.91-1.01L12 2z"/></svg>
                @endfor
            </span>
            <span class="count">4.8 (128 avis)</span>
        </div>
        <div class="price-row">
            <span class="current-price">${{ number_format((float) $product->price, 2) }}</span>
            @if($product->old_price)
                <span class="old-price">${{ number_format((float) $product->old_price, 2) }}</span>
                <span class="save-tag">-{{ round((1 - $product->price / $product->old_price) * 100) }}%</span>
            @endif
        </div>
        <div class="spec-line">{{ $product->short_description }}</div>
        <p class="product-desc">{{ $product->description }}</p>
        <div class="separator"></div>

        @if($product->specs && count($product->specs))
        <table class="specs-table">
            @foreach($product->specs as $key => $value)
            <tr><td>{{ $key }}</td><td>{{ $value }}</td></tr>
            @endforeach
        </table>
        @endif

        <div class="qty-row">
            <span class="qty-label">Quantité</span>
            <div class="qty-selector">
                <button id="qtyMinus" aria-label="Diminuer">−</button>
                <input type="text" class="qty-val" id="qtyVal" value="1" readonly>
                <button id="qtyPlus" aria-label="Augmenter">+</button>
            </div>
        </div>

        @php
            $cartProduct = [
                'id' => $product->id,
                'name' => $product->name,
                'sku' => $product->sku,
                'price' => (float) $product->price,
                'image' => $product->imageUrl(),
                'spec' => $product->short_description,
            ];
        @endphp

        <div class="action-buttons">
            <button class="btn-add-cart" id="addToCartBtn" data-product='@json($cartProduct)'>
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 3h2l2.4 12.5a2 2 0 0 0 2 1.5h9.7a2 2 0 0 0 2-1.6L23 6H6"/><circle cx="9" cy="20" r="1.5"/><circle cx="18" cy="20" r="1.5"/></svg>
                Ajouter au Panier
            </button>
            <button class="btn-buy-now" id="buyNowBtn">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                Acheter Maintenant
            </button>
        </div>

        <div class="info-badges">
            <div class="info-badge">
                <div class="ib-icon">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="8" width="22" height="12" rx="2"/><path d="M7 8V6a5 5 0 0 1 10 0v2"/><path d="M1 14h22"/></svg>
                </div>
                <span>Livraison gratuite à partir de 75$</span>
            </div>
            <div class="info-badge">
                <div class="ib-icon">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 12a9 9 0 1 0 18 0 9 9 0 0 0-18 0z"/><path d="M14 8l-4 4 4 4"/></svg>
                </div>
                <span>Retours sous 30 jours</span>
            </div>
        </div>
    </div>
</div>

{{-- Similar products --}}
@if($relatedProducts->isNotEmpty())
<div class="similar" id="similarSection">
    <div class="similar-head">
        <span class="similar-eyebrow">RECOMMANDATIONS</span>
        <h2 class="similar-title">Vous aimerez aussi</h2>
    </div>
    <div class="sgrid" id="similarGrid">
        @foreach($relatedProducts as $related)
            @include('storefront.partials.product-card', ['product' => $related])
        @endforeach
    </div>
</div>
@endif

@push('scripts')
<script>
    gsap.registerPlugin(ScrollTrigger);

    // Quantity selector
    let qty = 1;
    const qtyVal = document.getElementById('qtyVal');
    document.getElementById('qtyMinus').addEventListener('click', () => {
        if(qty > 1){ qty--; qtyVal.value = qty; }
    });
    document.getElementById('qtyPlus').addEventListener('click', () => {
        if(qty < 10){ qty++; qtyVal.value = qty; }
    });

    // Add to cart
    document.getElementById('addToCartBtn').addEventListener('click', function() {
        const product = JSON.parse(this.dataset.product);
        for(let i = 0; i < qty; i++) addProductToCart(product);
        showToast('Produit ajouté au panier !');
    });

    // Buy now
    document.getElementById('buyNowBtn').addEventListener('click', () => {
        const product = JSON.parse(document.getElementById('addToCartBtn').dataset.product);
        for(let i = 0; i < qty; i++) addProductToCart(product);
        window.location.href = '{{ route("cart") }}';
    });

    // GSAP animations
    gsap.from('#productGallery', { opacity:0, x:-60, duration:1, ease:'power3.out', delay:0.2 });
    gsap.from('#productInfo', { opacity:0, x:60, duration:1, ease:'power3.out', delay:0.35 });

    // Similar cards animation
    document.querySelectorAll('.sgrid .card').forEach((card, i) => {
        card.style.setProperty('--i', i);
        gsap.from(card, {
            y:50, opacity:0, duration:0.7, delay:i*0.1, ease:'power3.out',
            scrollTrigger:{ trigger:card, start:'top 90%' },
            onComplete: () => card.classList.add('in-view')
        });
    });

    gsap.from('.similar-eyebrow, .similar-title', {
        y:40, opacity:0, duration:.8, ease:'power3.out', stagger:.1,
        scrollTrigger:{ trigger:'.similar-head', start:'top 85%' }
    });
</script>
@endpush
@endsection
