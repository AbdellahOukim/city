<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'City Auto Tech')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Archivo+Black&family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="storefront is-loading">

{{-- Preloader --}}
<div class="site-preloader" id="sitePreloader" role="status" aria-live="polite" aria-label="Chargement du site">
    <div class="preloader-panel">
        <div class="preloader-mark">C</div>
        <div class="preloader-copy">
            <div class="preloader-brand">CITY<span>.</span>AUTOTECH</div>
            <div class="preloader-label">Preparation atelier</div>
        </div>
        <div class="preloader-bar" aria-hidden="true"><span></span></div>
    </div>
</div>

{{-- Custom scrollbar --}}
<div class="scrollbar-track" id="scrollbarTrack" aria-hidden="true">
    <div class="scrollbar-thumb" id="scrollbarThumb"></div>
</div>
<div class="scrollbar-label" id="scrollbarLabel" aria-hidden="true"></div>

{{-- Toast notification --}}
<div class="toast" id="toast">
    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M20 6 9 17l-5-5"/></svg>
    <span id="toastMsg">Produit ajouté au panier !</span>
</div>

{{-- ============ NAV ============ --}}
<nav class="nav @yield('navClass')" id="nav">
    <a href="{{ route('home') }}" class="logo">
        <div class="logo-mark">C</div>
        <span>CITY<span style="color:var(--yellow)">.</span>AUTOTECH</span>
    </a>
    <div class="nav-links">
        <a href="{{ route('home') }}" @if(request()->routeIs('home')) class="active" @endif>Accueil</a>
        <a href="{{ route('products.index') }}" @if(request()->routeIs('products.*')) class="active" @endif>Produits</a>
        <a href="{{ route('home') }}#services">Services</a>
        <a href="{{ route('home') }}#about">À propos</a>
        <a href="{{ route('home') }}#contact">Contact</a>
    </div>
    <div class="nav-cta">
        <a class="icon-btn @yield('cartActiveClass')" href="{{ route('cart') }}" aria-label="Panier" style="position:relative">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 3h2l2.4 12.5a2 2 0 0 0 2 1.5h9.7a2 2 0 0 0 2-1.6L23 6H6"/><circle cx="9" cy="20" r="1.5"/><circle cx="18" cy="20" r="1.5"/></svg>
            <span class="cart-count" data-cart-count style="display:none">0</span>
        </a>
        <a class="btn-y nav-reserve" href="{{ route('home') }}#contact">Réserver <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
        <button class="icon-btn mobile-menu" aria-label="Menu">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
        </button>
    </div>
</nav>

@if(session('status'))
    <div class="flash">{{ session('status') }}</div>
@endif

<main>
    @yield('content')
</main>

{{-- ============ FOOTER ============ --}}
<footer>
    <div class="foot-grid">
        <div class="foot-col foot-brand">
            <a href="{{ route('home') }}" class="logo"><div class="logo-mark">C</div><span>CITY<span style="color:var(--yellow)">.</span>AUTOTECH</span></a>
            <p>Produits d'entretien automobile premium et maintenance certifiée pour les conducteurs exigeants.</p>
            <div class="social">
                <a href="#" aria-label="Instagram"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor"/></svg></a>
                <a href="#" aria-label="Facebook"><svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M13 22v-8h3l1-4h-4V7c0-1.1.5-2 2-2h2V1.2C16.6 1.1 15.4 1 14.2 1 11.5 1 10 2.5 10 5.6V10H7v4h3v8h3Z"/></svg></a>
                <a href="#" aria-label="YouTube"><svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M23 7s-.2-1.5-.9-2.2c-.8-.9-1.7-.9-2.1-.9C16.9 3.6 12 3.6 12 3.6s-4.9 0-8 .3c-.4 0-1.3 0-2.1.9C1.2 5.5 1 7 1 7S.8 8.8.8 10.6v1.7c0 1.8.2 3.6.2 3.6s.2 1.5.9 2.2c.8.9 1.9.8 2.4.9 1.7.2 7.7.2 7.7.2s4.9 0 8-.3c.4 0 1.3 0 2.1-.9.7-.7.9-2.2.9-2.2s.2-1.8.2-3.6v-1.7C23.2 8.8 23 7 23 7ZM10 14.5V8l5 3.2-5 3.3Z"/></svg></a>
                <a href="#" aria-label="LinkedIn"><svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M20.4 3H3.6C3.3 3 3 3.3 3 3.6v16.8c0 .3.3.6.6.6h16.8c.3 0 .6-.3.6-.6V3.6c0-.3-.3-.6-.6-.6ZM8.3 18.3H5.6V9.7h2.7v8.6Zm-1.4-9.8a1.6 1.6 0 1 1 0-3.1 1.6 1.6 0 0 1 0 3.1Zm11.5 9.8h-2.7V14c0-1.1-.4-1.8-1.4-1.8-.7 0-1.2.5-1.4 1-.1.2-.1.4-.1.7v4.5h-2.7V9.7h2.7v1.2c.4-.6 1-1.4 2.5-1.4 1.8 0 3.1 1.2 3.1 3.7v5.1Z"/></svg></a>
            </div>
        </div>
        <div class="foot-col">
            <h4>Boutique</h4>
            <a href="{{ route('products.index') }}">Huiles Moteur</a>
            <a href="{{ route('products.index') }}">Filtres à Huile</a>
            <a href="{{ route('products.index') }}">Filtres Air & Carburant</a>
            <a href="{{ route('products.index') }}">Liquide Refroidissement</a>
            <a href="{{ route('products.index') }}">Liquide de Frein</a>
            <a href="{{ route('products.index') }}">Additifs</a>
        </div>
        <div class="foot-col">
            <h4>Services</h4>
            <a href="{{ route('home') }}#services">Vidange Express</a>
            <a href="{{ route('home') }}#services">Remplacement Filtres</a>
            <a href="{{ route('home') }}#services">Service Freins</a>
            <a href="{{ route('home') }}#services">Inspection Complète</a>
            <a href="{{ route('home') }}#services">Commandes en Gros</a>
        </div>
        <div class="foot-col">
            <h4>Entreprise</h4>
            <a href="{{ route('home') }}#about">Notre Histoire</a>
            <a href="{{ route('home') }}#about">Atelier</a>
            <a href="{{ route('home') }}#contact">Carrières</a>
            <a href="{{ route('home') }}#contact">Presse</a>
            <a href="{{ route('home') }}#contact">Devenir Partenaire</a>
        </div>
        <div class="foot-col">
            <h4>Restez informé</h4>
            <p style="color:var(--mute-2);font-size:13px;line-height:1.5;margin:0 0 10px">Inscrivez-vous pour recevoir nos rappels d'entretien et offres exclusives.</p>
            <form class="newsletter" onsubmit="event.preventDefault();this.querySelector('button').textContent='✓';">
                <input type="email" placeholder="vous@email.com" required>
                <button type="submit">OK</button>
            </form>
        </div>
    </div>
    <div class="foot-bottom">
        <div>&copy; {{ date('Y') }} City Auto Tech · Tous droits réservés.</div>
        <div class="legal">
            <a href="#">Confidentialité</a>
            <a href="#">Conditions</a>
            <a href="#">Plan du site</a>
            <a href="#">Politique de remboursement</a>
        </div>
    </div>
</footer>

@stack('scripts')
</body>
</html>
