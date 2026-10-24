<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="google" content="notranslate">
    <title>@yield('title', 'Administration · DSI Awards')</title>
    <meta name="theme-color" content="#087c73">
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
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
            ['Tableau de bord', route('admin.dashboard'), request()->routeIs('admin.dashboard'), 'dashboard'],
            ['Parrainages', route('admin.page', 'parrainage'), request()->is('admin/parrainage'), 'sponsorship'],
            ['Participants', route('admin.page', 'participants'), request()->is('admin/participants'), 'participants'],
            ['Nominers', route('admin.page', 'nominer'), request()->is('admin/nominer'), 'nominations'],
            ['Programme', route('admin.page', 'programme'), request()->is('admin/programme'), 'programme'],
            ['Catégories', route('admin.categories.index'), request()->is('admin/categories*'), 'categories'],
            ['Membres', route('admin.page', 'membres'), request()->is('admin/membres'), 'members'],
            ['Parametre', route('admin.page', 'parametre'), request()->is('admin/parametre'), 'settings'],
            ['Soumissions incomplètes', route('admin.page', 'candidatures-incompletes'), request()->is('admin/candidatures-incompletes'), 'incomplete'],
            ['Soumissions complètes', route('admin.page', 'soumissions-completes'), request()->is('admin/soumissions-completes') || request()->is('admin/soumission/*'), 'complete'],
            ['Inventaires', route('admin.page', 'inventaires'), request()->is('admin/inventaires'), 'inventory'],
            ['Récupération de fichiers', route('admin.page', 'recuperation-fichiers'), request()->is('admin/recuperation-fichiers'), 'recovery'],
            ['Évaluation', route('admin.page', 'soumissions-preselectionnees'), request()->is('admin/soumissions-preselectionnees'), 'evaluation'],
        ];
    @endphp

    <div class="admin-layout">
        <div class="admin-sidebar-backdrop" data-admin-sidebar-backdrop></div>
        <aside class="admin-sidebar" id="admin-sidebar" aria-label="Navigation administration">
            <div class="admin-sidebar-title">Espace Admin DSI Awards</div>
            <nav>
                @foreach ($adminNavigation as [$label, $url, $active, $icon])
                    <a href="{{ $url }}" @if ($active) aria-current="page" @endif>
                        <svg class="admin-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                            @switch($icon)
                                @case('dashboard')
                                    <rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/>
                                    @break
                                @case('sponsorship')
                                    <path d="m8 12 2.2 2.2a2 2 0 0 0 2.8 0l4-4"/><path d="m3 9 4-4 4 3-5 6-3-2zM21 9l-4-4-4 3 5 6 3-2z"/><path d="m8 17 2 2m1-4 3 3m0-5 3 3"/>
                                    @break
                                @case('participants')
                                @case('members')
                                    <path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="10" cy="7" r="4"/><path d="M20 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>
                                    @break
                                @case('nominations')
                                    <path d="m12 3 2.7 5.47 6.03.88-4.36 4.25 1.03 6.01L12 16.77l-5.4 2.84 1.03-6.01-4.36-4.25 6.03-.88L12 3Z"/>
                                    @break
                                @case('programme')
                                    <rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18M8 14h3m-3 3h7"/>
                                    @break
                                @case('categories')
                                    <path d="M20.6 13.4 11 3.8H4v7l9.6 9.6a2 2 0 0 0 2.8 0l4.2-4.2a2 2 0 0 0 0-2.8Z"/><circle cx="7.5" cy="7.5" r="1"/>
                                    @break
                                @case('settings')
                                    <path d="M4 21v-7m0-4V3m8 18v-9m0-4V3m8 18v-5m0-4V3"/><path d="M2 14h4m4-6h4m4 8h4"/>
                                    @break
                                @case('incomplete')
                                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6m-8 4v4m0 3h.01"/>
                                    @break
                                @case('complete')
                                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6m-11 5 2 2 4-4"/>
                                    @break
                                @case('inventory')
                                    <path d="M4 4h16v4H4zM5 8v12h14V8m-9 4h4"/>
                                    @break
                                @case('recovery')
                                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><path d="m7 10 5-5 5 5m-5-5v12"/>
                                    @break
                                @case('evaluation')
                                    <path d="M9 5H5a2 2 0 0 0-2 2v13a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-4"/><rect x="9" y="3" width="6" height="4" rx="1"/><path d="m8 14 2.5 2.5L16 11"/>
                                    @break
                            @endswitch
                        </svg>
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
