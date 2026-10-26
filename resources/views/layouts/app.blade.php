<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="google" content="notranslate">
    <title>@yield('title', 'DSI Awards 2026')</title>
    <meta name="theme-color" content="#07534f">
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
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

    <section class="footer-highlight show-stats" aria-label="Chiffres clés des DSI Awards" data-footer-highlight>
        <div class="footer-highlight-slide footer-highlight-stats" aria-label="Chiffres clés" data-footer-slide="stats" aria-hidden="false">
            <div>
                <svg viewBox="0 0 40 40" aria-hidden="true"><path d="M15 18a6 6 0 1 0 0-12 6 6 0 0 0 0 12Zm10.5 0a5 5 0 1 0 0-10 5 5 0 0 0 0 10ZM15 21c-5.1 0-11 2.6-11 6v5h22v-5c0-3.4-5.9-6-11-6Zm10.5.2c-.8 0-1.7.1-2.5.3 2.5 1.4 4 3.2 4 5.5v5h9v-4.5c0-3.6-5.6-6.3-10.5-6.3ZM29 18a4 4 0 1 0 0-8 4 4 0 0 0 0 8Z"/></svg>
                <strong><span aria-hidden="true">+</span><span data-count-up="500">500</span></strong>
                <span>Participants</span>
            </div>
            <div>
                <svg viewBox="0 0 40 40" aria-hidden="true"><path d="m14.2 11.7 4.1-3.2a3 3 0 0 1 3.7.1l3.1 2.5 2.3-1.7a3 3 0 0 1 3.8.2l5 4.4a3 3 0 0 1-.1 4.6l-9.3 7.1a4 4 0 0 1-4.8-.1L18 23.3a3 3 0 0 1 3.7-4.7l2.5 1.9 3.1-2.4-7.2-5.7-3.4 2.7a4 4 0 0 1-5.6-.7 3.4 3.4 0 0 1 .7-2.7ZM3.1 15.3l5-4.5a3 3 0 0 1 3.8-.1l3 2.4 3.2-2.5a3 3 0 0 1 3.7-.1l4.1 3.2a3.4 3.4 0 0 1 .7 2.7 4 4 0 0 1-5.6.7l-3.4-2.7-7.2 5.7 3.1 2.4 2.5-1.9a3 3 0 0 1 3.7 4.7l-4 3.3a4 4 0 0 1-4.8.1L2.6 19.9a3 3 0 0 1 .5-4.6Z"/></svg>
                <strong><span aria-hidden="true">+</span><span data-count-up="25">25</span></strong>
                <span>Partenaires</span>
            </div>
            <div>
                <svg viewBox="0 0 40 40" aria-hidden="true"><path d="M5 5h30a3 3 0 0 1 3 3v24a3 3 0 0 1-3 3H5a3 3 0 0 1-3-3V8a3 3 0 0 1 3-3Zm8 5a5 5 0 1 0 0 10 5 5 0 0 0 0-10Zm0 12c-4.2 0-7 2.1-7 4.2V29h14v-2.8c0-2.1-2.8-4.2-7-4.2Zm10-10h11v2H23v-2Zm0 6h11v2H23v-2Zm0 6h11v2H23v-2Z"/></svg>
                <strong><span aria-hidden="true">+</span><span data-count-up="300">300</span></strong>
                <span>Invités</span>
            </div>
        </div>
        <div class="footer-highlight-slide footer-highlight-inner" data-footer-slide="edition" aria-hidden="true">
            <div class="footer-featured-edition">
                <h2>DSI AWARDS</h2>
                <p>6ème Édition · 2026</p>
            </div>
            <div class="footer-categories">
                <span><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2 15 4l4-.2.8 3.8L22 11l-2.2 3.4-.8 3.8-4-.2L12 20l-3-2-4 .2-.8-3.8L2 11l2.2-3.4L5 3.8 9 4l3-2Zm-1.2 12.8 6-6-1.4-1.4-4.6 4.6-2.2-2.2-1.4 1.4 3.6 3.6Z"/></svg>DSI Innovant</span>
                <span><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2 15 4l4-.2.8 3.8L22 11l-2.2 3.4-.8 3.8-4-.2L12 20l-3-2-4 .2-.8-3.8L2 11l2.2-3.4L5 3.8 9 4l3-2Zm-1.2 12.8 6-6-1.4-1.4-4.6 4.6-2.2-2.2-1.4 1.4 3.6 3.6Z"/></svg>e-Santé</span>
                <span><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2 15 4l4-.2.8 3.8L22 11l-2.2 3.4-.8 3.8-4-.2L12 20l-3-2-4 .2-.8-3.8L2 11l2.2-3.4L5 3.8 9 4l3-2Zm-1.2 12.8 6-6-1.4-1.4-4.6 4.6-2.2-2.2-1.4 1.4 3.6 3.6Z"/></svg>e-Éducation</span>
                <span><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2 15 4l4-.2.8 3.8L22 11l-2.2 3.4-.8 3.8-4-.2L12 20l-3-2-4 .2-.8-3.8L2 11l2.2-3.4L5 3.8 9 4l3-2Zm-1.2 12.8 6-6-1.4-1.4-4.6 4.6-2.2-2.2-1.4 1.4 3.6 3.6Z"/></svg>Smart Cities</span>
                <span><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2 15 4l4-.2.8 3.8L22 11l-2.2 3.4-.8 3.8-4-.2L12 20l-3-2-4 .2-.8-3.8L2 11l2.2-3.4L5 3.8 9 4l3-2Zm-1.2 12.8 6-6-1.4-1.4-4.6 4.6-2.2-2.2-1.4 1.4 3.6 3.6Z"/></svg>Data &amp; IA</span>
                <span><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2 15 4l4-.2.8 3.8L22 11l-2.2 3.4-.8 3.8-4-.2L12 20l-3-2-4 .2-.8-3.8L2 11l2.2-3.4L5 3.8 9 4l3-2Zm-1.2 12.8 6-6-1.4-1.4-4.6 4.6-2.2-2.2-1.4 1.4 3.6 3.6Z"/></svg>+ 6 catégories</span>
            </div>
            <div>
            <p class="footer-date">30 juillet 2026 ·<br>Cotonou</p>
            </div>
        </div>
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
