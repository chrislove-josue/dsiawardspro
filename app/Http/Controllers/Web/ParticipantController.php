<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Mail\SoumissionConfirmee;
use App\Models\Assistant;
use App\Models\Soumission;
use App\Models\categorie as Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ParticipantController extends Controller
{
    private const ABOUTIS_CATEGORIES = [
        'DSI Innovant',
        'Administration Territoriale Intelligente',
        'Cybersécurité des Territoires',
        'Inclusion Numérique et Accès Équitable aux Services',
        'ESN et Innovation Numérique pour les Communes et Collectivités',
        'Leadership Féminin',
        'Leadership Féminin et Inclusion Numérique',
        'Production de Contenu',
        'Production de Contenu Numérique',
    ];

    public function recoveryPage(string $token): \Illuminate\Http\Response
    {
        abort_unless(strlen($token) >= 32 && strlen($token) <= 200, 404);

        return response()
            ->view('participant.recovery', ['token' => $token])
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
    }

    public function dashboard(Request $request): View
    {
        $soumission = $this->findMySubmission($request);

        return view('participant.dashboard', [
            'user' => $request->user(),
            'soumission' => $soumission,
            'participants' => Assistant::with('programmes')
                ->where('user_id', $request->user()->id)
                ->latest()
                ->get(),
        ]);
    }

    public function profile(Request $request): View
    {
        return view('participant.profile', [
            'user' => $request->user(),
            'soumission' => $this->findMySubmission($request),
        ]);
    }

    public function submissionForm(Request $request): View
    {
        $soumission = $this->findMySubmission($request);
        if ($soumission) {
            return redirect()->route('participant.submission.show')
                ->with('status', 'Vous avez déjà une candidature. Vous pouvez la consulter ou la modifier.');
        }

        return $this->renderSubmissionForm(new Soumission(), false);
    }

    public function editSubmissionForm(Request $request): View
    {
        $soumission = $this->findMySubmission($request);
        abort_unless($soumission, 404);

        return $this->renderSubmissionForm($soumission, true);
    }

    public function storeSubmission(Request $request): RedirectResponse
    {
        abort_if($this->findMySubmission($request), 409, 'Une candidature existe déjà pour ce compte.');
        $this->assertSubmissionOpen();

        $validated = $request->validate($this->submissionRules($request));
        $newFiles = [];

        try {
            $validated['user_id'] = $request->user()->id;
            $validated['statut'] = 'En attente';
            $validated['photo'] = $request->file('photo')->store('photos', 'public');
            $newFiles[] = $validated['photo'];
            $validated['fichierProjet'] = $this->storeProjectFiles($request, $newFiles);

            $soumission = DB::transaction(fn () => Soumission::create($validated));
        } catch (\Throwable $exception) {
            Storage::disk('public')->delete($newFiles);
            throw $exception;
        }

        try {
            Mail::to($soumission->email)->send(new SoumissionConfirmee($soumission));
        } catch (\Throwable $exception) {
            Log::error('La candidature est enregistrée, mais son email de confirmation a échoué.', [
                'soumission_id' => $soumission->id,
                'exception' => $exception,
            ]);

            return redirect()->route('participant.submission.show')
                ->with('status', 'Votre candidature est enregistrée, mais le courriel de confirmation n’a pas pu être envoyé.');
        }

        return redirect()->route('participant.submission.show')
            ->with('status', 'Votre candidature a bien été soumise.');
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'telephone' => ['nullable', 'string', 'max:30'],
        ]);

        $request->user()->update($validated);

        return back()->with('status', 'Votre profil a été mis à jour.');
    }

    public function updateSubmission(Request $request): RedirectResponse
    {
        $soumission = $this->findMySubmission($request);
        abort_unless($soumission, 404);
        $this->assertSubmissionOpen();

        $validated = $request->validate($this->submissionRules($request, $soumission));
        $keptFiles = array_values(array_intersect(
            (array) $request->input('existing_fichiers', []),
            $this->projectFilePaths($soumission)
        ));
        $newFiles = [];
        $oldPhoto = $soumission->photo;
        $oldFiles = $this->projectFilePaths($soumission);

        try {
            if ($request->hasFile('photo')) {
                $validated['photo'] = $request->file('photo')->store('photos', 'public');
                $newFiles[] = $validated['photo'];
            }

            $projectFiles = $this->storeProjectFiles($request, $newFiles);
            $allProjectFiles = array_merge($keptFiles, $projectFiles);
            abort_if(count($allProjectFiles) > 5, 422, 'Maximum 5 fichiers de projet autorisés.');
            $validated['fichierProjet'] = implode(',', $allProjectFiles);

            DB::transaction(function () use ($soumission, $validated, $request) {
                if (!$soumission->user_id) {
                    $soumission->user_id = $request->user()->id;
                }
                $soumission->fill($validated)->save();
            });
        } catch (\Throwable $exception) {
            Storage::disk('public')->delete($newFiles);
            throw $exception;
        }

        $removedFiles = array_values(array_diff($oldFiles, $allProjectFiles));
        if ($removedFiles) {
            Storage::disk('public')->delete($removedFiles);
        }
        if ($request->hasFile('photo') && $oldPhoto) {
            Storage::disk('public')->delete($oldPhoto);
        }

        return redirect()->route('participant.submission.show')
            ->with('status', 'Votre candidature a été mise à jour.');
    }

    public function showSubmission(Request $request): View|RedirectResponse
    {
        $soumission = $this->findMySubmission($request);
        if (!$soumission) {
            return redirect()->route('participant.submission.create');
        }

        return view('participant.submission-show', compact('soumission'));
    }

    private function renderSubmissionForm(Soumission $soumission, bool $editing): View
    {
        $deadline = config('app.submission_deadline');

        return view('participant.submission-form', [
            'soumission' => $soumission,
            'editing' => $editing,
            'categories' => Category::where('statut', 'Actif')->orderBy('nom')->get(),
            'isClosed' => $deadline ? now()->greaterThanOrEqualTo($deadline) : false,
            'deadline' => $deadline,
            'aboutisCategories' => self::ABOUTIS_CATEGORIES,
        ]);
    }

    private function findMySubmission(Request $request): ?Soumission
    {
        $user = $request->user();

        return Soumission::where('user_id', $user->id)
            ->orWhere(function ($query) use ($user) {
                $query->whereNull('user_id')->where('email', $user->email);
            })
            ->latest('updated_at')
            ->latest('id')
            ->first();
    }

    private function submissionRules(Request $request, ?Soumission $soumission = null): array
    {
        $category = (string) $request->input('categorie', $soumission?->categorie);
        $required = $soumission ? 'nullable' : 'required';
        $existingFiles = $soumission ? $this->projectFilePaths($soumission) : [];
        $maxNewFiles = max(0, 5 - count(array_intersect(
            (array) $request->input('existing_fichiers', $existingFiles),
            $existingFiles
        )));
        $emailRule = Rule::unique('soumissions', 'email');
        if ($soumission) {
            $emailRule->ignore($soumission->id);
        }

        $rules = [
            'nomPrenom' => ['required', 'string', 'max:255'],
            'dateNaissance' => ['required', 'date', 'before:today'],
            'sexe' => ['required', Rule::in(['masculin', 'feminin'])],
            'etatCivil' => ['required', Rule::in(['celibataire', 'marie'])],
            'nationalite' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', $emailRule],
            'ville' => ['required', 'string', 'max:100'],
            'pays' => ['required', 'string', 'max:100'],
            'photo' => [$required, 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'secteur' => ['required', 'string', 'max:255'],
            'profession' => ['required', 'string', 'max:255'],
            'categorie' => ['required', 'string', 'max:255', Rule::in(Category::where('statut', 'Actif')->pluck('nom')->all())],
            'titreProjet' => ['required', 'string', 'max:255'],
            'lieuProjet' => ['required', 'string', 'max:255'],
            'dateDebut' => ['required', 'date'],
            'dateFin' => ['required', 'date', 'after_or_equal:dateDebut'],
            'impact' => ['nullable', 'string'],
            'beneficiaires' => ['nullable', 'string'],
            'resultats' => ['required', 'string'],
            'indicateurs' => ['nullable', 'string'],
            'presentation' => ['required', 'string'],
            'partenaires' => ['nullable', 'string'],
            'etapes' => ['nullable', 'string'],
            'fichiersProjet' => [$soumission ? 'nullable' : 'required', 'array', 'max:' . $maxNewFiles],
            'fichiersProjet.*' => ['file', 'max:10240', 'mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,png,jpg,jpeg'],
            'existing_fichiers' => ['nullable', 'array', 'max:5'],
            'existing_fichiers.*' => ['string'],
            'lienSiteWeb' => [in_array($category, self::ABOUTIS_CATEGORIES, true) ? 'required' : 'nullable', 'url', 'max:2048'],
            'lienVideoDemo' => [in_array($category, self::ABOUTIS_CATEGORIES, true) ? 'required' : 'nullable', 'url', 'max:2048'],
        ];

        if ($soumission) {
            $rules['photo'] = ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'];
        }

        return $rules;
    }

    private function storeProjectFiles(Request $request, array &$newFiles): array
    {
        $stored = [];
        foreach ($request->file('fichiersProjet', []) as $file) {
            $path = $file->store('fichiers_projets', 'public');
            $stored[] = $path;
            $newFiles[] = $path;
        }

        return $stored;
    }

    private function projectFilePaths(Soumission $soumission): array
    {
        return $soumission->fichierProjet
            ? array_filter(explode(',', $soumission->fichierProjet))
            : [];
    }

    private function assertSubmissionOpen(): void
    {
        $deadline = config('app.submission_deadline');
        abort_if($deadline && now()->greaterThanOrEqualTo($deadline), 403, 'Les candidatures sont closes.');
    }
}
