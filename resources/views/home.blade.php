@extends('layouts.app')

@section('title', 'DSI Awards 2026 · Célébrer l’innovation numérique')

@section('content')
    <section class="hero">
        <div class="hero-copy">
            <span class="eyebrow">La sixième édition · Bénin</span>
            <h1>L’innovation mérite d’être célébrée.</h1>
            <p>
                Les DSI Awards mettent à l’honneur les femmes, les hommes et les projets
                qui font avancer le numérique au Bénin.
            </p>
            <div class="hero-actions">
                <a class="button button-gold" href="{{ route('register') }}">Participer aux Awards</a>
                <a class="button button-outline" href="{{ route('login') }}">Se connecter</a>
            </div>
        </div>
        <div class="hero-art">
            <img src="{{ asset('dsi-awards5.PNG') }}" alt="Les DSI Awards 2026">
        </div>
    </section>

    <section class="intro-section">
        <span class="eyebrow">DSI Awards 2026</span>
        <h2>Célébrons celles et ceux qui transforment le numérique.</h2>
        <p>
            Organisés par le Club des DSI du Bénin, les DSI Awards distinguent les
            initiatives qui contribuent au développement de l’écosystème numérique.
            Découvrez les catégories et prenez part à cette nouvelle édition.
        </p>
        <a class="text-link" href="{{ route('register') }}">Créer un compte <span aria-hidden="true">→</span></a>
    </section>
@endsection
