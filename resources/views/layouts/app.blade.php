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
            <details class="nav-menu">
                <summary>Explorer</summary>
                <div class="nav-menu-panel">
                    <a href="/appel-experts">Appel à experts</a>
                    <a href="/categories">Catégories</a>
                    <a href="/contact">Contact</a>
                    <a href="/dossier-presse">Dossier de presse</a>
                    <a href="/edition">Édition 2026</a>
                    <a href="/keynotes">Keynotes</a>
                    <a href="/panels">Panels</a>
                    <a href="/parrainage">Parrainage</a>
                    <a href="/partenaire">Partenaires</a>
                    <a href="/participer">Participer</a>
                    <a href="/programme">Programme</a>
                    <a href="/soumissionner">Soumissionner</a>
                    <a href="/vote">Vote</a>
                </div>
            </details>
            @auth
                @if ((string) auth()->user()->role_id === '1')
                    <details class="nav-menu">
                        <summary>Administration</summary>
                        <div class="nav-menu-panel nav-menu-right">
                            <a href="/admin">Administration</a>
                            <a href="/admin1">Administration secondaire</a>
                            <a href="{{ route('admin.categories.index') }}">Catégories</a>
                        </div>
                    </details>
                @elseif ((string) auth()->user()->role_id === '3')
                    <a href="/jury">Espace jury</a>
                @else
                    <a href="/profile">Mon profil</a>
                    <a href="/ma-candidature">Ma candidature</a>
                @endif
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
