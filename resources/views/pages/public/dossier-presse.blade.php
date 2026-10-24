@extends('layouts.app')

@section('title', $title . ' · DSI Awards')

@section('content')
    <section class="press-banner" style="background-image: linear-gradient(90deg, #062f2be8, #062f2b3b), url('{{ asset('images/presse.jpg') }}')">
        <span class="eyebrow">Éditorial</span>
        <h1>Dossier de presse</h1>
        <p>{{ $intro }}</p>
    </section>
    <section class="public-content official-page press-page">
        <div class="press-editorial-grid">
            <article class="press-editorial-card">
                <img src="{{ asset('images/visit-stand.jpg') }}" alt="Notre mission" loading="lazy">
                <div><span class="eyebrow">Notre mission</span><p>Valoriser les talents numériques béninois, encourager l’innovation et créer un réseau d’excellence qui propulse le secteur digital vers de nouveaux sommets.</p></div>
            </article>
            <article class="press-editorial-card">
                <img src="{{ asset('images/vision.jpg') }}" alt="Notre vision" loading="lazy">
                <div><span class="eyebrow">Notre vision</span><p>Faire du Bénin une référence africaine en matière d’innovation numérique, où chaque talent peut s’épanouir et contribuer au développement du pays.</p></div>
            </article>
        </div>
        <section class="press-stat-section">
            <div class="section-heading"><span class="eyebrow">Chiffres clés</span><h2>Les DSI Awards en chiffres</h2></div>
            <div class="press-stats">
                <div><strong>300+</strong><span>Participants</span></div>
                <div><strong>11</strong><span>Catégories</span></div>
                <div><strong>25+</strong><span>Partenaires</span></div>
                <div><strong>6</strong><span>Éditions</span></div>
            </div>
        </section>
        <section class="press-awards">
            <div class="section-heading"><span class="eyebrow">Palmarès</span><h2>Nos distinctions</h2></div>
            <div class="press-awards-grid">
                <article><img src="{{ asset('images/dsi6.jpg') }}" alt="Projets aboutis" loading="lazy"><h3>Projets Aboutis</h3><p>5 catégories</p></article>
                <article><img src="{{ asset('images/slid.jpg') }}" alt="Projets prometteurs" loading="lazy"><h3>Projets Prometteurs</h3><p>3 catégories</p></article>
                <article><img src="{{ asset('images/prix.jpg') }}" alt="Prix spécial" loading="lazy"><h3>Prix Spécial</h3><p>2 catégories</p></article>
            </div>
        </section>
        <section class="press-partners">
            <div class="section-heading"><span class="eyebrow">Partenaires</span><h2>Nos partenaires institutionnels et privés</h2><p>Nos partenaires institutionnels et privés qui rendent cet événement possible</p></div>
            <div class="partner-logo-grid press-partner-logos">
                @foreach (['AsWorldTech.png', 'MTN.png', 'veone.png', 'Celtis.jpg', 'IFDC.jpg', 'ministere.png'] as $logo)
                    <div class="partner-logo-card"><img src="{{ asset('images/sponsors/' . $logo) }}" alt="Partenaire des DSI Awards" loading="lazy"></div>
                @endforeach
            </div>
        </section>
        <section class="press-media">
            <div class="section-heading"><span class="eyebrow">Média</span><h2>Communiqués et actualités</h2></div>
            <div class="press-media-grid">
                <article><span aria-hidden="true">✉</span><h3>Communiqués de presse</h3><p>Retrouvez les informations officielles des DSI Awards.</p></article>
                <article><span aria-hidden="true">▣</span><h3>Galerie photos</h3><p>Revivez les moments forts des éditions précédentes.</p><a href="{{ route('public.edition') }}">Découvrir les éditions</a></article>
                <article><span aria-hidden="true">▶</span><h3>Vidéos</h3><p>Interviews et highlights des DSI Awards.</p><a href="{{ asset('videos/dsi-awards-2026.mp4') }}">Voir la vidéo</a></article>
            </div>
        </section>
        <section class="press-download">
            <span class="eyebrow">DSI Awards 2026</span>
            <h2>Télécharger le Dossier de Presse Complet</h2>
            <p>Accédez à toutes les informations sur les DSI Awards 2026 : palmarès, partenaires, chiffres clés et plus encore.</p>
            <a class="button button-gold" href="{{ asset('documents/Dossier de presse - DSI 26.pdf') }}" target="_blank" rel="noopener">Télécharger le dossier de presse</a>
        </section>
    </section>
@endsection
