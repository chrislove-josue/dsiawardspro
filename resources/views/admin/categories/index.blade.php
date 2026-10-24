@extends('layouts.app')

@section('title', 'Catégories · Administration DSI Awards')

@section('content')
    <section class="dashboard-shell">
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
                <span class="muted">{{ $categories->count() }} catégorie(s)</span>
            </div>
            <div class="table-scroll">
                <table>
                    <thead>
                        <tr><th>Nom</th><th>Prix des votes</th><th>Statut</th><th>Actions</th></tr>
                    </thead>
                    <tbody>
                        @forelse ($categories as $categorie)
                            <tr>
                                <td colspan="4">
                                    <form id="update-{{ $categorie->id }}" method="POST"
                                          action="{{ route('admin.categories.update', $categorie) }}" class="category-row">
                                        @csrf
                                        @method('PUT')
                                        <input name="nom" aria-label="Nom" value="{{ $categorie->nom }}" required>
                                        <input name="prix" aria-label="Prix des votes" type="number" min="0" step="1"
                                               value="{{ $categorie->prix ?? 0 }}">
                                        <select name="statut" aria-label="Statut">
                                            <option value="Actif" @selected($categorie->statut === 'Actif')>Actif</option>
                                            <option value="Inactif" @selected($categorie->statut === 'Inactif')>Inactif</option>
                                        </select>
                                        <button class="button button-small button-primary" type="submit">Enregistrer</button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.categories.destroy', $categorie) }}"
                                          class="delete-form" onsubmit="return confirm('Supprimer cette catégorie ?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="button button-small button-danger" type="submit">Supprimer</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td class="empty-state" colspan="4">Aucune catégorie enregistrée.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>
@endsection
