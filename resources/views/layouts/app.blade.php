<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="google" content="notranslate">
    <title>@yield('title', 'DSI Awards 2026')</title>
    @vite(['resources/css/app.css'])
</head>
<body>
    <header class="site-header">
        <a class="brand" href="{{ route('home') }}">
            <img src="{{ asset('DSI_awardLogo.png') }}" alt="DSI Awards">
            <span>DSI <strong>AWARDS</strong></span>
        </a>
        <nav class="site-nav" aria-label="Navigation principale">
            <a href="{{ route('home') }}">Accueil</a>
            @auth
                <a href="{{ route('admin.categories.index') }}">Administration</a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="nav-button" type="submit">Déconnexion</button>
                </form>
            @else
                <a href="{{ route('login') }}">Connexion</a>
                <a class="nav-cta" href="{{ route('register') }}">S’inscrire</a>
            @endauth
        </nav>
    </header>

    @if (session('status'))
        <div class="flash flash-success" role="status">{{ session('status') }}</div>
    @endif

    <main>
        @yield('content')
    </main>

    <footer class="site-footer">DSI Awards · Club des DSI du Bénin · 2026</footer>
</body>
</html>
