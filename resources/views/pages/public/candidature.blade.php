@extends('layouts.app')

@section('title', $title . ' · DSI Awards')

@section('content')
    @include('pages.public._hero', ['image' => 'images/laureat9.jpg', 'imageAlt' => 'DSI Awards hero background'])
    <section class="public-content official-page application-page">
        <div class="section-heading">
            <span class="eyebrow">Parcours candidat</span>
            <h2>Suivez les étapes pour soumettre votre dossier</h2>
            <p>Ce flux met en avant la création de compte, la connexion sécurisée et l’accès à votre espace personnel avant de déposer votre candidature.</p>
        </div>
        <div class="application-steps">
            <article><span>01</span><h3>Créez votre compte</h3><p>Créez votre compte pour participer aux DSI Awards et gérer votre dossier.</p><a class="button button-primary" href="{{ route('register') }}">Créer mon compte</a></article>
            <article><span>02</span><h3>Connectez-vous</h3><p>Après l’inscription, connectez-vous pour accéder à votre espace personnel.</p><a class="button button-outline" href="{{ route('login') }}">Se connecter</a></article>
            <article><span>03</span><h3>Soumettez votre dossier</h3><p>Dans votre espace, cliquez sur « Soumettre ma candidature » pour ouvrir le formulaire.</p><a class="button button-gold" href="{{ route('participant.submission.create') }}">Accéder au formulaire</a></article>
        </div>
        <div class="application-details">
            <article class="public-card">
                <h2>Comment déposer votre dossier</h2>
                <ol>
                    <li>Inscrivez-vous et confirmez votre compte.</li>
                    <li>Connectez-vous et accédez à votre espace personnel.</li>
                    <li>Dans l’espace utilisateur, cliquez sur « Soumettre ma candidature ».</li>
                    <li>Vous serez redirigé vers le formulaire de candidature.</li>
                </ol>
            </article>
            <article class="public-card">
                <h2>Pourquoi ce parcours ?</h2>
                <p>Ce parcours permet de lier chaque candidature à un compte utilisateur, de suivre le statut de votre dossier et de garantir que votre participation est bien enregistrée.</p>
            </article>
        </div>
        <div class="official-cta"><a class="button button-primary" href="{{ route('public.categories') }}">Découvrir les catégories</a></div>
    </section>
@endsection
