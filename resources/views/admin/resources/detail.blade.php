@extends('layouts.admin')

@section('title', $title . ' · DSI Awards')

@section('content')
    @php
        $criteria = [
            'innovation' => 'Caractère innovant',
            'impact_potentiel' => 'Impact potentiel',
            'originalite' => 'Originalité',
            'faisabilite' => 'Faisabilité technique et opérationnelle',
            'reproductibilite' => 'Reproductibilité',
            'preuves_materielles' => 'Preuves matérielles',
        ];
        $reviews = $prescreeningEvaluation?->criteria_reviews ?? [];
        $personalDetails = [
            'Date de naissance' => $submission->dateNaissance,
            'État civil' => $submission->etatCivil,
            'Nationalité' => $submission->nationalite,
            'Ville' => $submission->ville,
            'Pays' => $submission->pays,
            'Téléphone' => $submission->telephone,
            'Secteur' => $submission->secteur,
            'Profession' => $submission->profession,
        ];
        $projectDetails = [
            'Catégorie' => $submission->categorie,
            'Titre du projet' => $submission->titreProjet,
            'Lieu du projet' => $submission->lieuProjet,
            'Date de début' => $submission->dateDebut,
            'Date de fin' => $submission->dateFin,
        ];
        $projectSections = [
            'Présentation du projet' => $submission->presentation,
            'Impact' => $submission->impact,
            'Bénéficiaires' => $submission->beneficiaires,
            'Résultats' => $submission->resultats,
            'Indicateurs' => $submission->indicateurs,
            'Partenaires' => $submission->partenaires,
            'Étapes de réalisation' => $submission->etapes,
        ];
        $analysisScores = $analysis?->analysis_data['scores'] ?? [];
        $analysisLists = [
            'Points forts' => $analysis?->strengths ?? [],
            'Points à améliorer' => $analysis?->weaknesses ?? [],
            'Incohérences' => $analysis?->inconsistencies ?? [],
            'Recommandations' => $analysis?->recommendations ?? [],
        ];
        $reviewOptions = [
            'Conforme',
            'Partiellement conforme',
            'Non démontré',
            'Non applicable',
        ];
    @endphp

    <section class="dashboard-shell admin-page-shell admin-submission-detail">
        <div class="submission-detail-hero">
            <div>
                <span class="eyebrow">Détails de la soumission</span>
                <h1>Soumission N° {{ $submission->id }}</h1>
            </div>
            <span class="submission-status-pill">{{ mb_strtoupper($submission->statut ?: 'En attente') }}</span>
        </div>

        @if ($errors->any())
            <div class="flash flash-error" role="alert">{{ $errors->first() }}</div>
        @endif

        <section class="submission-analysis-card" aria-labelledby="submission-analysis-title">
            <div class="submission-analysis-heading">
                <div>
                    <span class="submission-section-kicker">Aide à l’évaluation</span>
                    <h2 id="submission-analysis-title">Analyse automatique du dossier</h2>
                </div>
                <form method="POST" action="{{ route('admin.submission.analyze', $submission) }}">
                    @csrf
                    <button class="button button-primary" type="submit">Analyser</button>
                </form>
            </div>
            <p class="submission-analysis-help">Analyse automatique fondée sur les critères configurés, les informations déclarées et les pièces de la candidature. Les scores et alertes sont des repères à vérifier, pas une décision automatique.</p>
            @if ($analysis)
                <div class="submission-analysis-results">
                    @foreach ([
                        'Projet' => $analysis->project_score,
                        'Qualité documentaire' => $analysis->document_quality_score,
                        'Adéquation à la catégorie' => $analysis->category_alignment_score,
                        'Cohérence' => $analysis->coherence_score,
                    ] as $label => $score)
                        @if ($score !== null)
                            <div class="submission-score">
                                <span>{{ $label }}</span>
                                <strong>{{ $score }}</strong>
                            </div>
                        @endif
                    @endforeach
                </div>
                @if ($analysis->status)
                    <p class="submission-analysis-status">Résultat indicatif : <strong>{{ str_replace('_', ' ', $analysis->status) }}</strong>
                        @if ($analysis->eligible_for_jury_review)
                            · Éligible à l’examen du jury
                        @else
                            · Éligibilité jury à vérifier
                        @endif
                    </p>
                @endif
                @foreach ($analysisLists as $listTitle => $items)
                    @if (is_array($items) && count($items))
                        <div class="submission-analysis-list">
                            <h3>{{ $listTitle }}</h3>
                            <ul>
                                @foreach ($items as $item)
                                    <li>{{ is_array($item) ? json_encode($item, JSON_UNESCAPED_UNICODE) : $item }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                @endforeach
                @if ($analysisScores)
                    <details class="submission-analysis-more">
                        <summary>Afficher les scores détaillés</summary>
                        <dl>
                            @foreach ($analysisScores as $label => $score)
                                <div><dt>{{ str_replace('_', ' ', $label) }}</dt><dd>{{ is_scalar($score) ? $score : json_encode($score, JSON_UNESCAPED_UNICODE) }}</dd></div>
                            @endforeach
                        </dl>
                    </details>
                @endif
            @else
                <p class="submission-analysis-empty">Cliquez sur « Analyser » pour lancer l’analyse automatique de cette candidature.</p>
            @endif
        </section>

        <section class="submission-prescreening-card" aria-labelledby="prescreening-title">
            <div class="submission-section-heading">
                <span class="submission-section-kicker">Votre appréciation</span>
                <h2 id="prescreening-title">Étude individuelle de présélection</h2>
            </div>
            <form method="POST" action="{{ route('admin.submission.prescreening', $submission) }}" class="submission-prescreening-form">
                @csrf
                @method('PUT')
                <div class="submission-criteria-grid">
                    @foreach ($criteria as $key => $label)
                        <fieldset class="submission-criterion">
                            <label for="criterion-{{ $key }}">{{ $label }}</label>
                            <select id="criterion-{{ $key }}" name="criteria_reviews[{{ $key }}][assessment]">
                                <option value="">Sans appréciation</option>
                                @foreach ($reviewOptions as $option)
                                    <option value="{{ $option }}" @selected(old("criteria_reviews.$key.assessment", data_get($reviews, "$key.assessment")) === $option)>{{ $option }}</option>
                                @endforeach
                            </select>
                            <textarea name="criteria_reviews[{{ $key }}][comment]" rows="2" maxlength="2000" placeholder="Observation facultative">{{ old("criteria_reviews.$key.comment", data_get($reviews, "$key.comment")) }}</textarea>
                        </fieldset>
                    @endforeach
                </div>
                <div class="submission-review-summary">
                    <label for="prescreening-decision">Avis individuel</label>
                    <select id="prescreening-decision" name="decision">
                        <option value="">Choisir un avis (facultatif)</option>
                        <option value="A_retenir" @selected(old('decision', $prescreeningEvaluation?->decision) === 'A_retenir')>À retenir</option>
                        <option value="A_discuter" @selected(old('decision', $prescreeningEvaluation?->decision) === 'A_discuter')>À discuter</option>
                        <option value="Ne_pas_retenir" @selected(old('decision', $prescreeningEvaluation?->decision) === 'Ne_pas_retenir')>Ne pas retenir</option>
                    </select>
                    <label for="prescreening-comment">Justification générale</label>
                    <textarea id="prescreening-comment" name="commentaire" rows="4" maxlength="5000" placeholder="Ajouter une observation sur la candidature...">{{ old('commentaire', $prescreeningEvaluation?->commentaire) }}</textarea>
                </div>
                <div class="submission-form-actions">
                    <button class="button button-primary" type="submit">Enregistrer mon étude</button>
                </div>
            </form>
        </section>

        <section class="submission-candidate-card" aria-labelledby="candidate-name">
            @if ($photoUrl)
                <img class="submission-candidate-photo" src="{{ $photoUrl }}" alt="Photo de {{ $submission->nomPrenom }}">
            @else
                <div class="submission-candidate-avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr($submission->nomPrenom ?: 'C', 0, 1)) }}</div>
            @endif
            <div class="submission-candidate-summary">
                <h2 id="candidate-name">{{ $submission->nomPrenom }}</h2>
                <p><strong>Email :</strong> {{ $submission->email ?: 'Non renseigné' }}</p>
                @if ($submission->sexe)<p><strong>Sexe :</strong> {{ $submission->sexe }}</p>@endif
                @if ($submission->profession)<p><strong>Profession :</strong> {{ $submission->profession }}</p>@endif
            </div>
            <div class="submission-personal-details">
                <h3>Informations personnelles</h3>
                <dl class="submission-facts-grid">
                    @foreach ($personalDetails as $label => $value)
                        @if (filled($value))
                            <div><dt>{{ $label }}</dt><dd>{{ $value }}</dd></div>
                        @endif
                    @endforeach
                </dl>
            </div>
        </section>

        <section class="submission-project-section" aria-labelledby="project-title">
            <h2 id="project-title">Détails du projet</h2>
            <div class="submission-project-grid">
                <article class="submission-project-card">
                    <h3>Informations</h3>
                    <dl class="submission-facts-grid">
                        @foreach (['Catégorie' => $submission->categorie, 'Titre du projet' => $submission->titreProjet] as $label => $value)
                            @if (filled($value))
                                <div><dt>{{ $label }}</dt><dd>{{ $value }}</dd></div>
                            @endif
                        @endforeach
                    </dl>
                </article>
                <article class="submission-project-card">
                    <h3>Période</h3>
                    <dl class="submission-facts-grid">
                        @foreach (['Date de début' => $submission->dateDebut, 'Date de fin' => $submission->dateFin] as $label => $value)
                            @if (filled($value))
                                <div><dt>{{ $label }}</dt><dd>{{ $value }}</dd></div>
                            @endif
                        @endforeach
                    </dl>
                </article>
                <article class="submission-project-card">
                    <h3>Lieu &amp; Documents</h3>
                    @if (filled($submission->lieuProjet))
                        <dl class="submission-facts-grid"><div><dt>Lieu du projet</dt><dd>{{ $submission->lieuProjet }}</dd></div></dl>
                    @endif
                    <div class="submission-files">
                        <h4>Fichiers du projet ({{ $files->count() }})</h4>
                        @forelse ($files as $file)
                            <div class="submission-file">
                                <span>{{ $file['name'] }}</span>
                                <div>
                                    <a href="{{ $file['openUrl'] }}" target="_blank" rel="noopener">Ouvrir</a>
                                    <a href="{{ $file['downloadUrl'] }}">Télécharger</a>
                                </div>
                            </div>
                        @empty
                            <p class="submission-muted">Aucun document disponible.</p>
                        @endforelse
                    </div>
                    @if ($projectLinks->isNotEmpty())
                        <div class="submission-project-links">
                            @foreach ($projectLinks as $label => $url)
                                <a href="{{ $url }}" target="_blank" rel="noopener noreferrer">{{ $label }}</a>
                            @endforeach
                        </div>
                    @endif
                </article>
            </div>

            @foreach ($projectSections as $label => $value)
                @if (filled($value))
                    <article class="submission-text-card">
                        <h3>{{ $label }}</h3>
                        <p>{{ $value }}</p>
                    </article>
                @endif
            @endforeach
        </section>

        <section class="submission-decision-card">
            <div>
                <span class="submission-section-kicker">Gestion administrative</span>
                <h2>Statut de la candidature</h2>
            </div>
            <form method="POST" action="{{ route('admin.submission.status', $submission) }}" class="submission-status-form">
                @csrf
                @method('PUT')
                <label for="submission-status">Décision</label>
                <select id="submission-status" name="statut">
                    @foreach (['En attente', 'Validé', 'Refusé'] as $status)
                        <option value="{{ $status }}" @selected($submission->statut === $status)>{{ $status }}</option>
                    @endforeach
                </select>
                <button class="button button-primary" type="submit">Mettre à jour</button>
            </form>
        </section>

        @if ($evaluations->isNotEmpty())
            <section class="submission-evaluations">
                <h2>Évaluations et présélection</h2>
                @foreach ($evaluations as $evaluation)
                    <article class="submission-evaluation-card">
                        <h3>{{ $evaluation->jury?->name ?? 'Évaluation' }}</h3>
                        <p><strong>Note :</strong> {{ $evaluation->total_note ?? $evaluation->decision ?? 'En attente' }}</p>
                        @if ($evaluation->criteria_scores)
                            <p><strong>Critères :</strong> {{ json_encode($evaluation->criteria_scores, JSON_UNESCAPED_UNICODE) }}</p>
                        @endif
                        @if ($evaluation->criteria_reviews)
                            <p><strong>Appréciations :</strong> {{ json_encode($evaluation->criteria_reviews, JSON_UNESCAPED_UNICODE) }}</p>
                        @endif
                        @if ($evaluation->commentaire)
                            <p>{{ $evaluation->commentaire }}</p>
                        @endif
                    </article>
                @endforeach
            </section>
        @endif

        <a class="button button-primary submission-back-link" href="{{ $backUrl }}">Retour aux candidatures</a>
    </section>
@endsection
