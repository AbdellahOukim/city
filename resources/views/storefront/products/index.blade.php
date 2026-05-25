@extends('layouts.storefront')

@section('title', 'City Auto Tech — Tous nos Produits')

@section('content')
{{-- ============ PAGE HERO ============ --}}
<section class="page-hero">
    <div class="page-hero-inner">
        <div class="page-hero-eyebrow"><span class="pulse"></span>NOTRE CATALOGUE</div>
        <h1 class="page-hero-title">Tous nos <span class="y">Produits</span></h1>
        <div class="breadcrumb">
            <a href="{{ route('home') }}">Accueil</a>
            <span class="sep">›</span>
            <span>Produits</span>
        </div>
    </div>
</section>

{{-- ============ PRODUCTS ============ --}}
<section class="products" id="products">
    <div class="toolbar">
        <div class="toolbar-left">
            <div class="chips">
                <a href="{{ route('products.index') }}" class="chip @if(!request('category')) active @endif">Tous <span class="mono" style="opacity:.6">({{ $products->total() }})</span></a>
                @foreach($categories as $category)
                    <a href="{{ route('products.index', ['category' => $category->slug]) }}" class="chip @if(request('category') === $category->slug) active @endif">{{ $category->name }}</a>
                @endforeach
            </div>
            <form class="search-box" action="{{ route('products.index') }}" method="get">
                @if(request('category'))<input type="hidden" name="category" value="{{ request('category') }}">@endif
                @if(request('sort'))<input type="hidden" name="sort" value="{{ request('sort') }}">@endif
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#666" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Rechercher produits, viscosité, marque...">
            </form>
        </div>
        <div class="toolbar-right">
            <form id="sortForm" action="{{ route('products.index') }}" method="get" style="display:contents">
                @if(request('category'))<input type="hidden" name="category" value="{{ request('category') }}">@endif
                @if(request('q'))<input type="hidden" name="q" value="{{ request('q') }}">@endif
                <select class="sort-select" name="sort" onchange="document.getElementById('sortForm').submit()">
                    <option value="" disabled @if(!request('sort')) selected @endif>Trier par</option>
                    <option value="popular" @selected(request('sort') === 'popular')>Populaire</option>
                    <option value="price-asc" @selected(request('sort') === 'price-asc')>Prix croissant</option>
                    <option value="price-desc" @selected(request('sort') === 'price-desc')>Prix décroissant</option>
                    <option value="new" @selected(request('sort') === 'new')>Nouveau</option>
                </select>
            </form>
            <div class="view-toggle">
                <button class="view-btn active" data-view="grid" aria-label="Vue grille">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/></svg>
                </button>
                <button class="view-btn" data-view="list" aria-label="Vue liste">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
            </div>
        </div>
    </div>

    <div class="grid" id="grid">
        @forelse($products as $product)
            @include('storefront.partials.product-card', ['product' => $product])
        @empty
            <div class="no-results">Aucun produit trouvé.</div>
        @endforelse
    </div>

    <div style="max-width:1480px;margin:40px auto 0;display:flex;justify-content:center">
        {{ $products->withQueryString()->links() }}
    </div>
</section>

{{-- ============ FEATURES BANNER ============ --}}
<section class="features-banner">
    <div class="features-grid">
        <div class="feature-item">
            <div class="feature-icon">
                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><rect x="1" y="6" width="22" height="15" rx="2"/><path d="M1 10h22"/><path d="M7 15h4"/></svg>
            </div>
            <div class="feature-title">Livraison Gratuite</div>
            <div class="feature-desc">Livraison offerte pour toute commande supérieure à $75.</div>
        </div>
        <div class="feature-item">
            <div class="feature-icon">
                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M12 2 4 6v6c0 5 3.5 9 8 10 4.5-1 8-5 8-10V6l-8-4Z"/><path d="m9 12 2 2 4-4"/></svg>
            </div>
            <div class="feature-title">Garantie 12 Mois</div>
            <div class="feature-desc">Tous nos produits sont couverts par une garantie complète de 12 mois.</div>
        </div>
        <div class="feature-item">
            <div class="feature-icon">
                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3 19.5 19.5 0 0 1-6-6 19.8 19.8 0 0 1-3-8.7A2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.3 1.7.6 2.5a2 2 0 0 1-.5 2.1L8 9.6a16 16 0 0 0 6 6l1.3-1.2a2 2 0 0 1 2.1-.5c.8.3 1.6.5 2.5.6a2 2 0 0 1 1.7 2Z"/></svg>
            </div>
            <div class="feature-title">Support 24/7</div>
            <div class="feature-desc">Notre équipe est disponible 24h/24 et 7j/7 pour répondre à vos questions.</div>
        </div>
        <div class="feature-item">
            <div class="feature-icon">
                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M9 14l-4 4"/><path d="M4 18h4v-4"/><path d="M15 10l4-4"/><path d="M20 6h-4v4"/><path d="M3 12a9 9 0 0 1 9-9 9 9 0 0 1 9 9 9 9 0 0 1-9 9 9 9 0 0 1-9-9"/></svg>
            </div>
            <div class="feature-title">Retours Faciles</div>
            <div class="feature-desc">Retour gratuit sous 30 jours si le produit ne vous convient pas.</div>
        </div>
    </div>
</section>

@push('scripts')
<script>
    // Card reveal animation
    gsap.registerPlugin(ScrollTrigger);

    gsap.from('.page-hero-eyebrow', {
        y:30, opacity:0, duration:.7, ease:'power3.out',
        scrollTrigger:{ trigger:'.page-hero', start:'top 80%' }
    });
    gsap.from('.page-hero-title', {
        y:40, opacity:0, duration:.8, delay:.1, ease:'power3.out',
        scrollTrigger:{ trigger:'.page-hero', start:'top 80%' }
    });
    gsap.from('.breadcrumb', {
        y:20, opacity:0, duration:.6, delay:.2, ease:'power3.out',
        scrollTrigger:{ trigger:'.page-hero', start:'top 80%' }
    });

    // Observe cards for staggered reveal
    const cardObserver = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if(entry.isIntersecting){
                const card = entry.target;
                const idx = parseInt(card.style.getPropertyValue('--i')) || 0;
                setTimeout(() => card.classList.add('in-view'), idx * 80);
                cardObserver.unobserve(card);
            }
        });
    }, { threshold: 0.12 });
    document.querySelectorAll('.card').forEach((c, i) => {
        c.style.setProperty('--i', i);
        cardObserver.observe(c);
    });

    gsap.utils.toArray('.feature-item').forEach((el, i) => {
        gsap.from(el, {
            y:60, opacity:0, duration:.7, delay:i*0.1, ease:'power3.out',
            scrollTrigger:{ trigger:el, start:'top 90%' }
        });
    });

    // View toggle
    document.querySelectorAll('.view-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('.view-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
        });
    });
</script>
@endpush
@endsection
