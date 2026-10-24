@extends('layouts.admin')

@section('title', $title . ' · DSI Awards')

@section('content')
    @php
        $isStats = in_array($resource, ['dashboard', 'jury-dashboard'], true);
        $paginatedRows = $data instanceof \Illuminate\Pagination\LengthAwarePaginator;
        $rows = $paginatedRows ? $data->items() : array_values($data);
        $columns = $rows && is_array($rows[0]) ? array_keys($rows[0]) : [];
        $hasSubmissionLinks = $rows && isset($rows[0]['Dossier']);
        $isJuryPage = in_array($resource, ['jury-dashboard', 'jury-settings', 'expert-applications', 'reserved-experts', 'valid-experts', 'keynotes', 'valid-keynotes', 'panels'], true);
        $isExpertPage = in_array($resource, ['expert-applications', 'reserved-experts', 'valid-experts'], true);
        $isEvaluationPage = $isExpertPage || in_array($resource, ['keynotes', 'valid-keynotes'], true);
    @endphp

    <section class="dashboard-shell admin-page-shell {{ $resource === 'dashboard' ? 'admin-dashboard-shell' : '' }}">
        <div class="page-heading">
            <div>
                @if ($resource === 'dashboard')
                    <div class="admin-dashboard-welcome">
                        <span class="eyebrow">Espace de gestion</span>
                        <h1>{{ $title === 'Administration' ? 'Tableau de bord Admin' : $title }}</h1>
                        <p>Bienvenue sur votre espace de gestion DSI Awards</p>
                    </div>
                @else
                    <span class="eyebrow">{{ str_starts_with($resource, 'jury') || $resource === 'expert-applications' || $resource === 'keynotes' || $resource === 'panels' ? 'Espace jury' : 'Administration' }}</span>
                    <h1>{{ $title }}</h1>
                    <p class="muted">Données synchronisées avec la base du projet Laravel.</p>
                @endif
            </div>
        </div>

        @if ($errors->any())
            <div class="flash flash-error" role="alert">{{ $errors->first() }}</div>
        @endif
        @if (session('warning'))
            <div class="flash flash-error" role="alert">{{ session('warning') }}</div>
        @endif

        @if ($isStats)
            @if ($resource === 'dashboard')
                <div class="admin-dashboard-stats">
                    <article class="admin-dashboard-stat admin-dashboard-stat-submissions">
                        <span class="admin-dashboard-stat-icon" aria-hidden="true">▤</span>
                        <div>
                            <h2>Soumissions</h2>
                            <strong>{{ number_format($submissionCount, 0, ',', ' ') }}</strong>
                            <p>Soumissions reçues</p>
                        </div>
                    </article>
                    <article class="admin-dashboard-stat admin-dashboard-stat-approved">
                        <span class="admin-dashboard-stat-icon" aria-hidden="true">✓</span>
                        <div>
                            <h2>Projets validés</h2>
                            <strong>{{ number_format($validatedCount, 0, ',', ' ') }}</strong>
                            <p>Nombre total</p>
                        </div>
                    </article>
                    <article class="admin-dashboard-stat admin-dashboard-stat-rejected">
                        <span class="admin-dashboard-stat-icon" aria-hidden="true">×</span>
                        <div>
                            <h2>Projets rejetés</h2>
                            <strong>{{ number_format($rejectedCount, 0, ',', ' ') }}</strong>
                            <p>Nombre total</p>
                        </div>
                    </article>
                </div>

                <section class="admin-dashboard-submissions panel">
                    <header class="admin-dashboard-submissions-header">
                        <h2><span aria-hidden="true">▦</span> Liste des soumissions reçues</h2>
                        <a class="button button-primary button-small" href="{{ route('admin.page', 'soumissions-completes') }}">Gérer les candidatures</a>
                    </header>
                    <form method="GET" action="{{ route('admin.dashboard') }}" class="admin-dashboard-filters">
                        <label class="sr-only" for="dashboard-category">Filtrer les candidatures par catégorie</label>
                        <select id="dashboard-category" name="category">
                            <option value="">Toutes les catégories</option>
                            @foreach ($submissionCategories as $category)
                                <option value="{{ $category }}" @selected($selectedCategory === $category)>{{ $category }}</option>
                            @endforeach
                        </select>
                        <label class="sr-only" for="dashboard-search">Rechercher une candidature</label>
                        <input id="dashboard-search" type="search" name="search" value="{{ $submissionSearch }}" placeholder="Rechercher un nom ou un email…">
                        <button class="button button-primary button-small" type="submit">Rechercher</button>
                        @if ($selectedCategory !== '' || $submissionSearch !== '')
                            <a class="text-link" href="{{ route('admin.dashboard') }}">Effacer les filtres</a>
                        @endif
                    </form>
                    <div class="table-scroll admin-dashboard-table-wrap">
                        <table class="admin-dashboard-table">
                            <thead>
                                <tr>
                                    <th>Nom &amp; prénom</th>
                                    <th>Email</th>
                                    <th>Ville</th>
                                    <th>Catégorie</th>
                                    <th>Statut</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($dashboardSubmissions as $submission)
                                    <tr>
                                        <td data-label="Nom & prénom">{{ $submission->nomPrenom ?: '—' }}</td>
                                        <td data-label="Email">{{ $submission->email ?: '—' }}</td>
                                        <td data-label="Ville">{{ $submission->ville ?: '—' }}</td>
                                        <td data-label="Catégorie">{{ $submission->categorie ?: '—' }}</td>
                                        <td data-label="Statut">
                                            <span class="admin-status-badge {{ $submission->statut === 'Validé' ? 'is-approved' : (in_array($submission->statut, ['Refusé', 'Rejeté'], true) ? 'is-rejected' : 'is-pending') }}">
                                                {{ $submission->statut ?: 'En attente' }}
                                            </span>
                                        </td>
                                        <td data-label="Actions">
                                            <details class="submission-actions-menu">
                                                <summary aria-label="Actions pour {{ $submission->nomPrenom }}">⋯</summary>
                                                <div class="submission-actions-popover">
                                                    <a href="{{ route('admin.submission.show', $submission) }}"><span aria-hidden="true">◉</span> Voir la soumission</a>
                                                    <a href="{{ route('admin.page', ['page' => 'nominer', 'soumission_id' => $submission->id]) }}"><span aria-hidden="true">♙</span> Nominer</a>
                                                </div>
                                            </details>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td class="admin-dashboard-empty" colspan="6">Aucune candidature ne correspond à ces filtres.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    @if ($dashboardSubmissions->hasPages())
                        <div class="admin-dashboard-pagination">
                            @include('admin.partials.pagination', ['paginator' => $dashboardSubmissions])
                        </div>
                    @endif
                </section>
            @else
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
                        @if ($resource === 'jury-dashboard')
                            @foreach ($juryNavigation as $slug => $item)
                                <a class="button button-primary" href="{{ $slug === 'page' ? route('jury.dashboard') : route('jury.page', $slug) }}">{{ $item[0] }}</a>
                            @endforeach
                        @else
                            <a class="button button-primary" href="{{ route('admin.page', 'soumissions-completes') }}">Candidatures</a>
                            <a class="button button-primary" href="{{ route('admin.page', 'participants') }}">Participants</a>
                            <a class="button button-primary" href="{{ route('admin.page', 'programme') }}">Programmes</a>
                            <a class="button button-primary" href="{{ route('admin.categories.index') }}">Catégories</a>
                            <a class="button button-primary" href="{{ route('jury.dashboard') }}">Jury</a>
                        @endif
                    </div>
                </div>
            @endif
        @else
            @if ($resource === 'participants')
                <section class="admin-participant-stats panel">
                    <header class="admin-participant-stats-header"><h2>Statistique</h2></header>
                    <div class="admin-participant-stat-grid">
                        @foreach ($participantStats as $label => $value)
                            <article class="admin-participant-stat">
                                <span class="admin-participant-stat-icon" aria-hidden="true">{{ $loop->first ? '♙' : ($loop->iteration === 2 ? '₣' : '↗') }}</span>
                                <div><strong>{{ $value }}</strong><h3>{{ $label }}</h3></div>
                            </article>
                        @endforeach
                    </div>
                </section>
            @endif

            @if ($resource === 'users')
            <div class="panel">
                <h2>Créer un compte administrateur</h2>
                <form method="POST" action="{{ route('admin.members.store') }}" class="admin-create-form">
                    @csrf
                    <label>Nom<input name="name" value="{{ old('name') }}" required></label>
                    <label>Adresse e-mail<input type="email" name="email" value="{{ old('email') }}" required></label>
                    <label>Mot de passe initial<input type="password" name="password" minlength="8" required></label>
                    <button class="button button-primary" type="submit">Créer le compte</button>
                </form>
            </div>
            @elseif ($resource === 'programmes')
            <div class="panel">
                <h2>Nouveau programme</h2>
                <form method="POST" action="{{ route('admin.programmes.store') }}" class="admin-create-form">
                    @csrf
                    <label>Titre<input name="title" required></label>
                    <label>Période<input name="periode" required></label>
                    <label>Statut
                        <select name="statut">
                            @foreach (['A venir', 'En cours', 'Effectué', 'Archivé'] as $status)
                                <option value="{{ $status }}">{{ $status }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label>Prix solo<input name="prix_solo" type="number" min="0" step="0.01"></label>
                    <label>Prix couple<input name="prix_couple" type="number" min="0" step="0.01"></label>
                    <label class="field-wide">Détails<textarea name="detail" rows="3"></textarea></label>
                    <button class="button button-primary" type="submit">Enregistrer le programme</button>
                </form>
            </div>
            @elseif ($resource === 'nominees')
            <div class="panel">
                <h2>Créer une nomination</h2>
                <form method="POST" action="{{ route('admin.nominees.store') }}" class="admin-create-form">
                    @csrf
                    <label>Candidature validée
                        <select name="soumission_id" required>
                            <option value="">Sélectionner une candidature</option>
                            @foreach ($approvedSubmissions as $submission)
                                <option value="{{ $submission->id }}" @selected((string) ($selectedSubmissionId ?? '') === (string) $submission->id)>{{ $submission->nomPrenom }} — {{ $submission->titreProjet }}</option>
                            @endforeach
                        </select>
                    </label>
                    @if ($selectedSubmission && $selectedSubmission->statut !== 'Validé')
                        <p class="submission-nomination-warning">Cette candidature doit être validée avant de pouvoir être nominée. <a href="{{ route('admin.submission.show', $selectedSubmission) }}">Ouvrir le dossier</a></p>
                    @endif
                    <label>Catégories
                        <select name="categorie_ids[]" multiple required>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->nom }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label>Vidéo de présentation<input type="url" name="url_video"></label>
                    <button class="button button-primary" type="submit">Créer la nomination</button>
                </form>
            </div>
            @elseif ($resource === 'vote-settings')
            <div class="panel">
                <h2>Configurer la période de vote</h2>
                <form method="POST" action="{{ route('admin.vote-settings.update') }}" class="admin-create-form">
                    @csrf
                    <label>Date de début<input type="datetime-local" name="date_debut" value="{{ $voteSettings?->date_debut ? \Illuminate\Support\Carbon::parse($voteSettings->date_debut)->format('Y-m-d\TH:i') : '' }}" required></label>
                    <label>Date de fin<input type="datetime-local" name="date_fin" value="{{ $voteSettings?->date_fin ? \Illuminate\Support\Carbon::parse($voteSettings->date_fin)->format('Y-m-d\TH:i') : '' }}" required></label>
                    <label>Statut
                        <select name="statut" required>
                            @foreach (['Activé', 'Désactivé'] as $status)
                                <option value="{{ $status }}" @selected(($voteSettings?->statut ?? '') === $status)>{{ $status }}</option>
                            @endforeach
                        </select>
                    </label>
                    <button class="button button-primary" type="submit">Enregistrer les paramètres</button>
                </form>
            </div>
            @endif
        @if ($resource === 'jury-settings')
            <div class="panel">
                @foreach ($data as $label => $value)
                    <p><strong>{{ $label }} :</strong> {{ $value }}</p>
                @endforeach
            </div>
        @else
            @if (in_array($resource, ['users', 'programmes'], true))
                <div hidden>
                    @foreach ($rows as $row)
                        @if (isset($row['id']))
                            <form id="edit-row-{{ $row['id'] }}" method="POST"
                                  action="{{ $resource === 'users' ? route('admin.members.update', $row['id']) : route('admin.programmes.update', $row['id']) }}">
                                @csrf
                                @method('PUT')
                            </form>
                        @endif
                    @endforeach
                </div>
            @endif
            <div class="panel table-panel">
                <div class="table-heading">
                    <h2>{{ $resource === 'participants' ? 'Liste des participants' : $title }}</h2>
                    <span class="muted">{{ $paginatedRows ? $data->total() : count($rows) }} résultat(s)</span>
                </div>
                @if ($resource === 'participants')
                    <form method="GET" action="{{ route('admin.page', 'participants') }}" class="admin-list-search">
                        <label class="sr-only" for="participant-search">Rechercher par nom ou adresse email</label>
                        <input id="participant-search" type="search" name="search" value="{{ request('search') }}" placeholder="Rechercher par nom…">
                        <button class="button button-primary button-small" type="submit">Rechercher</button>
                        @if (request()->filled('search'))
                            <a class="text-link" href="{{ route('admin.page', 'participants') }}">Effacer</a>
                        @endif
                    </form>
                @endif
                <div class="table-scroll">
                    <table>
                        <thead>
                            <tr>
                                @foreach ($columns as $column)
                                    @if (!in_array($column, ['id', 'Dossier', 'Synthèse', 'recovery_type', 'recovery_path'], true))
                                        <th>{{ $column }}</th>
                                    @endif
                                @endforeach
                                @if ($hasSubmissionLinks)
                                    <th>Actions</th>
                                @endif
                                @if ($resource === 'submission-inventory')
                                    <th>Récupération</th>
                                @endif
                                @if (in_array($resource, ['participants', 'nominees'], true))
                                    <th>Actions</th>
                                @endif
                                @if (in_array($resource, ['users', 'programmes'], true))
                                    <th>Enregistrer</th>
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
                                        @if (in_array($column, ['id', 'Dossier', 'Synthèse', 'recovery_type', 'recovery_path'], true))
                                            @continue
                                        @endif
                                        @if ($resource === 'users' && in_array($column, ['Nom', 'Email', 'Statut'], true))
                                            <td><input form="edit-row-{{ $row['id'] }}" name="{{ ['Nom' => 'name', 'Email' => 'email', 'Statut' => 'statut'][$column] }}" value="{{ $value }}" aria-label="{{ $column }}" required></td>
                                        @elseif ($resource === 'programmes' && in_array($column, ['Titre', 'Période', 'Statut', 'Prix solo', 'Prix couple'], true))
                                            <td>
                                                @if ($column === 'Statut')
                                                    <select form="edit-row-{{ $row['id'] }}" name="statut">
                                                        @foreach (['A venir', 'En cours', 'Effectué', 'Archivé'] as $status)
                                                            <option value="{{ $status }}" @selected($value === $status)>{{ $status }}</option>
                                                        @endforeach
                                                    </select>
                                                @else
                                                    <input form="edit-row-{{ $row['id'] }}" name="{{ ['Titre' => 'title', 'Période' => 'periode', 'Prix solo' => 'prix_solo', 'Prix couple' => 'prix_couple'][$column] }}" value="{{ $value }}" aria-label="{{ $column }}" @required(in_array($column, ['Titre', 'Période'], true))>
                                                @endif
                                            </td>
                                        @else
                                            <td>
                                                @if ($resource === 'participants' && $column === 'Type')
                                                    <span class="admin-status-badge {{ $value === 'Payant' ? 'is-approved' : 'is-pending' }}">{{ $value }}</span>
                                                @elseif ($resource === 'participants' && $column === 'Statut')
                                                    <span class="admin-status-badge {{ $value === 'Validé' ? 'is-approved' : ($value === 'Rejeté' ? 'is-rejected' : 'is-pending') }}">{{ $value ?: 'En attente' }}</span>
                                                @else
                                                    {{ is_scalar($value) || $value === null ? ($value ?? '—') : json_encode($value) }}
                                                @endif
                                            </td>
                                        @endif
                                    @endforeach
                                    @if (isset($row['Dossier']))
                                        <td>
                                            <details class="submission-actions-menu">
                                                <summary aria-label="Actions pour {{ $row['Candidat'] ?? $row['Email'] ?? 'cette soumission' }}">⋯</summary>
                                                <div class="submission-actions-popover">
                                                    <a href="{{ $row['Dossier'] }}"><span aria-hidden="true">◉</span> Voir la soumission</a>
                                                    <a href="{{ route('admin.page', ['page' => 'nominer', 'soumission_id' => $row['id']]) }}"><span aria-hidden="true">♙</span> Nominer</a>
                                                    @if (isset($row['Synthèse']))
                                                        <a href="{{ $row['Synthèse'] }}"><span aria-hidden="true">▤</span> Voir la synthèse</a>
                                                    @endif
                                                </div>
                                            </details>
                                        </td>
                                    @elseif ($resource === 'submission-inventory' && ($row['Présent'] ?? null) === 'Non')
                                        <td>
                                            <form method="POST" action="{{ route('admin.submission.recovery', $row['id']) }}">
                                                @csrf
                                                <input type="hidden" name="files[0][type]" value="{{ $row['recovery_type'] }}">
                                                <input type="hidden" name="files[0][path]" value="{{ $row['recovery_path'] }}">
                                                <button class="button button-small button-primary" type="submit">Demander la pièce</button>
                                            </form>
                                        </td>
                                    @elseif ($resource === 'submission-inventory')
                                        <td>—</td>
                                    @elseif ($resource === 'participants' && isset($row['id']))
                                        <td>
                                            <form method="POST" action="{{ route('admin.participants.decide', $row['id']) }}" class="admin-row-action">
                                                @csrf
                                                <select name="decision" required>
                                                    <option value="">Décision</option>
                                                    <option value="Validé">Valider</option>
                                                    <option value="Rejeté">Rejeter</option>
                                                </select>
                                                <input name="reason" placeholder="Motif si rejet" aria-label="Motif de rejet">
                                                <button class="button button-small button-primary" type="submit">Notifier</button>
                                            </form>
                                        </td>
                                    @elseif ($resource === 'nominees' && isset($row['id']))
                                        <td>
                                            <form method="POST" action="{{ route('admin.nominees.delete', $row['id']) }}" onsubmit="return confirm('Supprimer cette nomination ?')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="button button-small button-danger" type="submit">Supprimer</button>
                                            </form>
                                        </td>
                                    @elseif (in_array($resource, ['users', 'programmes'], true) && isset($row['id']))
                                        <td><button form="edit-row-{{ $row['id'] }}" class="button button-small button-primary" type="submit">Enregistrer</button></td>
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
                @if ($paginatedRows)
                    <div class="admin-dashboard-pagination">
                        @include('admin.partials.pagination', ['paginator' => $data])
                    </div>
                @endif
            </div>
        @endif
        @endif
    </section>
@endsection
