<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin') - City Auto Tech</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Archivo+Black&family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="admin-shell">
    <aside class="admin-sidebar">
        <a href="{{ route('admin.dashboard') }}" class="brand"><span class="brand-mark">C</span> CITY<span>.</span>AUTOTECH</a>
        <nav>
            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
            <a href="{{ route('admin.products.index') }}">Products</a>
            <a href="{{ route('admin.categories.index') }}">Categories</a>
            <a href="{{ route('admin.orders.index') }}">Commands</a>
            <a href="{{ route('admin.settings.edit') }}">Settings</a>
            <a href="{{ route('home') }}">Storefront</a>
        </nav>
        <form method="post" action="{{ route('logout') }}">
            @csrf
            <button class="btn ghost full" type="submit">Logout</button>
        </form>
    </aside>
    <main class="admin-main">
        <header class="admin-topbar">
            <div>
                <span class="eyebrow">Admin</span>
                <h1>@yield('heading', 'Dashboard')</h1>
            </div>
            <span class="admin-user">{{ auth()->user()->email }}</span>
        </header>
        @if(session('status'))
            <div class="flash">{{ session('status') }}</div>
        @endif
        @yield('content')
    </main>
</body>
</html>
