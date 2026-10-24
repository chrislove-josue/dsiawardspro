@extends('layouts.app')

@section('title', $title . ' · DSI Awards')

@section('content')
    @include('pages.public._hero', ['image' => 'images/dsi2.jpg', 'imageAlt' => 'Éditions passées des DSI Awards'])
    <section class="public-content official-page">
        <div class="section-heading">
            <h2>Éditions passées</h2>
            <p>Nous sommes impatients de créer de nouveaux souvenirs avec vous cette année, en attendant voici un aperçu de ce qui s’est passé lors de notre première édition.</p>
        </div>
        <div class="edition-list">
            @foreach ([
                ['2025', 'Cinquième Édition', 'images/edition/2025.JPG', 'La cinquième édition des DSI AWARDS a marqué une étape décisive dans l’évolution de cet événement phare de l’écosystème numérique.', '500+', '20', '10'],
                ['2024', 'Quatrième Édition', 'images/edition/2024.jpg', 'La quatrième édition des DSI AWARDS a confirmé la maturité et l’importance de cet événement devenu incontournable dans l’écosystème numérique.', '500+', '15', '7'],
                ['2023', 'Troisième Édition', 'images/edition/2023.jpg', 'Depuis 3 années maintenant, le Club des DSI du Bénin a initié un événement, les trophées de l’innovation et de l’excellence dénommés les DSI AWARDS.', '500+', '15', '7'],
                ['2022', 'Deuxième Édition', 'images/edition/2022.jpg', 'Le rôle des DSI et des différents services informatiques a été mis en évidence notamment lors de la pandémie. L’adaptation rapide a été essentielle.', '500+', '15', '8'],
                ['2021', 'Première Édition', 'images/edition/2021.jpg', 'La première édition des DSI AWARDS a marqué le début d’un rendez-vous inédit initié par le Club des DSI du Bénin.', '500+', '10', '7'],
            ] as [$year, $editionTitle, $image, $description, $participants, $speakers, $workshops])
                <article class="edition-card">
                    <img src="{{ asset($image) }}" alt="{{ $editionTitle }} des DSI Awards {{ $year }}" loading="lazy">
                    <div class="edition-card-copy">
                        <span class="eyebrow">{{ $year === '2025' ? 'Dernière édition · ' : '' }}Édition {{ $year }}</span>
                        <h2>{{ $editionTitle }}</h2>
                        <p>{{ $description }}</p>
                        <div class="edition-stats">
                            <span><strong>{{ $participants }}</strong> Participants</span>
                            <span><strong>{{ $speakers }}</strong> Intervenants</span>
                            <span><strong>{{ $workshops }}</strong> Ateliers</span>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
        <section class="current-edition-card">
            <span class="eyebrow">DSI AWARDS</span>
            <h2>6ème Édition · 2026</h2>
            <p>DSI Innovant · e-Santé · e-Éducation · Smart Cities · Data &amp; IA · + 6 catégories</p>
            <strong>30 juillet 2026 · Cotonou</strong>
        </section>
    </section>
@endsection
