@extends('layouts.app')

@section('title', $title . ' · DSI Awards')

@section('content')
    @include('pages.public._hero', ['image' => 'images/dsi1.jpg', 'imageAlt' => 'DSI Awards Categories'])
    <section class="public-content official-page">
        <p class="official-intro">{{ $intro }}</p>
        <p class="official-lead">À travers ces distinctions, le Club DSI souhaite mettre en lumière les projets qui améliorent la gouvernance, renforcent l’inclusion, favorisent l’innovation et contribuent au développement durable des collectivités. Les catégories sont organisées en trois grandes familles.</p>

        @php
            $families = [
                [
                    'label' => 'Famille 1',
                    'title' => 'Catégories réservées aux projets aboutis',
                    'description' => 'Cette première famille de prix distingue les initiatives déjà mises en œuvre et ayant démontré leur efficacité sur le terrain. Elle récompense des projets dont les résultats sont mesurables, les bénéficiaires clairement identifiés et l’impact concret sur les organisations, les collectivités ou les territoires.',
                    'categories' => [
                        ['DSI Innovant', 'dsi_innovant.jpg', 'Le Prix DSI Innovant récompense un Directeur des Systèmes d’Information ou un responsable du numérique ayant conduit une transformation digitale remarquable. Cette distinction met en lumière les initiatives ayant permis de moderniser les systèmes d’information, d’améliorer la performance des organisations et de créer une réelle valeur grâce à l’innovation technologique.'],
                        ['Administration Territoriale Intelligente', 'administration_territoriale_intelligente.jpg', 'Cette catégorie distingue les administrations, collectivités territoriales et communes qui utilisent le numérique pour rapprocher les services publics des citoyens. Elle récompense les projets ayant amélioré l’efficacité administrative, la transparence, la qualité des services et la proximité avec les usagers.'],
                        ['Cybersécurité des Territoires', 'cybersecurite_des_territoires.jpg', 'Le Prix Cybersécurité des Territoires valorise les organisations qui renforcent la protection de leurs infrastructures numériques, de leurs données et des services essentiels. Il récompense les initiatives contribuant à bâtir des territoires plus sûrs, plus résilients et mieux préparés face aux menaces numériques.'],
                        ['Inclusion Numérique et Accès Équitable aux Services', 'inclusion_numerique.jpg', 'Cette distinction récompense les projets qui rendent le numérique accessible à tous. Elle met à l’honneur les initiatives favorisant l’inclusion digitale, la participation citoyenne et l’accès équitable aux services publics numériques, quel que soit le profil ou la localisation des bénéficiaires.'],
                        ['ESN et Innovation Numérique pour les Communes et Collectivités', 'esn_et_innovation_numerique.jpg', 'Cette catégorie célèbre les entreprises de services numériques, startups et éditeurs de solutions qui développent des outils innovants au service des collectivités territoriales. Elle récompense les solutions capables de répondre efficacement aux défis de la gouvernance locale et du développement territorial.'],
                        ['Leadership Féminin et Inclusion Numérique', 'leadership_feminin.jpeg', 'Le Prix Leadership Féminin et Inclusion Numérique met à l’honneur les femmes leaders, les équipes féminines et les initiatives portées par des femmes qui contribuent activement à la transformation numérique. Il valorise les projets favorisant l’égalité des chances, le mentorat, l’innovation et l’autonomisation des femmes dans le secteur du numérique.'],
                        ['Production de Contenu Numérique', 'producteur.jpeg', 'Cette catégorie récompense les créateurs de contenus numériques qui contribuent à informer, éduquer et sensibiliser les citoyens. Elle distingue les productions à forte valeur ajoutée dans les domaines de l’éducation, de la culture, de la citoyenneté, de la science ou de la transformation digitale.'],
                    ],
                ],
                [
                    'label' => 'Famille 2',
                    'title' => 'Catégories ouvertes aux projets prometteurs ou aboutis',
                    'description' => 'Cette deuxième famille de prix est destinée à encourager aussi bien les réalisations déjà déployées que les projets innovants en cours de développement. Elle valorise les initiatives qui présentent un fort potentiel de transformation des territoires grâce au numérique, qu’elles soient à l’étape de prototype, de pilote ou déjà opérationnelles.',
                    'categories' => [
                        ['Territoires Connectés et Villes Intelligentes', 'territoires_connectes.jpeg', 'Le Prix Territoires Connectés et Villes Intelligentes récompense les projets qui utilisent les technologies numériques pour améliorer la gestion des villes, des communes et des territoires. Il met en avant les solutions innovantes en matière de mobilité, d’infrastructures intelligentes, de gestion urbaine et de services connectés, contribuant ainsi à améliorer durablement la qualité de vie des populations.'],
                        ['Gouvernance Locale par la Donnée', 'gouvernance_locale.jpeg', 'Cette distinction valorise les initiatives qui exploitent la donnée, l’intelligence artificielle, la cartographie ou les outils d’aide à la décision pour renforcer la gouvernance territoriale. Elle récompense les projets qui permettent aux décideurs de mieux anticiper, planifier et piloter les politiques publiques grâce à une utilisation stratégique des données.'],
                        ['Transition Écologique et Développement Durable', 'transition_ecologique.jpeg', 'Le Prix Transition Écologique et Développement Durable distingue les solutions numériques qui contribuent à la protection de l’environnement et à la construction de territoires plus durables. Il récompense les projets favorisant une gestion responsable des ressources naturelles, l’efficacité énergétique, la préservation de l’environnement et la résilience face aux défis climatiques.'],
                    ],
                ],
            ];
        @endphp

        @foreach ($families as $family)
            <section class="category-family">
                <div class="section-heading">
                    <span class="eyebrow">{{ $family['label'] }}</span>
                    <h2>{{ $family['title'] }}</h2>
                    <p>{{ $family['description'] }}</p>
                </div>
                <div class="public-grid category-official-grid">
                    @foreach ($family['categories'] as [$name, $image, $description])
                        <article class="public-card official-category-card">
                            <img src="{{ asset('images/categories/' . $image) }}" alt="{{ $name }}" loading="lazy">
                            <h3>{{ $name }}</h3>
                            <p>{{ $description }}</p>
                        </article>
                    @endforeach
                </div>
            </section>
        @endforeach

        <section class="category-family">
            <div class="section-heading">
                <span class="eyebrow">Famille 3</span>
                <h2>Catégorie Transversale</h2>
                <p>Cette catégorie particulière place le public au cœur des DSI Awards. Elle permet aux citoyens, professionnels, partenaires et acteurs de l’écosystème numérique de soutenir leur initiative préférée parmi les projets nominés. Au-delà de la reconnaissance technique, cette distinction récompense les projets qui suscitent le plus d’adhésion, de confiance et d’engagement auprès du public.</p>
            </div>
            <article class="public-card official-category-card category-public-choice">
                <img src="{{ asset('images/categories/prix_coup_de_coeur.jpeg') }}" alt="Prix Coup de Cœur du Public" loading="lazy">
                <div>
                    <h3>Prix Coup de Cœur du Public</h3>
                    <p>Le Prix Coup de Cœur du Public est une distinction attribuée directement par les citoyens à travers un vote. Il récompense l’initiative, le projet ou l’acteur qui a le plus marqué les esprits par son impact, son utilité et sa capacité à répondre aux attentes des populations. Cette récompense constitue une reconnaissance de la confiance et de l’appréciation du public envers les acteurs qui contribuent, par leurs initiatives numériques, au développement des territoires.</p>
                </div>
            </article>
        </section>

        @if ($categories->isNotEmpty())
            <section class="category-family database-category-list">
                <div class="section-heading">
                    <span class="eyebrow">Candidatures</span>
                    <h2>Catégories actuellement ouvertes</h2>
                </div>
                <div class="public-grid">
                    @foreach ($categories as $category)
                        <article class="public-card">
                            <span class="card-mark">DSI Awards 2026</span>
                            <h3>{{ $category->nom }}</h3>
                            @if ($category->prix !== null)
                                <strong class="price">{{ number_format((float) $category->prix, 0, ',', ' ') }} FCFA</strong>
                            @endif
                        </article>
                    @endforeach
                </div>
            </section>
        @endif
        <div class="official-cta"><a class="button button-gold" href="{{ route('public.candidature') }}">Soumettre une candidature</a></div>
    </section>
@endsection
