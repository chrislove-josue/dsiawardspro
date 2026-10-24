@extends('layouts.app')

@section('title', ($editing ? 'Modifier ma candidature' : 'Soumettre ma candidature') . ' · DSI Awards')

@section('content')
    <section class="submission-banner">
        <span class="eyebrow">DSI Awards 2026 · Candidature</span>
        <h1>{{ $editing ? 'Modifier mon dossier' : 'Soumettre ma candidature' }}</h1>
        <p>Renseignez chaque rubrique et joignez les pièces nécessaires. Les champs marqués d’un astérisque sont obligatoires.</p>
        @if ($deadline)
            <p class="deadline-note">Date limite : {{ \Illuminate\Support\Carbon::parse($deadline)->translatedFormat('d F Y à H:i') }}</p>
        @endif
        <a class="button button-gold" href="{{ asset('documents/Dossier de candidature 2026.pdf') }}" target="_blank" rel="noopener">Télécharger le dossier de candidature</a>
    </section>

    <section class="submission-content">
        @if ($isClosed)
            <div class="flash flash-error" role="alert">Les candidatures sont closes depuis la date limite indiquée.</div>
        @endif
        @if ($errors->any())
            <div class="flash flash-error" role="alert">
                <strong>Votre dossier contient des erreurs :</strong>
                <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif

        <form class="submission-form panel" action="{{ $editing ? route('participant.submission.update') : route('participant.submission.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @if ($editing) @method('PUT') @endif

            <section class="submission-section">
                <span class="step-tag">Étape 1</span>
                <h2>Informations personnelles</h2>
                <div class="submission-grid">
                    <label>Nom et prénom(s) *
                        <input name="nomPrenom" value="{{ old('nomPrenom', $soumission->nomPrenom) }}" required maxlength="255">
                    </label>
                    <label>Date de naissance *
                        <input type="date" name="dateNaissance" value="{{ old('dateNaissance', $soumission->dateNaissance ? \Illuminate\Support\Carbon::parse($soumission->dateNaissance)->format('Y-m-d') : '') }}" max="{{ now()->subDay()->format('Y-m-d') }}" required>
                    </label>
                    <label>Sexe *
                        <select name="sexe" required>
                            <option value="">Sélectionner</option>
                            <option value="masculin" @selected(old('sexe', $soumission->sexe) === 'masculin')>Masculin</option>
                            <option value="feminin" @selected(old('sexe', $soumission->sexe) === 'feminin')>Féminin</option>
                        </select>
                    </label>
                    <label>État civil *
                        <select name="etatCivil" required>
                            <option value="">Sélectionner</option>
                            <option value="celibataire" @selected(old('etatCivil', $soumission->etatCivil) === 'celibataire')>Célibataire</option>
                            <option value="marie" @selected(old('etatCivil', $soumission->etatCivil) === 'marie')>Marié(e)</option>
                        </select>
                    </label>
                    <label>Nationalité *
                        <input name="nationalite" value="{{ old('nationalite', $soumission->nationalite) }}" required maxlength="100">
                    </label>
                    <label>Email *
                        <input type="email" name="email" value="{{ old('email', $soumission->email ?: auth()->user()->email) }}" required maxlength="255">
                    </label>
                    <label>Ville de résidence *
                        <input name="ville" value="{{ old('ville', $soumission->ville) }}" required maxlength="100">
                    </label>
                    <label>Pays de résidence *
                        <input name="pays" value="{{ old('pays', $soumission->pays) }}" required maxlength="100">
                    </label>
                    <label class="field-wide">Photo (JPG, PNG ou WEBP · 2 Mo maximum) {{ $editing ? '' : '*' }}
                        <input type="file" name="photo" accept=".jpg,.jpeg,.png,.webp" {{ $editing ? '' : 'required' }}>
                    </label>
                    @if ($editing && $soumission->photo)
                        <div class="current-file field-wide"><img src="{{ asset('storage/' . $soumission->photo) }}" alt="Photo actuelle du candidat"><span>Photo actuelle conservée si aucune nouvelle image n’est sélectionnée.</span></div>
                    @endif
                </div>
            </section>

            <section class="submission-section">
                <span class="step-tag">Étape 2</span>
                <h2>Profil et catégorie</h2>
                <div class="submission-grid">
                    <label>Secteur d’activité *
                        <input name="secteur" value="{{ old('secteur', $soumission->secteur) }}" required maxlength="255">
                    </label>
                    <label>Profession *
                        <input name="profession" value="{{ old('profession', $soumission->profession) }}" required maxlength="255">
                    </label>
                    <label class="field-wide">Catégorie *
                        <select name="categorie" required>
                            <option value="">Sélectionner une catégorie</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->nom }}" @selected(old('categorie', $soumission->categorie) === $category->nom)>{{ $category->nom }}</option>
                            @endforeach
                        </select>
                    </label>
                </div>
            </section>

            <section class="submission-section">
                <span class="step-tag">Étape 3</span>
                <h2>Votre projet</h2>
                <div class="submission-grid">
                    <label>Titre du projet *
                        <input name="titreProjet" value="{{ old('titreProjet', $soumission->titreProjet) }}" required maxlength="255">
                    </label>
                    <label>Lieu du projet *
                        <input name="lieuProjet" value="{{ old('lieuProjet', $soumission->lieuProjet) }}" required maxlength="255">
                    </label>
                    <label>Date de début *
                        <input type="date" name="dateDebut" value="{{ old('dateDebut', $soumission->dateDebut ? \Illuminate\Support\Carbon::parse($soumission->dateDebut)->format('Y-m-d') : '') }}" required>
                    </label>
                    <label>Date de fin *
                        <input type="date" name="dateFin" value="{{ old('dateFin', $soumission->dateFin ? \Illuminate\Support\Carbon::parse($soumission->dateFin)->format('Y-m-d') : '') }}" required>
                    </label>
                    <label class="field-wide">Impact et objectifs
                        <textarea name="impact" rows="4">{{ old('impact', $soumission->impact) }}</textarea>
                    </label>
                    <label>Bénéficiaires
                        <textarea name="beneficiaires" rows="3">{{ old('beneficiaires', $soumission->beneficiaires) }}</textarea>
                    </label>
                    <label>Résultats attendus *
                        <textarea name="resultats" rows="3" required>{{ old('resultats', $soumission->resultats) }}</textarea>
                    </label>
                    <label class="field-wide">Indicateurs de performance
                        <textarea name="indicateurs" rows="3">{{ old('indicateurs', $soumission->indicateurs) }}</textarea>
                    </label>
                </div>
            </section>

            <section class="submission-section">
                <span class="step-tag">Étape 4</span>
                <h2>Présentation et pièces justificatives</h2>
                <div class="submission-grid">
                    <label class="field-wide">Présentation détaillée *
                        <textarea name="presentation" rows="6" required>{{ old('presentation', $soumission->presentation) }}</textarea>
                    </label>
                    <label>Partenaires impliqués
                        <textarea name="partenaires" rows="3">{{ old('partenaires', $soumission->partenaires) }}</textarea>
                    </label>
                    <label>Étapes de mise en œuvre
                        <textarea name="etapes" rows="3">{{ old('etapes', $soumission->etapes) }}</textarea>
                    </label>
                    <label>Site web du projet
                        <input type="url" name="lienSiteWeb" value="{{ old('lienSiteWeb', $soumission->lienSiteWeb) }}" maxlength="2048" placeholder="https://">
                    </label>
                    <label>Vidéo de démonstration
                        <input type="url" name="lienVideoDemo" value="{{ old('lienVideoDemo', $soumission->lienVideoDemo) }}" maxlength="2048" placeholder="https://">
                    </label>
                    @if ($editing && $soumission->fichierProjet)
                        <fieldset class="field-wide existing-files">
                            <legend>Documents déjà déposés — cochez ceux à conserver</legend>
                            @foreach (explode(',', $soumission->fichierProjet) as $file)
                                <label>
                                    <input type="checkbox" name="existing_fichiers[]" value="{{ $file }}" checked>
                                    <a href="{{ asset('storage/' . $file) }}" target="_blank" rel="noopener">{{ basename($file) }}</a>
                                </label>
                            @endforeach
                        </fieldset>
                    @endif
                    <label class="field-wide">Documents du projet {{ $editing ? '(ajouter des fichiers)' : '*' }}
                        <input type="file" name="fichiersProjet[]" multiple accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.png,.jpg,.jpeg" {{ $editing ? '' : 'required' }}>
                        <small>Jusqu’à 5 documents au total, 10 Mo par fichier (PDF, Word, PowerPoint, Excel ou image).</small>
                    </label>
                </div>
            </section>

            <div class="submission-actions">
                <a class="button button-outline" href="{{ $editing ? route('participant.submission.show') : route('participant.dashboard') }}">Annuler</a>
                <button class="button button-primary" type="submit" @disabled($isClosed)>{{ $editing ? 'Enregistrer les modifications' : 'Soumettre mon dossier' }}</button>
            </div>
        </form>
    </section>
@endsection
