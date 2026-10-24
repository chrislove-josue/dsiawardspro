@extends('layouts.app')

@section('title', 'Espace participant · DSI Awards')

@section('content')
    <section class="participant-hero">
        <div>
            <span class="eyebrow">Espace participant</span>
            <h1>Bienvenue {{ $user->name }}</h1>
            <p>Suivez votre candidature, vos inscriptions et les prochaines étapes des DSI Awards 2026.</p>
            <div class="hero-actions">
                @if ($soumission)
                    <a class="button button-gold" href="{{ route('participant.submission.show') }}">Consulter ma candidature</a>
                @else
                    <a class="button button-gold" href="{{ route('participant.submission.create') }}">Soumettre ma candidature</a>
                @endif
                <a class="button participant-button-outline" href="{{ route('participant.profile') }}">Mon profil</a>
                <a class="button participant-button-outline" href="{{ route('public.participer') }}">Participer aux Awards</a>
            </div>
        </div>
        <div class="participant-status-card">
            <span>Statut de candidature</span>
            <strong>{{ $soumission?->statut ?? 'Aucun dossier' }}</strong>
            @if ($soumission)
                <small>{{ $soumission->titreProjet }}</small>
            @endif
        </div>
    </section>

    <section class="participant-content">
        <div class="participant-metrics">
            <article class="participant-metric"><span>Mon dossier</span><strong>{{ $soumission ? '1' : '0' }}</strong><small>Candidature enregistrée</small></article>
            <article class="participant-metric"><span>Mes inscriptions</span><strong>{{ $participants->count() }}</strong><small>Programme(s) participant</small></article>
            <article class="participant-metric"><span>Mon compte</span><strong>Actif</strong><small>{{ $user->email }}</small></article>
        </div>

        <div class="participant-columns">
            <section class="panel">
                <div class="table-heading">
                    <h2>Ma candidature</h2>
                    @if ($soumission)
                        <a class="text-link" href="{{ route('participant.submission.show') }}">Voir le dossier</a>
                    @endif
                </div>
                @if ($soumission)
                    <div class="participant-summary">
                        <span class="status-pill">{{ $soumission->statut }}</span>
                        <h3>{{ $soumission->titreProjet }}</h3>
                        <p>{{ $soumission->categorie }} · Soumise le {{ $soumission->created_at?->format('d/m/Y') }}</p>
                        @if ($soumission->statut === 'En attente')
                            <a class="text-link" href="{{ route('participant.submission.edit') }}">Modifier mon dossier</a>
                        @endif
                    </div>
                @else
                    <div class="empty-state">Vous n’avez pas encore déposé de candidature. Complétez votre dossier pour participer à la sélection.</div>
                @endif
            </section>

            <section class="panel">
                <h2>Mes participations</h2>
                @forelse ($participants as $participant)
                    <article class="participant-summary">
                        <span class="status-pill">{{ $participant->statut ?? 'En attente' }}</span>
                        <h3>{{ $participant->profil }}{{ $participant->nom_sponsor ? ' · ' . $participant->nom_sponsor : '' }}</h3>
                        <p>{{ $participant->programmes->pluck('title')->join(', ') ?: 'Aucun programme associé' }}</p>
                    </article>
                @empty
                    <div class="empty-state">Aucune participation enregistrée.</div>
                @endforelse
                <a class="button button-primary button-small" href="{{ route('public.participer') }}">Découvrir les programmes</a>
            </section>
        </div>

        <section class="participant-documents panel">
            <h2>Documents officiels</h2>
            <div class="document-links">
                <a href="{{ asset('documents/Dossier de candidature 2026.pdf') }}" target="_blank" rel="noopener">Dossier de candidature 2026</a>
                <a href="{{ asset('documents/Dossier de presse - DSI 26.pdf') }}" target="_blank" rel="noopener">Dossier de presse</a>
                <a href="{{ asset('documents/DOSSIER DE SPONSORING DSI 2026.pdf') }}" target="_blank" rel="noopener">Dossier de sponsoring</a>
            </div>
        </section>
    </section>
@endsection
