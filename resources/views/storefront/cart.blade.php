@extends('layouts.storefront')

@section('title', 'City Auto Tech — Mon Panier')
@section('navClass', 'scrolled')
@section('cartActiveClass', 'cart-active')

@section('content')
{{-- ============ PAGE HEADER ============ --}}
<header class="page-header">
    <div class="page-eyebrow">MON PANIER</div>
    <h1 class="page-title">Votre <span class="y">Panier</span></h1>
    <div class="page-count" id="pageCount">(0 articles)</div>
</header>

{{-- ============ CART ============ --}}
<section class="cart-section">
    <div class="cart-grid">
        <div id="cartContainer">
            {{-- Rendered by JS --}}
        </div>

        <div class="order-summary" id="orderSummary">
            <div class="order-summary-title">Récapitulatif</div>
            <div class="summary-row">
                <span class="label">Sous-total</span>
                <span class="value" id="subtotal">$0</span>
            </div>
            <div class="summary-row">
                <span class="label">Livraison</span>
                <span class="value" id="shipping">$9.99</span>
            </div>
            <hr class="summary-divider">
            <div class="summary-total">
                <span class="label">Total</span>
                <span class="value" id="totalPrice">$0</span>
            </div>
            <a class="checkout-btn" href="{{ route('checkout.create') }}" id="checkoutBtn">
                Passer la Commande
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
            </a>
            <div class="promo-wrap">
                <input type="text" placeholder="Code promo" id="promoInput">
                <button class="promo-btn" onclick="alert('Code promo invalide')">Appliquer</button>
            </div>
            <div class="trust-badges">
                <div class="trust-badge">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 2 4 6v6c0 5 3.5 9 8 10 4.5-1 8-5 8-10V6l-8-4Z"/><path d="m9 12 2 2 4-4"/></svg>
                    <span>Paiement sécurisé</span>
                </div>
                <div class="trust-badge">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a4 4 0 0 0-8 0v2"/><path d="M2 14h20"/></svg>
                    <span>Livraison gratuite</span>
                </div>
                <div class="trust-badge">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="9"/><path d="M12 8v4l3 2"/></svg>
                    <span>Garantie 12 mois</span>
                </div>
            </div>
            <div class="trust-text">Paiement sécurisé · Livraison gratuite dès 75$ · Garantie 12 mois</div>
        </div>
    </div>
</section>

{{-- ============ RECOMMENDED ============ --}}
<section class="recommended" id="recommended">
    <div class="section-head-block">
        <span class="section-eyebrow-text">RECOMMANDATIONS</span>
        <h2 class="section-title-text">Vous aimerez <span class="y">aussi</span></h2>
    </div>
    <div class="rec-grid" id="recGrid">
        @foreach($recommendedProducts ?? [] as $product)
            @include('storefront.partials.product-card', ['product' => $product])
        @endforeach
    </div>
</section>

@push('scripts')
<script>
const FREE_SHIPPING_THRESHOLD = 75;

function renderCartPage() {
    const container = document.getElementById('cartContainer');
    const cart = getCart();
    updateCartCount();

    // Update page count
    const total = cart.reduce((s, i) => s + Number(i.qty || 0), 0);
    const pageCount = document.getElementById('pageCount');
    if(pageCount) pageCount.textContent = `(${total} article${total !== 1 ? 's' : ''})`;

    if(cart.length === 0) {
        container.innerHTML = `
            <div class="cart-empty">
                <svg width="80" height="80" viewBox="0 0 80 80" fill="none">
                    <circle cx="40" cy="40" r="38" stroke="currentColor" stroke-width="1.5" stroke-dasharray="4 4" opacity=".3"/>
                    <path d="M24 22h4l4 22h20l4-16H32" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" opacity=".5"/>
                    <circle cx="34" cy="52" r="3" stroke="currentColor" stroke-width="2" opacity=".5"/>
                    <circle cx="50" cy="52" r="3" stroke="currentColor" stroke-width="2" opacity=".5"/>
                    <path d="M36 34h8M40 30v8" stroke="var(--yellow)" stroke-width="1.5" stroke-linecap="round" opacity=".6"/>
                </svg>
                <div class="cart-empty-title">Votre panier est vide</div>
                <div class="cart-empty-sub">Découvrez nos produits et trouvez l'huile parfaite pour votre véhicule.</div>
                <a href="{{ route('products.index') }}" class="btn-y">Voir les Produits <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
            </div>`;
        updateCartSummary();
        return;
    }

    let html = '<div class="cart-items">';
    cart.forEach((item) => {
        const linePrice = Number(item.price) * Number(item.qty);
        html += `
            <div class="cart-item" data-id="${item.id}">
                <div class="cart-item-img">
                    <img src="${item.image}" alt="${item.name}">
                </div>
                <div class="cart-item-info">
                    <div class="cart-item-name">${item.name}</div>
                    <div class="cart-item-sku">${item.sku}</div>
                    <div class="cart-item-spec">${item.spec || ''}</div>
                </div>
                <div class="cart-item-actions">
                    <div class="qty-selector">
                        <button class="qty-btn" onclick="changeCartQty(${item.id}, -1)" aria-label="Diminuer">&minus;</button>
                        <input class="cart-qty-val" type="text" value="${item.qty}" readonly>
                        <button class="qty-btn" onclick="changeCartQty(${item.id}, 1)" aria-label="Augmenter">+</button>
                    </div>
                    <div class="cart-item-price" id="price-${item.id}">$${linePrice}</div>
                    <button class="remove-btn" onclick="removeCartItem(${item.id})" aria-label="Supprimer">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6 6 18M6 6l12 12"/></svg>
                    </button>
                </div>
            </div>`;
    });
    html += '</div>';
    container.innerHTML = html;
    updateCartSummary();

    gsap.fromTo('.cart-item',
        { opacity:0, x:-30 },
        { opacity:1, x:0, duration:.5, stagger:.08, ease:'power2.out' }
    );
}

function updateCartSummary() {
    const cart = getCart();
    const subtotal = cart.reduce((s, item) => s + Number(item.price) * Number(item.qty), 0);
    const isFreeShipping = subtotal >= FREE_SHIPPING_THRESHOLD;
    const shipping = isFreeShipping ? 0 : 9.99;
    const total = subtotal + shipping;

    document.getElementById('subtotal').textContent = '$' + subtotal.toFixed(2);
    const shippingEl = document.getElementById('shipping');
    if(isFreeShipping) {
        shippingEl.textContent = 'Gratuite';
        shippingEl.classList.add('free');
    } else {
        shippingEl.textContent = '$9.99';
        shippingEl.classList.remove('free');
    }
    document.getElementById('totalPrice').textContent = '$' + total.toFixed(2);
}

function changeCartQty(id, delta) {
    const cart = getCart();
    const item = cart.find(i => Number(i.id) === Number(id));
    if(!item) return;
    item.qty = Math.max(1, Number(item.qty) + delta);
    saveCart(cart);
    updateCartCount();

    const row = document.querySelector(`.cart-item[data-id="${id}"]`);
    if(row) {
        row.querySelector('.cart-qty-val').value = item.qty;
        const priceEl = row.querySelector('.cart-item-price');
        priceEl.textContent = '$' + (Number(item.price) * item.qty);
        priceEl.classList.remove('pulse');
        void priceEl.offsetWidth;
        priceEl.classList.add('pulse');
    }
    updateCartSummary();

    const total = cart.reduce((s, i) => s + Number(i.qty || 0), 0);
    const pageCount = document.getElementById('pageCount');
    if(pageCount) pageCount.textContent = `(${total} article${total !== 1 ? 's' : ''})`;
}

function removeCartItem(id) {
    const row = document.querySelector(`.cart-item[data-id="${id}"]`);
    if(row) {
        row.classList.add('removing');
        setTimeout(() => {
            saveCart(getCart().filter(i => Number(i.id) !== Number(id)));
            renderCartPage();
        }, 450);
    }
}

// Init
renderCartPage();

// Card reveal for recommended products
const recObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if(entry.isIntersecting) {
            const card = entry.target;
            const idx = parseInt(card.style.getPropertyValue('--i')) || 0;
            setTimeout(() => card.classList.add('in-view'), idx * 100);
            recObserver.unobserve(card);
        }
    });
}, { threshold: 0.12 });
document.querySelectorAll('.rec-grid .card').forEach((c, i) => {
    c.style.setProperty('--i', i);
    recObserver.observe(c);
});
</script>
@endpush
@endsection
