@extends('layouts.app')

@section('title', 'Mon profil · DSI Awards')

@section('content')
    <section class="dashboard-shell">
        <div class="page-heading">
            <div>
                <span class="eyebrow">Espace participant</span>
                <h1>Mon profil</h1>
                <p class="muted">Vos informations personnelles et le suivi de votre candidature.</p>
            </div>
            <a class="button button-outline" href="{{ route('participant.dashboard') }}">Retour au tableau de bord</a>
        </div>

        <div class="participant-columns">
            <section class="panel">
                <h2>Mes informations</h2>
                <dl class="profile-details">
                    <div><dt>Nom</dt><dd>{{ $user->name }}</dd></div>
                    <div><dt>Email</dt><dd>{{ $user->email }}</dd></div>
                    <div><dt>Téléphone</dt><dd>{{ $user->telephone ?: 'Non renseigné' }}</dd></div>
                    <div><dt>Compte</dt><dd>{{ $user->statut ?: 'Actif' }}</dd></div>
                </dl>
            </section>

            <section class="panel">
                <h2>Suivi de candidature</h2>
                @if ($soumission)
                    <span class="status-pill">{{ $soumission->statut }}</span>
                    <h3>{{ $soumission->titreProjet }}</h3>
                    <p class="muted">{{ $soumission->categorie }}</p>
                    <a class="button button-primary" href="{{ route('participant.submission.show') }}">Consulter mon dossier</a>
                @else
                    <p class="muted">Vous n’avez pas encore soumis de dossier.</p>
                    <a class="button button-primary" href="{{ route('participant.submission.create') }}">Soumettre ma candidature</a>
                @endif
            </section>
        </div>
    </section>
@endsection
