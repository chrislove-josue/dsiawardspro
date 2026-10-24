<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="google" content="notranslate">
    <title>@yield('title', 'DSI Awards 2026')</title>
    <meta name="theme-color" content="#07534f">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <header class="site-header" data-site-header>
        <div class="header-inner">
            <a class="brand" href="{{ route('home') }}" aria-label="DSI Awards Bénin, accueil">
                <img src="{{ asset('dsi-awards-logo3.PNG') }}" alt="DSI Awards Bénin">
            </a>

            <div class="mobile-navigation">
                <input class="nav-toggle" type="checkbox" id="nav-toggle" aria-label="Ouvrir le menu de navigation">
                <label class="nav-toggle-label" for="nav-toggle" aria-hidden="true"><span></span><span></span><span></span></label>
                <nav class="site-nav" aria-label="Navigation principale">
                    <a href="{{ route('home') }}">Accueil</a>
                    <a href="{{ route('public.categories') }}">Catégories</a>
                    <a href="{{ route('public.edition') }}">Édition</a>
                    <a href="{{ route('public.programme') }}">Programme</a>
                    <a href="{{ route('public.partenaire') }}">Partenaire</a>
                    <a href="{{ route('public.contact') }}">Contact</a>
                    <a class="mobile-public-link" href="{{ route('public.candidature') }}">Candidature</a>

                    <div class="nav-actions">
                        <a class="nav-expert" href="{{ route('public.appel.experts') }}">Appel à experts</a>
                        @auth
                            @if ((string) auth()->user()->role_id === '1')
                                <a class="nav-account" href="{{ route('admin.dashboard') }}">Administration</a>
                            @elseif ((string) auth()->user()->role_id === '3')
                                <a class="nav-account" href="{{ route('jury.dashboard') }}">Espace jury</a>
                            @else
                                <a class="nav-account" href="{{ route('participant.dashboard') }}">Mon espace</a>
                            @endif
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button class="nav-logout" type="submit">Déconnexion</button>
                            </form>
                        @else
                            <a class="nav-account" href="{{ route('login') }}">Se connecter</a>
                        @endauth
                    </div>
                </nav>
            </div>
        </div>
    </header>

    @if (session('status'))
        <div class="flash flash-success" role="status">{{ session('status') }}</div>
    @endif

    <main>
        @yield('content')
    </main>

    <section class="footer-highlight" aria-label="À propos des DSI Awards" data-footer-highlight>
        <div class="footer-highlight-inner">
            <div class="footer-featured-edition">
                <span class="footer-kicker">La sixième édition</span>
                <h2>DSI AWARDS <span>2026</span></h2>
            </div>
            <div class="footer-highlight-stats" aria-label="Chiffres de l’événement" aria-hidden="true">
                <div><strong><span aria-hidden="true">+</span><span data-count-up="500">0</span></strong><span>Participants</span></div>
                <div><strong><span aria-hidden="true">+</span><span data-count-up="25">0</span></strong><span>Partenaires</span></div>
                <div><strong><span aria-hidden="true">+</span><span data-count-up="300">0</span></strong><span>Invités</span></div>
            </div>
            <div class="footer-categories">
                <span>DSI Innovant</span>
                <span>e-Santé</span>
                <span>e-Éducation</span>
                <span>Smart Cities</span>
                <span>Data &amp; IA</span>
            </div>
            <p class="footer-date">30 juillet 2026 <span>·</span> Cotonou</p>
        </div>
        <nav class="footer-highlight-controls" aria-label="Informations des DSI Awards">
            <button type="button" data-footer-slide-to="edition" aria-pressed="true">Édition</button>
            <button type="button" data-footer-slide-to="stats" aria-pressed="false">Chiffres clés</button>
        </nav>
    </section>

    <footer class="site-footer">
        <div class="footer-inner">
            <div class="footer-about">
                <a class="footer-brand" href="{{ route('home') }}">
                    <img src="{{ asset('dsi-awards-logo2.PNG') }}" alt="DSI Awards Bénin">
                </a>
                <p>DSI Awards, événement organisé par le Club des DSI Bénin, le Club des Décideurs des Systèmes d’Information du Bénin.</p>
            </div>

            <div class="footer-links">
                <h2>Liens</h2>
                <a href="{{ route('home') }}">À propos des Awards</a>
                <a href="{{ route('public.edition') }}">Éditions</a>
                <a href="{{ route('public.programme') }}">Programme</a>
                <a href="{{ route('public.parrainage') }}">Parrainer</a>
            </div>

            <div class="footer-links">
                <h2>Liens utiles</h2>
                <a href="{{ route('public.participer') }}">Participer</a>
                <a href="{{ route('participant.submission.create') }}">Soumissionner</a>
                <a href="{{ route('public.partenaire') }}">Partenaires</a>
                <a href="{{ route('public.appel.experts') }}">Appel à experts</a>
                <a href="{{ route('public.contact') }}">Contact</a>
            </div>

            <div class="footer-contact">
                <h2>Contactez-nous</h2>
                <a href="tel:+2290191475555"><span aria-hidden="true">☎</span> +229 01 91 47 55 55</a>
                <a href="tel:+2290199200404"><span aria-hidden="true">☎</span> +229 01 99 20 04 04</a>
                <a href="https://maps.google.com/?q=Cotonou%2C+B%C3%A9nin" target="_blank" rel="noopener">
                    <span aria-hidden="true">⌖</span> Cotonou, Bénin
                </a>
                <a href="mailto:dsiawards@dsiawards.bj"><span aria-hidden="true">✉</span> dsiawards@dsiawards.bj</a>
            </div>
        </div>

        <div class="footer-bottom">
            <p>&copy; {{ now()->year }} DSI Awards. Tous droits réservés.</p>
            <p>Organisé par le Club des DSI du Bénin</p>
        </div>
    </footer>
</body>
</html>
