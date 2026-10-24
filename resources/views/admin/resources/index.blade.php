@extends('layouts.app')

@section('title', $title . ' · DSI Awards')

@section('content')
    @php
        $isStats = in_array($resource, ['dashboard', 'jury-dashboard'], true);
        $rows = array_values($data);
        $columns = $rows && is_array($rows[0]) ? array_keys($rows[0]) : [];
        $hasSubmissionLinks = $rows && isset($rows[0]['Dossier']);
        $isJuryPage = in_array($resource, ['jury-dashboard', 'jury-settings', 'expert-applications', 'reserved-experts', 'valid-experts', 'keynotes', 'valid-keynotes', 'panels'], true);
        $isExpertPage = in_array($resource, ['expert-applications', 'reserved-experts', 'valid-experts'], true);
        $isEvaluationPage = $isExpertPage || in_array($resource, ['keynotes', 'valid-keynotes'], true);
    @endphp

    <section class="dashboard-shell">
        <div class="page-heading">
            <div>
                <span class="eyebrow">{{ str_starts_with($resource, 'jury') || $resource === 'expert-applications' || $resource === 'keynotes' || $resource === 'panels' ? 'Espace jury' : 'Administration' }}</span>
                <h1>{{ $title }}</h1>
                <p class="muted">Données synchronisées avec la base du projet Laravel.</p>
            </div>
        </div>

        @if ($errors->any())
            <div class="flash flash-error" role="alert">{{ $errors->first() }}</div>
        @endif

        <nav class="admin-resource-nav" aria-label="Navigation administration">
            <a href="{{ route('admin.dashboard') }}">Tableau de bord</a>
            @foreach ($navigation as $slug => $item)
                <a href="{{ $slug === 'page' ? route('admin.dashboard') : route('admin.page', $slug) }}">{{ $item[0] }}</a>
            @endforeach
            <a href="{{ route('admin.categories.index') }}">Catégories</a>
            <a href="{{ route('jury.dashboard') }}">Espace jury</a>
        </nav>
        @if ($isJuryPage)
            <nav class="admin-resource-nav" aria-label="Navigation jury">
                @foreach ($juryNavigation as $slug => $item)
                    <a href="{{ $slug === 'page' ? route('jury.dashboard') : route('jury.page', $slug) }}">{{ $item[0] }}</a>
                @endforeach
            </nav>
        @endif

        @if ($isStats)
            <div class="admin-stat-grid">
                @foreach ($data as $label => $value)
                    <article class="admin-stat-card">
                        <span>{{ $label }}</span>
                        <strong>{{ $value }}</strong>
                    </article>
                @endforeach
            </div>

            <div class="panel">
                <h2>Accès rapides</h2>
                <div class="admin-quick-links">
                    <a class="button button-primary" href="{{ route('admin.page', 'soumissions-completes') }}">Candidatures</a>
                    <a class="button button-primary" href="{{ route('admin.page', 'participants') }}">Participants</a>
                    <a class="button button-primary" href="{{ route('admin.page', 'programme') }}">Programmes</a>
                    <a class="button button-primary" href="{{ route('admin.categories.index') }}">Catégories</a>
                    <a class="button button-primary" href="{{ route('jury.dashboard') }}">Jury</a>
                </div>
            </div>
        @elseif ($resource === 'jury-settings')
            <div class="panel">
                @foreach ($data as $label => $value)
                    <p><strong>{{ $label }} :</strong> {{ $value }}</p>
                @endforeach
            </div>
        @else
            <div class="panel table-panel">
                <div class="table-heading">
                    <h2>{{ $title }}</h2>
                    <span class="muted">{{ count($rows) }} résultat(s) affiché(s)</span>
                </div>
                <div class="table-scroll">
                    <table>
                        <thead>
                            <tr>
                                @foreach ($columns as $column)
                                    @if (!in_array($column, ['Dossier', 'Synthèse'], true))
                                        <th>{{ $column }}</th>
                                    @endif
                                @endforeach
                                @if ($hasSubmissionLinks)
                                    <th>Actions</th>
                                @endif
                                @if ($isEvaluationPage)
                                    <th>Évaluation</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($rows as $row)
                                <tr>
                                    @foreach ($row as $column => $value)
                                        @if ($column === 'Dossier' || $column === 'Synthèse')
                                            @continue
                                        @endif
                                        <td>{{ is_scalar($value) || $value === null ? ($value ?? '—') : json_encode($value) }}</td>
                                    @endforeach
                                    @if (isset($row['Dossier']))
                                        <td><a href="{{ $row['Dossier'] }}">Ouvrir</a> · <a href="{{ $row['Synthèse'] }}">Synthèse</a></td>
                                    @elseif ($isEvaluationPage && isset($row['id']))
                                        <td>
                                            <form method="POST" action="{{ in_array($resource, ['keynotes', 'valid-keynotes'], true) ? route('jury.keynote.evaluate', $row['id']) : route('jury.expert.evaluate', $row['id']) }}" class="jury-evaluation-form">
                                                @csrf
                                                <label>Note /{{ $isExpertPage ? 30 : 20 }}
                                                    <input type="number" name="note_jury" min="0" max="{{ $isExpertPage ? 30 : 20 }}" step="1" value="{{ $row['Note jury'] ?? '' }}" required>
                                                </label>
                                                <label>Commentaire
                                                    <textarea name="commentaire_jury" rows="2">{{ $row['Commentaire jury'] ?? '' }}</textarea>
                                                </label>
                                                <label>Décision
                                                    <select name="statut">
                                                        <option value="">Conserver le statut</option>
                                                        @if ($isExpertPage)
                                                            <option value="selectionne">Sélectionner</option>
                                                            <option value="reserve">Réserver</option>
                                                            <option value="non_retenu">Ne pas retenir</option>
                                                        @else
                                                            <option value="valide">Valider</option>
                                                            <option value="rejete">Rejeter</option>
                                                        @endif
                                                    </select>
                                                </label>
                                                <button class="button button-small button-primary" type="submit">Enregistrer</button>
                                            </form>
                                        </td>
                                    @endif
                                </tr>
                            @empty
                                <tr><td class="empty-state" colspan="{{ max(count($columns), 1) }}">Aucun résultat pour cette rubrique.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </section>
@endsection
