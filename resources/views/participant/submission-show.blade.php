@extends('layouts.app')

@section('title', 'Ma candidature · DSI Awards')

@section('content')
    <section class="submission-banner submission-banner-compact">
        <span class="eyebrow">DSI Awards 2026 · Dossier #{{ $soumission->id }}</span>
        <h1>{{ $soumission->titreProjet }}</h1>
        <p>{{ $soumission->categorie }} · Déposé le {{ $soumission->created_at?->format('d/m/Y') }}</p>
        <div class="hero-actions">
            <a class="button button-gold" href="{{ route('participant.submission.edit') }}">Modifier mon dossier</a>
            <a class="button button-outline" href="{{ route('participant.dashboard') }}">Retour au tableau de bord</a>
        </div>
    </section>

    <section class="submission-content">
        <div class="submission-status-bar">
            <span>Statut de traitement</span>
            <strong class="status-pill">{{ $soumission->statut }}</strong>
        </div>

        @if ($soumission->statut === 'Refusé' && $soumission->nomination_decision)
            <div class="flash flash-error">{{ $soumission->nomination_decision }}</div>
        @endif

        <div class="submission-detail-grid">
            <section class="panel">
                <h2>Informations personnelles</h2>
                @if ($soumission->photo)
                    <img class="submission-profile-photo" src="{{ asset('storage/' . $soumission->photo) }}" alt="Photo de {{ $soumission->nomPrenom }}">
                @endif
                <dl class="profile-details">
                    <div><dt>Nom</dt><dd>{{ $soumission->nomPrenom }}</dd></div>
                    <div><dt>Email</dt><dd>{{ $soumission->email }}</dd></div>
                    <div><dt>Date de naissance</dt><dd>{{ $soumission->dateNaissance ? \Illuminate\Support\Carbon::parse($soumission->dateNaissance)->format('d/m/Y') : '—' }}</dd></div>
                    <div><dt>Sexe</dt><dd>{{ ucfirst($soumission->sexe) }}</dd></div>
                    <div><dt>État civil</dt><dd>{{ ucfirst($soumission->etatCivil) }}</dd></div>
                    <div><dt>Nationalité</dt><dd>{{ $soumission->nationalite }}</dd></div>
                    <div><dt>Localisation</dt><dd>{{ $soumission->ville }}, {{ $soumission->pays }}</dd></div>
                    <div><dt>Profession</dt><dd>{{ $soumission->profession }} · {{ $soumission->secteur }}</dd></div>
                </dl>
            </section>

            <section class="panel">
                <h2>Présentation du projet</h2>
                <dl class="profile-details">
                    <div><dt>Projet</dt><dd>{{ $soumission->titreProjet }}</dd></div>
                    <div><dt>Catégorie</dt><dd>{{ $soumission->categorie }}</dd></div>
                    <div><dt>Lieu</dt><dd>{{ $soumission->lieuProjet }}</dd></div>
                    <div><dt>Période</dt><dd>{{ $soumission->dateDebut ? \Illuminate\Support\Carbon::parse($soumission->dateDebut)->format('d/m/Y') : '—' }} — {{ $soumission->dateFin ? \Illuminate\Support\Carbon::parse($soumission->dateFin)->format('d/m/Y') : '—' }}</dd></div>
                </dl>
                @foreach ([
                    'Impact et objectifs' => $soumission->impact,
                    'Bénéficiaires' => $soumission->beneficiaires,
                    'Résultats attendus' => $soumission->resultats,
                    'Indicateurs' => $soumission->indicateurs,
                    'Présentation détaillée' => $soumission->presentation,
                    'Partenaires' => $soumission->partenaires,
                    'Étapes de mise en œuvre' => $soumission->etapes,
                ] as $heading => $content)
                    @if ($content)
                        <div class="submission-text-block">
                            <h3>{{ $heading }}</h3>
                            <p>{{ $content }}</p>
                        </div>
                    @endif
                @endforeach
                <div class="submission-external-links">
                    @if ($soumission->lienSiteWeb)<a href="{{ $soumission->lienSiteWeb }}" target="_blank" rel="noopener">Site web du projet</a>@endif
                    @if ($soumission->lienVideoDemo)<a href="{{ $soumission->lienVideoDemo }}" target="_blank" rel="noopener">Vidéo de démonstration</a>@endif
                </div>
                @if ($soumission->fichierProjet)
                    <div class="submission-text-block">
                        <h3>Documents du projet</h3>
                        <div class="document-links">
                            @foreach (explode(',', $soumission->fichierProjet) as $file)
                                <a href="{{ asset('storage/' . $file) }}" target="_blank" rel="noopener">{{ basename($file) }}</a>
                            @endforeach
                        </div>
                    </div>
                @endif
            </section>
        </div>
    </section>
@endsection
