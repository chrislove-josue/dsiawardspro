<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\categorie;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CategorieController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorizeAdmin();
        $validated = $request->validate(['search' => ['nullable', 'string', 'max:150']]);
        $search = trim($validated['search'] ?? '');

        return view('admin.categories.index', [
            'categories' => categorie::query()
                ->when($search !== '', fn ($query) => $query->where('nom', 'like', '%' . $search . '%'))
                ->orderBy('nom')
                ->paginate(10)
                ->withQueryString(),
            'categorySearch' => $search,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorizeAdmin();
        $validated = $request->validate([
            'nom' => ['required', 'string', 'min:2', 'max:200'],
            'prix' => ['nullable', 'numeric', 'min:0'],
            'statut' => ['required', 'in:Actif,Inactif'],
        ]);

        categorie::create($validated);

        return redirect()->route('admin.categories.index')->with('status', 'Catégorie enregistrée avec succès.');
    }

    public function update(Request $request, categorie $categorie): RedirectResponse
    {
        $this->authorizeAdmin();
        $validated = $request->validate([
            'nom' => ['required', 'string', 'min:2', 'max:200'],
            'prix' => ['nullable', 'numeric', 'min:0'],
            'statut' => ['required', 'in:Actif,Inactif'],
        ]);

        $categorie->update($validated);

        return redirect()->route('admin.categories.index')->with('status', 'Catégorie mise à jour.');
    }

    private function authorizeAdmin(): void
    {
        $role = DB::table('roles')->where('id', auth()->user()->role_id)->value('libelle');
        abort_unless(
            (string) auth()->user()->role_id === '1' || strtolower((string) $role) === 'admin',
            403
        );
    }
}
