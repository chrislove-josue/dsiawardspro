<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="google" content="notranslate">
    <title>@yield('title', 'Administration · DSI Awards')</title>
    <meta name="theme-color" content="#087c73">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="admin-app {{ request()->routeIs('admin.submission.show', 'admin.submission.synthesis') ? 'admin-submission-app' : '' }}">
    <header class="admin-topbar">
        <button class="admin-menu-toggle" type="button" aria-label="Ouvrir le menu d’administration" aria-expanded="false" aria-controls="admin-sidebar" data-admin-menu-toggle>
            <span></span><span></span><span></span>
        </button>
        <a class="admin-topbar-brand" href="{{ route('admin.dashboard') }}" aria-label="Tableau de bord DSI Awards">
            <img src="{{ asset('dsi-awards-logo3.PNG') }}" alt="DSI Awards Bénin">
        </a>
        <div class="admin-topbar-actions">
            <button class="admin-theme-toggle" type="button" aria-label="Changer le thème" data-admin-theme-toggle>
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3v2m0 14v2M3 12h2m14 0h2M5.64 5.64l1.42 1.42m9.88 9.88 1.42 1.42m0-12.72-1.42 1.42m-9.88 9.88-1.42 1.42M16 12a4 4 0 1 1-8 0 4 4 0 0 1 8 0Z"/></svg>
            </button>
            <div class="admin-user-chip">
                <span class="admin-user-avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr(auth()->user()->name ?? 'A', 0, 1)) }}</span>
                <span>{{ auth()->user()->name ?? 'Administration' }}</span>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="admin-logout" type="submit">Déconnexion</button>
            </form>
        </div>
    </header>

    @php
        $adminNavigation = [
            ['Tableau de bord', route('admin.dashboard'), request()->routeIs('admin.dashboard')],
            ['Parrainages', route('admin.page', 'parrainage'), request()->is('admin/parrainage')],
            ['Participants', route('admin.page', 'participants'), request()->is('admin/participants')],
            ['Nominers', route('admin.page', 'nominer'), request()->is('admin/nominer')],
            ['Programme', route('admin.page', 'programme'), request()->is('admin/programme')],
            ['Catégories', route('admin.categories.index'), request()->is('admin/categories*')],
            ['Membres', route('admin.page', 'membres'), request()->is('admin/membres')],
            ['Parametre', route('admin.page', 'parametre'), request()->is('admin/parametre')],
            ['Soumissions incomplètes', route('admin.page', 'candidatures-incompletes'), request()->is('admin/candidatures-incompletes')],
            ['Soumissions complètes', route('admin.page', 'soumissions-completes'), request()->is('admin/soumissions-completes') || request()->is('admin/soumission/*')],
            ['Inventaires', route('admin.page', 'inventaires'), request()->is('admin/inventaires')],
            ['Récupération de fichiers', route('admin.page', 'recuperation-fichiers'), request()->is('admin/recuperation-fichiers')],
            ['Évaluation', route('admin.page', 'soumissions-preselectionnees'), request()->is('admin/soumissions-preselectionnees')],
        ];
    @endphp

    <div class="admin-layout">
        <div class="admin-sidebar-backdrop" data-admin-sidebar-backdrop></div>
        <aside class="admin-sidebar" id="admin-sidebar" aria-label="Navigation administration">
            <div class="admin-sidebar-title">Espace Admin DSI Awards</div>
            <nav>
                @foreach ($adminNavigation as [$label, $url, $active])
                    <a href="{{ $url }}" @if ($active) aria-current="page" @endif>
                        <span class="admin-nav-indicator" aria-hidden="true"></span>
                        <span>{{ $label }}</span>
                    </a>
                @endforeach
            </nav>
            <a class="admin-sidebar-public" href="{{ route('home') }}">Retour au site public</a>
        </aside>

        <div class="admin-main-column">
            @if (session('status'))
                <div class="flash flash-success" role="status">{{ session('status') }}</div>
            @endif
            <main class="admin-main">
                @yield('content')
            </main>
        </div>
    </div>

    <script>
        (() => {
            const body = document.body;
            const menuButton = document.querySelector('[data-admin-menu-toggle]');
            const backdrop = document.querySelector('[data-admin-sidebar-backdrop]');
            const themeButton = document.querySelector('[data-admin-theme-toggle]');
            const closeMenu = () => {
                body.classList.remove('admin-menu-open');
                menuButton?.setAttribute('aria-expanded', 'false');
            };

            menuButton?.addEventListener('click', () => {
                const isOpen = body.classList.toggle('admin-menu-open');
                menuButton.setAttribute('aria-expanded', String(isOpen));
            });
            backdrop?.addEventListener('click', closeMenu);
            document.querySelectorAll('.admin-sidebar nav a').forEach((link) => link.addEventListener('click', closeMenu));

            if (localStorage.getItem('dsi-admin-theme') === 'dark') body.classList.add('admin-theme-dark');
            themeButton?.addEventListener('click', () => {
                const isDark = body.classList.toggle('admin-theme-dark');
                localStorage.setItem('dsi-admin-theme', isDark ? 'dark' : 'light');
            });
        })();
    </script>
</body>
</html>
