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

        <div class="panel">
            <h2>Nouvelle catégorie</h2>
            <form method="POST" action="{{ route('admin.categories.store') }}" class="category-form">
                @csrf
                <div>
                    <label for="new-nom">Nom</label>
                    <input id="new-nom" name="nom" value="{{ old('nom') }}" required>
                </div>
                <div>
                    <label for="new-prix">Prix des votes</label>
                    <input id="new-prix" name="prix" type="number" min="0" step="1" value="{{ old('prix', 0) }}">
                </div>
                <div>
                    <label for="new-statut">Statut</label>
                    <select id="new-statut" name="statut" required>
                        <option value="Actif">Actif</option>
                        <option value="Inactif">Inactif</option>
                    </select>
                </div>
                <button class="button button-primary" type="submit">Ajouter</button>
            </form>
        </div>

        <div class="panel table-panel">
            <div class="table-heading">
                <h2>Catégories existantes</h2>
                <span class="muted">{{ $categories->total() }} catégorie(s)</span>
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
                <div hidden>
                    @foreach ($categories as $categorie)
                        <form id="update-{{ $categorie->id }}" method="POST"
                              action="{{ route('admin.categories.update', $categorie) }}">
                            @csrf
                            @method('PUT')
                        </form>
                    @endforeach
                </div>
                <table>
                    <thead>
                        <tr><th>Nom</th><th>Prix des votes</th><th>Statut</th><th>Actions</th></tr>
                    </thead>
                    <tbody>
                        @forelse ($categories as $categorie)
                            <tr>
                                <td><input form="update-{{ $categorie->id }}" name="nom" aria-label="Nom"
                                           value="{{ $categorie->nom }}" required></td>
                                <td><input form="update-{{ $categorie->id }}" name="prix" aria-label="Prix des votes"
                                           type="number" min="0" step="1" value="{{ $categorie->prix ?? 0 }}"></td>
                                <td>
                                    <select form="update-{{ $categorie->id }}" name="statut" aria-label="Statut">
                                        <option value="Actif" @selected($categorie->statut === 'Actif')>Actif</option>
                                        <option value="Inactif" @selected($categorie->statut === 'Inactif')>Inactif</option>
                                    </select>
                                </td>
                                <td><button form="update-{{ $categorie->id }}" class="button button-small button-primary"
                                            type="submit">Enregistrer</button></td>
                            </tr>
                        @empty
                            <tr><td class="empty-state" colspan="4">Aucune catégorie enregistrée.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($categories->hasPages())
                <div class="admin-dashboard-pagination">{{ $categories->links() }}</div>
            @endif
        </div>
    </section>
@endsection
