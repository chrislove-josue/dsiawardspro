@extends('layouts.admin')

@section('title', 'Catégories · Administration DSI Awards')

@section('content')
    <section class="dashboard-shell admin-page-shell">
        <div class="page-heading">
            <div>
                <span class="eyebrow">Administration</span>
                <h1>Catégories</h1>
                <p class="muted">Gérez les catégories et les tarifs de vote des DSI Awards.</p>
            </div>
        </div>

        @if ($errors->any())
            <div class="flash flash-error" role="alert">{{ $errors->first() }}</div>
        @endif

        <div class="panel table-panel">
            <div class="table-heading">
                <h2>Catégories existantes</h2>
                <div class="admin-heading-actions">
                    <span class="muted">{{ $categories->total() }} catégorie(s)</span>
                    <details class="admin-add-menu">
                        <summary class="button button-primary button-small">Nouveau</summary>
                        <form method="POST" action="{{ route('admin.categories.store') }}" class="admin-create-form admin-create-popover">
                            @csrf
                            <label>Nom<input name="nom" value="{{ old('nom') }}" required></label>
                            <label>Prix des votes<input name="prix" type="number" min="0" step="1" value="{{ old('prix', 0) }}"></label>
                            <label>Statut
                                <select name="statut" required>
                                    <option value="Actif">Actif</option>
                                    <option value="Inactif">Inactif</option>
                                </select>
                            </label>
                            <button class="button button-primary" type="submit">Enregistrer</button>
                        </form>
                    </details>
                </div>
            </div>
            <form method="GET" action="{{ route('admin.categories.index') }}" class="admin-list-search">
                <label class="sr-only" for="category-search">Rechercher par nom de catégorie</label>
                <input id="category-search" type="search" name="search" value="{{ $categorySearch }}" placeholder="Rechercher par nom…">
                <button class="button button-primary button-small" type="submit">Rechercher</button>
                @if ($categorySearch !== '')
                    <a class="text-link" href="{{ route('admin.categories.index') }}">Effacer</a>
                @endif
            </form>
            <div class="table-scroll">
                <table>
                    <thead>
                        <tr><th>Nom</th><th>Statut</th><th>Date</th><th>Actions</th></tr>
                    </thead>
                    <tbody>
                        @forelse ($categories as $categorie)
                            <tr>
                                <td>{{ $categorie->nom }}</td>
                                <td><span class="admin-status-badge {{ $categorie->statut === 'Actif' ? 'is-approved' : 'is-rejected' }}">{{ $categorie->statut }}</span></td>
                                <td>{{ $categorie->created_at?->format('d/m/Y H\hi') ?? '—' }}</td>
                                <td>
                                    <details class="admin-row-edit">
                                        <summary class="button button-small button-primary">Modifier</summary>
                                        <form id="update-{{ $categorie->id }}" method="POST" action="{{ route('admin.categories.update', $categorie) }}" class="admin-row-edit-form">
                                            @csrf
                                            @method('PUT')
                                            <label>Nom<input name="nom" value="{{ $categorie->nom }}" required></label>
                                            <label>Prix des votes<input name="prix" type="number" min="0" step="1" value="{{ $categorie->prix ?? 0 }}"></label>
                                            <label>Statut
                                                <select name="statut" required>
                                                    <option value="Actif" @selected($categorie->statut === 'Actif')>Actif</option>
                                                    <option value="Inactif" @selected($categorie->statut === 'Inactif')>Inactif</option>
                                                </select>
                                            </label>
                                            <button class="button button-primary button-small" type="submit">Enregistrer</button>
                                        </form>
                                    </details>
                                </td>
                            </tr>
                        @empty
                            <tr><td class="empty-state" colspan="4">Aucune catégorie enregistrée.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($categories->hasPages())
                <div class="admin-dashboard-pagination">
                    @include('admin.partials.pagination', ['paginator' => $categories])
                </div>
            @endif
        </div>
    </section>
@endsection
