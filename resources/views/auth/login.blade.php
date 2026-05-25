<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - City Auto Tech</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="login-page">
    <form class="login-card" method="post" action="{{ route('login.store') }}">
        @csrf
        <a href="{{ route('home') }}" class="brand"><span class="brand-mark">C</span> CITY<span>.</span>AUTOTECH</a>
        <h1>Dashboard Login</h1>
        @if($errors->any())
            <div class="form-error">{{ $errors->first() }}</div>
        @endif
        <label>Email<input name="email" type="email" value="{{ old('email') }}" required autofocus></label>
        <label>Password<input name="password" type="password" required></label>
        <button class="btn full" type="submit">Login</button>
    </form>
</body>
</html>
