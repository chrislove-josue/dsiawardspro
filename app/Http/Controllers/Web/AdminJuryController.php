<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Controllers\SoumissionController as ApiSoumissionController;
use App\Mail\CandidatureRejetee;
use App\Mail\CandidatureSelectionnee;
use App\Mail\KeynoteRejetee;
use App\Mail\KeynoteSelectionnee;
use App\Mail\Rejection;
use App\Mail\Validation as ParticipantValidation;
use App\Models\Assistant;
use App\Models\CandidatureExpert;
use App\Models\categorie;
use App\Models\Keynote;
use App\Models\nominee;
use App\Models\Panel;
use App\Models\ParametreVote;
use App\Models\Parrainage;
use App\Models\Programme;
use App\Models\Soumission;
use App\Models\SoumissionFileRecoveryRequest;
use App\Models\SoumissionPrescreeningEvaluation;
use App\Models\Statistique;
use App\Models\User;
use App\Models\vote;
use App\Services\DsiAwards\ApplicationAnalyzer;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminJuryController extends Controller
{
    private const ADMIN_PAGES = [
        'candidatures-incompletes' => ['Gestion des candidatures', 'incomplete-submissions'],
        'dsi-awards-dashboard' => ['Analyse DSI Awards', 'dashboard'],
        'inventaires' => ['Inventaire des candidatures', 'submission-inventory'],
        'listevote' => ['Liste des votes', 'votes'],
        'membres' => ['Membres et jurés', 'users'],
        'nominer' => ['Liste nominés', 'nominees'],
        'parametre' => ['Paramétrage des votes', 'vote-settings'],
        'parrainage' => ['Demandes de parrainage', 'parrainages'],
        'participants' => ['Participants', 'participants'],
        'programme' => ['Les programmes', 'programmes'],
        'recuperation-fichiers' => ['Récupération des fichiers', 'recoveries'],
        'soumissions-completes' => ['Candidatures complètes', 'complete-submissions'],
        'soumissions-preselectionnees' => ['Évaluation', 'preselected-submissions'],
        'page' => ['Administration', 'dashboard'],
    ];

    private const JURY_PAGES = [
        'candidatures' => ['Candidatures d’experts', 'expert-applications'],
        'experts-reserves' => ['Experts réservés', 'reserved-experts'],
        'experts-valides' => ['Experts validés', 'valid-experts'],
        'keynotes' => ['Propositions de keynote', 'keynotes'],
        'keynotes-valides' => ['Keynotes validées', 'valid-keynotes'],
        'panels' => ['Panels', 'panels'],
        'parametre' => ['Paramètres du jury', 'jury-settings'],
        'page' => ['Espace jury', 'jury-dashboard'],
    ];

    public function adminDashboard(Request $request): View
    {
        $this->authorizeAdmin();

        return $this->renderPage(
            'Administration',
            'dashboard',
            $this->dashboardStats(),
            $this->dashboardViewData($request)
        );
    }

    public function adminPage(Request $request, string $page): View|RedirectResponse
    {
        $this->authorizeAdmin();
        abort_unless(isset(self::ADMIN_PAGES[$page]), 404);

        if ($page === 'categories') {
            return redirect()->route('admin.categories.index');
        }

        if ($page === 'participants') {
            $request->validate(['search' => ['nullable', 'string', 'max:150']]);
        }
        $viewData = [];
        if ($page === 'nominer') {
            $viewData['selectedSubmissionId'] = $request->validate([
                'soumission_id' => ['nullable', 'integer', 'exists:soumissions,id'],
            ])['soumission_id'] ?? null;
        }

        [$title, $resource] = self::ADMIN_PAGES[$page];

        return $this->renderPage(
            $title,
            $resource,
            $this->resourceRows($resource, $request),
            array_merge($viewData, $resource === 'dashboard' ? $this->dashboardViewData($request) : [])
        );
    }

    public function adminSynthesis(Request $request, string $page): View
    {
        $this->authorizeAdmin();
        abort_unless(in_array($page, ['soumissions-completes', 'soumissions-preselectionnees'], true), 404);
        $title = self::ADMIN_PAGES[$page][0];
        $query = Soumission::with(['evaluations.jury:id,name,email', 'prescreeningEvaluations.jury:id,name,email'])
            ->latest('id');
        if ($page === 'soumissions-preselectionnees') {
            $query->where('statut', 'Validé');
        } else {
            $this->requiredSubmissionFields($query);
        }

        $rows = $query->paginate(15)->withQueryString()->through(fn (Soumission $item) => [
            'id' => $item->id,
            'Candidat' => $item->nomPrenom,
            'Email' => $item->email,
            'Ville' => $item->ville,
            'Catégorie' => $item->categorie,
            'Projet' => $item->titreProjet,
            'Statut' => $item->statut,
            'Évaluations jury' => $item->evaluations->count(),
            'Présélections' => $item->prescreeningEvaluations->count(),
            'Dossier' => route('admin.submission.show', $item),
            'Synthèse' => route('admin.submission.synthesis', $item),
        ]);

        return $this->renderPage('Synthèse — '.$title, 'submission-synthesis', $rows);
    }

    public function submission(Soumission $soumission, bool $synthesis = false): View
    {
        $this->authorizeAdmin();
        $evaluationRelations = [];
        if (Schema::hasTable('soumission_evaluations')) {
            $evaluationRelations[] = 'evaluations.jury';
        }
        if (Schema::hasTable('soumission_prescreening_evaluations')) {
            $evaluationRelations[] = 'prescreeningEvaluations.jury';
        }
        $soumission->load($evaluationRelations);
        $storage = Storage::disk('public');
        $photoPath = $this->safeStoragePath($soumission->photo);
        $files = collect(explode(',', (string) $soumission->fichierProjet))
            ->map(fn (string $path, int $index) => [
                'index' => $index,
                'path' => $this->safeStoragePath($path),
            ])
            ->filter(fn (array $file) => $file['path'] !== '')
            ->map(fn (array $file) => [
                'index' => $file['index'],
                'name' => basename($file['path']),
                'available' => $storage->exists($file['path']),
                'openUrl' => route('admin.submission.files.show', ['soumission' => $soumission, 'fileIndex' => $file['index']]),
                'downloadUrl' => route('admin.submission.files.show', ['soumission' => $soumission, 'fileIndex' => $file['index'], 'download' => 1]),
            ])
            ->values();
        $analysis = Schema::hasTable('application_analyses') ? $soumission->latestAnalysis : null;
        $prescreeningEvaluations = Schema::hasTable('soumission_prescreening_evaluations')
            ? $soumission->prescreeningEvaluations
            : collect();
        $prescreeningEvaluation = $prescreeningEvaluations->firstWhere('jury_id', auth()->id());
        $projectLinks = collect([
            'Site web du projet' => $soumission->lienSiteWeb,
            'Vidéo de démonstration' => $soumission->lienVideoDemo,
        ])->filter(fn ($url) => is_string($url)
            && filter_var($url, FILTER_VALIDATE_URL)
            && in_array(parse_url($url, PHP_URL_SCHEME), ['http', 'https'], true));

        return view('admin.resources.detail', [
            'title' => $synthesis ? 'Synthèse de la candidature' : 'Dossier de candidature',
            'submission' => $soumission,
            'photoUrl' => $photoPath !== '' && $storage->exists($photoPath)
                ? route('admin.submission.photo.show', $soumission)
                : null,
            'files' => $files,
            'analysis' => $analysis,
            'prescreeningEvaluation' => $prescreeningEvaluation,
            'projectLinks' => $projectLinks,
            'evaluations' => $synthesis
                ? (Schema::hasTable('soumission_evaluations') ? $soumission->evaluations : collect())
                    ->concat($prescreeningEvaluations)
                : collect(),
            'backUrl' => route('admin.page', 'soumissions-completes'),
        ]);
    }

    public function analyzeSubmission(Soumission $soumission): RedirectResponse
    {
        $this->authorizeAdmin();

        if (! Schema::hasTable('application_analyses')) {
            return back()->with('warning', 'L’analyse automatique est indisponible : sa table de résultats n’existe pas.');
        }

        app(ApplicationAnalyzer::class)->analyze($soumission);

        return back()->with('status', 'Analyse automatique du dossier terminée.');
    }

    public function saveSubmissionPrescreening(Request $request, Soumission $soumission): RedirectResponse
    {
        $this->authorizeAdmin();

        abort_unless(Schema::hasTable('soumission_prescreening_evaluations'), 503, 'Le stockage des évaluations de présélection est indisponible.');

        $reviewValues = ['Conforme', 'Partiellement conforme', 'Non démontré', 'Non applicable'];
        $criteria = ['innovation', 'impact_potentiel', 'originalite', 'faisabilite', 'reproductibilite', 'preuves_materielles'];
        $rules = [
            'criteria_reviews' => ['nullable', 'array'],
            'decision' => ['nullable', 'in:A_retenir,A_discuter,Ne_pas_retenir'],
            'commentaire' => ['nullable', 'string', 'max:5000'],
        ];

        foreach ($criteria as $criterion) {
            $rules["criteria_reviews.$criterion.assessment"] = ['nullable', 'in:'.implode(',', $reviewValues)];
            $rules["criteria_reviews.$criterion.comment"] = ['nullable', 'string', 'max:2000'];
        }

        $validated = $request->validate($rules);
        SoumissionPrescreeningEvaluation::updateOrCreate(
            [
                'soumission_id' => $soumission->id,
                'jury_id' => auth()->id(),
            ],
            [
                'criteria_reviews' => $validated['criteria_reviews'] ?? null,
                'decision' => $validated['decision'] ?? null,
                'commentaire' => $validated['commentaire'] ?? null,
            ]
        );

        return back()->with('status', 'Votre étude individuelle de présélection a été enregistrée.');
    }

    public function submissionFile(Soumission $soumission, int $fileIndex, Request $request)
    {
        $this->authorizeAdmin();

        $paths = explode(',', (string) $soumission->fichierProjet);
        abort_unless(array_key_exists($fileIndex, $paths), 404);

        $path = $this->safeStoragePath($paths[$fileIndex]);
        $storage = Storage::disk('public');
        abort_unless($path !== '' && $storage->exists($path), 404);

        return $request->boolean('download')
            ? $storage->download($path, basename($path))
            : $storage->response($path, basename($path));
    }

    public function submissionPhoto(Soumission $soumission)
    {
        $this->authorizeAdmin();

        $path = $this->safeStoragePath($soumission->photo);
        $storage = Storage::disk('public');
        abort_unless($path !== '' && $storage->exists($path), 404);

        return $storage->response($path, basename($path));
    }

    public function juryDashboard(): View
    {
        $this->authorizeJury();
        $stats = [
            'Candidatures experts' => CandidatureExpert::count(),
            'Panels' => Panel::count(),
            'Keynotes' => Keynote::count(),
            'En attente' => CandidatureExpert::whereIn('statut', ['nouvelle', 'en_etude'])->count(),
        ];

        return $this->renderPage('Espace jury', 'jury-dashboard', $stats);
    }

    public function juryPage(string $page): View
    {
        $this->authorizeJury();
        abort_unless(isset(self::JURY_PAGES[$page]), 404);
        [$title, $resource] = self::JURY_PAGES[$page];

        return $this->renderPage($title, $resource, $this->resourceRows($resource));
    }

    public function evaluateExpert(Request $request, CandidatureExpert $candidature): RedirectResponse
    {
        $this->authorizeJury();
        $validated = $request->validate([
            'note_jury' => ['required', 'integer', 'min:0', 'max:30'],
            'commentaire_jury' => ['nullable', 'string', 'max:5000'],
            'statut' => ['nullable', 'in:selectionne,reserve,non_retenu'],
        ]);
        $previousStatus = $candidature->statut;
        $candidature->update($validated);
        $emailSent = true;
        if (($validated['statut'] ?? null) !== null && $validated['statut'] !== $previousStatus) {
            $emailSent = $this->notifyExpertDecision($candidature);
        }

        return back()->with(
            $emailSent ? 'status' : 'warning',
            $emailSent
                ? 'Évaluation enregistrée.'
                : 'Évaluation enregistrée, mais la notification par e-mail n’a pas pu être envoyée.'
        );
    }

    public function evaluateKeynote(Request $request, Keynote $keynote): RedirectResponse
    {
        $this->authorizeJury();
        $validated = $request->validate([
            'note_jury' => ['required', 'integer', 'min:0', 'max:20'],
            'commentaire_jury' => ['nullable', 'string', 'max:5000'],
            'statut' => ['nullable', 'in:valide,rejete'],
        ]);
        $previousStatus = $keynote->statut;
        $keynote->update($validated);
        $emailSent = true;
        if (($validated['statut'] ?? null) !== null && $validated['statut'] !== $previousStatus) {
            $emailSent = $this->notifyKeynoteDecision($keynote);
        }

        return back()->with(
            $emailSent ? 'status' : 'warning',
            $emailSent
                ? 'Évaluation enregistrée.'
                : 'Évaluation enregistrée, mais la notification par e-mail n’a pas pu être envoyée.'
        );
    }

    public function updateSubmissionStatus(Request $request, Soumission $soumission): RedirectResponse
    {
        $this->authorizeAdmin();
        $validated = $request->validate([
            'statut' => ['required', 'in:En attente,Validé,Refusé'],
        ]);
        $soumission->update($validated);

        return back()->with('status', 'Statut de candidature mis à jour.');
    }

    public function sendFileRecoveryRequest(Request $request, Soumission $soumission): RedirectResponse
    {
        $this->authorizeAdmin();
        $response = app(ApiSoumissionController::class)
            ->sendCompleteFileRecoveryRequest($request, $soumission->id);
        $message = $response->getData(true)['message'] ?? 'Impossible d’envoyer la demande de récupération.';

        return $response->getStatusCode() === 201
            ? back()->with('status', $message)
            : back()->withErrors(['recovery' => $message]);
    }

    public function storeAdminUser(Request $request): RedirectResponse
    {
        $this->authorizeAdmin();
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
        ]);
        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role_id' => '1',
            'statut' => 'Actif',
        ]);

        return back()->with('status', 'Compte administrateur créé.');
    }

    public function updateAdminUser(Request $request, User $user): RedirectResponse
    {
        $this->authorizeAdmin();
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'statut' => ['required', 'string', 'max:50'],
        ]);
        $user->update($validated);

        return back()->with('status', 'Compte utilisateur mis à jour.');
    }

    public function storeProgramme(Request $request): RedirectResponse
    {
        $this->authorizeAdmin();
        $validated = $request->validate($this->programmeRules());
        Programme::create($validated + [
            'afficher_sur' => 'Non',
            'user_id' => $request->user()->id,
        ]);

        return back()->with('status', 'Programme enregistré.');
    }

    public function updateProgramme(Request $request, Programme $programme): RedirectResponse
    {
        $this->authorizeAdmin();
        $validated = $request->validate($this->programmeRules());
        $programme->update($validated + ['user_id' => $request->user()->id]);

        return back()->with('status', 'Programme mis à jour.');
    }

    public function storeNominee(Request $request): RedirectResponse
    {
        $this->authorizeAdmin();
        $validated = $request->validate([
            'soumission_id' => ['required', 'integer', 'exists:soumissions,id'],
            'url_video' => ['nullable', 'url', 'max:2048'],
            'categorie_ids' => ['required', 'array', 'min:1'],
            'categorie_ids.*' => ['required', 'integer', 'exists:categories,id'],
        ]);
        $submission = Soumission::findOrFail($validated['soumission_id']);
        abort_unless($submission->statut === 'Validé', 422, 'La candidature doit être validée avant une nomination.');

        DB::transaction(function () use ($validated, $request) {
            foreach ($validated['categorie_ids'] as $categoryId) {
                nominee::updateOrCreate(
                    ['soumission_id' => $validated['soumission_id'], 'categorie_id' => $categoryId],
                    [
                        'code' => nominee::generateCode(),
                        'url_video' => $validated['url_video'] ?? null,
                        'user_id' => $request->user()->id,
                        'nombre_vote' => 0,
                    ]
                );
            }
        });

        return back()->with('status', 'Nomination créée ou mise à jour.');
    }

    public function deleteNominee(nominee $nominee): RedirectResponse
    {
        $this->authorizeAdmin();
        $nominee->delete();

        return back()->with('status', 'Nomination supprimée.');
    }

    public function saveVoteSettings(Request $request): RedirectResponse
    {
        $this->authorizeAdmin();
        $validated = $request->validate([
            'date_debut' => ['required', 'date'],
            'date_fin' => ['required', 'date', 'after:date_debut'],
            'statut' => ['required', 'in:Activé,Désactivé'],
        ]);
        ParametreVote::updateOrCreate(['id' => 1], $validated);

        return back()->with('status', 'Paramètres de vote enregistrés.');
    }

    public function decideParticipant(Request $request, Assistant $assistant): RedirectResponse
    {
        $this->authorizeAdmin();
        $validated = $request->validate([
            'decision' => ['required', 'in:Validé,Rejeté'],
            'reason' => ['required_if:decision,Rejeté', 'nullable', 'string', 'max:2000'],
        ]);
        $assistant->update(['statut' => $validated['decision']]);

        try {
            if ($validated['decision'] === 'Validé') {
                $titles = $assistant->programmes()->pluck('title')->implode(', ');
                Mail::to($assistant->email)->send(new ParticipantValidation([
                    'nom' => $assistant->nom,
                    'titres' => $titles,
                    'formule' => $assistant->formule,
                ]));
            } else {
                Mail::to($assistant->email)->send(new Rejection([
                    'nom' => $assistant->nom,
                    'reason' => $validated['reason'],
                ]));
            }
        } catch (\Throwable $exception) {
            Log::error('Échec de la notification après décision sur une participation.', [
                'assistant_id' => $assistant->id,
                'decision' => $validated['decision'],
                'error' => $exception->getMessage(),
            ]);

            return back()->with('warning', 'Décision enregistrée, mais la notification par e-mail a échoué.');
        }

        return back()->with('status', 'Décision enregistrée et participant notifié.');
    }

    private function renderPage(string $title, string $resource, array|LengthAwarePaginator $data, array $viewData = []): View
    {
        return view('admin.resources.index', array_merge([
            'title' => $title,
            'resource' => $resource,
            'data' => $data,
            'navigation' => self::ADMIN_PAGES,
            'juryNavigation' => self::JURY_PAGES,
            'categories' => $resource === 'nominees' ? categorie::orderBy('nom')->get() : collect(),
            'approvedSubmissions' => $resource === 'nominees'
                ? Soumission::where('statut', 'Validé')->orderBy('nomPrenom')->get(['id', 'nomPrenom', 'titreProjet'])
                : collect(),
            'selectedSubmission' => $resource === 'nominees' && ! empty($viewData['selectedSubmissionId'] ?? null)
                ? Soumission::find($viewData['selectedSubmissionId'])
                : null,
            'voteSettings' => $resource === 'vote-settings' ? ParametreVote::first() : null,
            'participantStats' => $resource === 'participants' ? $this->participantStats() : [],
        ], $viewData));
    }

    private function participantStats(): array
    {
        $stats = Schema::hasTable('statistiques')
            ? Statistique::query()->pluck('value', 'key')
            : collect();

        return [
            'Participants' => (int) ($stats['nombre_participant'] ?? Assistant::count()),
            'Total Montant' => number_format((float) ($stats['montant_total_participation'] ?? 0), 0, ',', ' ').' FCFA',
            'Inscriptions Gratuites' => (int) ($stats['inscription_gratuite'] ?? 0),
            'Inscriptions Payantes' => (int) ($stats['inscription_payante'] ?? 0),
        ];
    }

    private function programmeRules(): array
    {
        return [
            'periode' => ['required', 'string', 'max:255'],
            'title' => ['required', 'string', 'max:255'],
            'statut' => ['required', 'in:En cours,Effectué,A venir,Archivé'],
            'prix_solo' => ['nullable', 'numeric', 'min:0'],
            'prix_couple' => ['nullable', 'numeric', 'min:0'],
            'detail' => ['nullable', 'string'],
        ];
    }

    private function dashboardStats(): array
    {
        return [
            'Candidatures' => Soumission::count(),
            'Participants' => Assistant::count(),
            'Utilisateurs' => User::count(),
            'Catégories' => categorie::count(),
            'Programmes' => Programme::count(),
            'Votes' => vote::count(),
            'Panels' => Panel::count(),
            'Keynotes' => Keynote::count(),
        ];
    }

    private function dashboardViewData(Request $request): array
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:150'],
            'category' => ['nullable', 'string', 'max:255'],
        ]);
        $search = trim($validated['search'] ?? '');
        $category = trim($validated['category'] ?? '');

        $submissions = Soumission::query()
            ->when($category !== '', fn (Builder $query) => $query->where('categorie', $category))
            ->when($search !== '', fn (Builder $query) => $query->where(function (Builder $query) use ($search) {
                $query->where('nomPrenom', 'like', '%'.$search.'%')
                    ->orWhere('email', 'like', '%'.$search.'%');
            }))
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return [
            'submissionCount' => Soumission::count(),
            'validatedCount' => Soumission::where('statut', 'Validé')->count(),
            'rejectedCount' => Soumission::whereIn('statut', ['Refusé', 'Rejeté'])->count(),
            'submissionCategories' => Soumission::query()
                ->whereNotNull('categorie')
                ->where('categorie', '!=', '')
                ->distinct()
                ->orderBy('categorie')
                ->pluck('categorie'),
            'dashboardSubmissions' => $submissions,
            'selectedCategory' => $category,
            'submissionSearch' => $search,
        ];
    }

    private function resourceRows(string $resource, ?Request $request = null): array|LengthAwarePaginator
    {
        return match ($resource) {
            'dashboard' => $this->dashboardStats(),
            'jury-dashboard' => [
                'Candidatures experts' => CandidatureExpert::count(),
                'Panels' => Panel::count(),
                'Keynotes' => Keynote::count(),
                'En attente' => CandidatureExpert::whereIn('statut', ['nouvelle', 'en_etude'])->count(),
            ],
            'soumissions' => $this->paginateRows(Soumission::latest(), fn (Soumission $item) => [
                'id' => $item->id,
                'Candidat' => $item->nomPrenom,
                'Email' => $item->email,
                'Catégorie' => $item->categorie,
                'Projet' => $item->titreProjet,
                'Statut' => $item->statut,
                'Soumise le' => $item->created_at?->format('d/m/Y'),
                'Dossier' => route('admin.submission.show', $item),
                'Synthèse' => route('admin.submission.synthesis', $item),
            ]),
            'incomplete-submissions' => $this->incompleteSubmissions($request),
            'complete-submissions' => $this->completeSubmissions($request),
            'preselected-submissions' => $this->preselectedSubmissions(),
            'submission-inventory' => $this->submissionInventory($request),
            'participants' => $this->paginateRows(Assistant::query()
                ->when(trim((string) ($request?->query('search') ?? '')) !== '', function (Builder $query) use ($request) {
                    $search = trim((string) $request->query('search'));
                    $query->where(function (Builder $query) use ($search) {
                        $query->where('nom', 'like', '%'.$search.'%')
                            ->orWhere('email', 'like', '%'.$search.'%');
                    });
                })
                ->latest(), fn (Assistant $item) => [
                    'id' => $item->id,
                    'Type' => $item->payment_id ? 'Payant' : 'Gratuit',
                    'Participant' => $item->nom.' · '.$item->email,
                    'Profil' => $item->profil.($item->nom_sponsor ? ' · '.$item->nom_sponsor : ''),
                    'Statut' => $item->statut,
                    'Date d’inscription' => $item->created_at?->format('d/m/Y'),
                ]),
            'users' => $this->paginateRows(User::latest(), fn (User $item) => [
                'id' => $item->id,
                'Nom' => $item->name,
                'Email' => $item->email,
                'Téléphone' => $item->telephone,
                'Rôle' => DB::table('roles')->where('id', $item->role_id)->value('libelle') ?? $item->role_id,
                'Statut' => $item->statut,
            ]),
            'nominees' => $this->paginateRows(nominee::with(['soumission:id,nomPrenom,titreProjet', 'categorie:id,nom'])
                ->latest(), fn (nominee $item) => [
                    'id' => $item->id,
                    'Code' => $item->code,
                    'Candidat' => $item->soumission?->nomPrenom,
                    'Projet' => $item->soumission?->titreProjet,
                    'Catégorie' => $item->categorie?->nom,
                    'Votes' => $item->nombre_vote,
                ]),
            'votes' => $this->paginateRows(vote::with('nominee:id,code')->latest(), fn (vote $item) => [
                'id' => $item->id,
                'Nomination' => $item->nominee?->code,
                'Type' => $item->type,
                'Nombre' => $item->nombre,
                'Montant' => $item->montant,
                'Statut' => $item->statut,
                'Date' => $item->created_at?->format('d/m/Y H:i'),
            ]),
            'programmes' => $this->paginateRows(Programme::latest(), fn (Programme $item) => [
                'id' => $item->id,
                'Titre' => $item->title,
                'Période' => $item->periode,
                'Statut' => $item->statut,
                'Prix solo' => $item->prix_solo,
                'Prix couple' => $item->prix_couple,
                'Affiché sur' => $item->afficher_sur,
            ]),
            'parrainages' => $this->paginateRows(Parrainage::latest(), fn (Parrainage $item) => [
                'id' => $item->id,
                'Nom' => trim(($item->prenom ?? '').' '.($item->nom ?? '')),
                'Email' => $item->email,
                'Entreprise' => $item->entreprise,
                'Téléphone' => $item->numero,
                'Date' => $item->created_at?->format('d/m/Y'),
            ]),
            'expert-applications' => $this->paginateRows(CandidatureExpert::with('panel:id,titre')
                ->latest('id'), fn (CandidatureExpert $item) => [
                    'id' => $item->id,
                    'Nom' => trim(($item->prenom ?? '').' '.($item->nom ?? '')),
                    'Email' => $item->email,
                    'Organisation' => $item->organisation,
                    'Expertise' => $item->domaine_expertise,
                    'Rôle souhaité' => $item->role_souhaite,
                    'Panel' => $item->panel?->titre,
                    'Statut' => $item->statut,
                    'Note jury' => $item->note_jury,
                    'Commentaire jury' => $item->commentaire_jury,
                ], 10),
            'reserved-experts' => $this->expertRows('reserve'),
            'valid-experts' => $this->expertRows('selectionne'),
            'keynotes' => $this->paginateRows(Keynote::latest(), fn (Keynote $item) => [
                'id' => $item->id,
                'Titre' => $item->titre,
                'Intervenant' => $item->nom_intervenant,
                'Email' => $item->email,
                'Type' => $item->type,
                'Format' => $item->format,
                'Statut' => $item->statut,
                'Note jury' => $item->note_jury,
                'Commentaire jury' => $item->commentaire_jury,
            ]),
            'valid-keynotes' => $this->paginateRows(Keynote::where('statut', 'valide')->latest(), fn (Keynote $item) => [
                'id' => $item->id,
                'Titre' => $item->titre,
                'Intervenant' => $item->nom_intervenant,
                'Email' => $item->email,
                'Type' => $item->type,
                'Format' => $item->format,
                'Statut' => $item->statut,
                'Note jury' => $item->note_jury,
                'Commentaire jury' => $item->commentaire_jury,
            ]),
            'panels' => $this->paginateRows(Panel::latest(), fn (Panel $item) => [
                'id' => $item->id,
                'Titre' => $item->titre,
                'Objectif' => $item->objectif,
                'Statut' => $item->statut,
            ]),
            'recoveries' => $this->paginateRows(SoumissionFileRecoveryRequest::with('soumission:id,nomPrenom,email,titreProjet')
                ->latest(), fn (SoumissionFileRecoveryRequest $item) => [
                    'id' => $item->id,
                    'Candidat' => $item->soumission?->nomPrenom,
                    'Email' => $item->soumission?->email,
                    'Projet' => $item->soumission?->titreProjet,
                    'Fichiers' => collect($item->requested_files)->pluck('name')->implode(', '),
                    'Statut' => $item->status,
                    'Expire le' => $item->expires_at?->format('d/m/Y H:i'),
                ]),
            'vote-settings' => $this->paginateRows(DB::table('parametre_votes')->orderByDesc('id'), fn ($item) => [
                'id' => $item->id,
                'Début' => $item->date_debut,
                'Fin' => $item->date_fin,
                'Statut' => $item->statut,
            ]),
            'jury-settings' => [
                'Juré connecté' => auth()->user()->name,
                'Adresse e-mail' => auth()->user()->email,
            ],
            default => [],
        };
    }

    private function expertRows(string $status): LengthAwarePaginator
    {
        return $this->paginateRows(
            CandidatureExpert::with('panel:id,titre')->where('statut', $status)->latest(),
            fn (CandidatureExpert $item) => [
                'id' => $item->id,
                'Nom' => trim(($item->prenom ?? '').' '.($item->nom ?? '')),
                'Email' => $item->email,
                'Organisation' => $item->organisation,
                'Expertise' => $item->domaine_expertise,
                'Rôle souhaité' => $item->role_souhaite,
                'Panel' => $item->panel?->titre,
                'Statut' => $item->statut,
                'Note jury' => $item->note_jury,
                'Commentaire jury' => $item->commentaire_jury,
            ]
        );
    }

    private function notifyExpertDecision(CandidatureExpert $candidature): bool
    {
        $data = [
            'prenom' => $candidature->prenom,
            'nom' => $candidature->nom,
            'email' => $candidature->email,
            'panel_titre' => $candidature->panel?->titre ?? 'Panel inconnu',
            'panel_numero' => 1,
            'role_souhaite' => $candidature->role_souhaite,
        ];

        try {
            if ($candidature->statut === 'selectionne') {
                Mail::to($candidature->email)->send(new CandidatureSelectionnee($data));
            } elseif ($candidature->statut === 'non_retenu') {
                Mail::to($candidature->email)->send(new CandidatureRejetee($data));
            }
        } catch (\Throwable $exception) {
            Log::error('Échec de la notification de décision jury pour la candidature expert.', [
                'candidature_id' => $candidature->id,
                'error' => $exception->getMessage(),
            ]);

            return false;
        }

        return true;
    }

    private function notifyKeynoteDecision(Keynote $keynote): bool
    {
        $data = [
            'titre' => $keynote->titre,
            'type' => $keynote->type,
            'organisateur' => $keynote->organisateur,
            'nom_intervenant' => $keynote->nom_intervenant,
        ];

        try {
            if ($keynote->statut === 'valide') {
                Mail::to($keynote->email ?? 'contact@dsiawards.bj')->send(new KeynoteSelectionnee($data));
            } elseif ($keynote->statut === 'rejete') {
                Mail::to($keynote->email ?? 'contact@dsiawards.bj')->send(new KeynoteRejetee($data));
            }
        } catch (\Throwable $exception) {
            Log::error('Échec de la notification de décision jury pour la keynote.', [
                'keynote_id' => $keynote->id,
                'error' => $exception->getMessage(),
            ]);

            return false;
        }

        return true;
    }

    private function incompleteSubmissions(?Request $request): LengthAwarePaginator
    {
        $aboutis = $this->aboutisCategories();
        $query = Soumission::query()
            ->whereIn('categorie', $aboutis)
            ->where(function ($query) {
                $query->whereNull('lienSiteWeb')->orWhere('lienSiteWeb', '')
                    ->orWhereNull('lienVideoDemo')->orWhere('lienVideoDemo', '');
            });

        if ($request?->filled('categorie')) {
            $query->where('categorie', $request->input('categorie'));
        }

        return $this->submissionListRows($query->latest('id')->paginate(15)->withQueryString());
    }

    private function completeSubmissions(?Request $request): LengthAwarePaginator
    {
        $query = $this->requiredSubmissionFields(Soumission::query())
            ->where(function ($query) {
                $query->whereNotIn('categorie', $this->aboutisCategories())
                    ->orWhere(function ($query) {
                        $query->whereNotNull('lienSiteWeb')->where('lienSiteWeb', '<>')
                            ->whereNotNull('lienVideoDemo')->where('lienVideoDemo', '<>');
                    });
            });

        if ($request?->filled('categorie')) {
            $query->where('categorie', $request->input('categorie'));
        }
        if ($request?->filled('statut')) {
            $query->where('statut', $request->input('statut'));
        }

        $storage = Storage::disk('public');
        $submissions = $query->latest('id')->get()->filter(function (Soumission $submission) use ($storage) {
            $photo = $this->safeStoragePath($submission->photo);
            $files = array_filter(array_map(
                fn ($path) => $this->safeStoragePath($path),
                explode(',', (string) $submission->fichierProjet)
            ));

            return $photo !== '' && $storage->exists($photo)
                && count($files) > 0
                && collect($files)->every(fn ($path) => $storage->exists($path));
        })->values();

        return $this->submissionListRows($this->paginateCollection($submissions, $request));
    }

    private function preselectedSubmissions(): LengthAwarePaginator
    {
        return $this->submissionListRows(
            Soumission::where('statut', 'Validé')
                ->orderBy('categorie')
                ->orderBy('nomPrenom')
                ->paginate(15)
                ->withQueryString()
        );
    }

    private function submissionInventory(?Request $request): LengthAwarePaginator
    {
        $storage = Storage::disk('public');

        $rows = $this->requiredSubmissionFields(Soumission::query())->latest('id')->get()
            ->flatMap(function (Soumission $submission) use ($storage) {
                $files = array_filter(array_merge(
                    [['type' => 'photo', 'path' => $submission->photo]],
                    array_map(fn ($path) => ['type' => 'project', 'path' => $path], explode(',', (string) $submission->fichierProjet))
                ));

                return collect($files)->map(function (array $file) use ($submission, $storage) {
                    $path = $this->safeStoragePath($file['path']);

                    return [
                        'id' => $submission->id,
                        'Candidat' => $submission->nomPrenom,
                        'Email' => $submission->email,
                        'Projet' => $submission->titreProjet,
                        'Type de fichier' => $file['type'] === 'photo' ? 'Photo' : 'Fichier projet',
                        'Fichier' => basename($path),
                        'Présent' => $path !== '' && $storage->exists($path) ? 'Oui' : 'Non',
                        'recovery_type' => $file['type'],
                        'recovery_path' => $path,
                    ];
                });
            })
            ->values();

        return $this->paginateCollection($rows, $request);
    }

    private function submissionListRows(iterable $submissions): array|LengthAwarePaginator
    {
        $map = fn (Soumission $item) => [
            'id' => $item->id,
            'Candidat' => $item->nomPrenom,
            'Email' => $item->email,
            'Ville' => $item->ville,
            'Catégorie' => $item->categorie,
            'Projet' => $item->titreProjet,
            'Statut' => $item->statut,
            'Soumise le' => $item->created_at?->format('d/m/Y'),
            'Dossier' => route('admin.submission.show', $item),
            'Synthèse' => route('admin.submission.synthesis', $item),
        ];

        if ($submissions instanceof LengthAwarePaginator) {
            return $submissions->through($map);
        }

        return collect($submissions)->map($map)->all();
    }

    private function paginateRows(Builder|QueryBuilder $query, callable $map, int $perPage = 15): LengthAwarePaginator
    {
        return $query->paginate($perPage)->withQueryString()->through($map);
    }

    private function paginateCollection(iterable $items, ?Request $request): LengthAwarePaginator
    {
        $items = collect($items)->values();
        $perPage = 15;
        $page = LengthAwarePaginator::resolveCurrentPage('page');

        return (new LengthAwarePaginator(
            $items->forPage($page, $perPage)->values(),
            $items->count(),
            $perPage,
            $page,
            [
                'path' => LengthAwarePaginator::resolveCurrentPath(),
                'pageName' => 'page',
            ]
        ))->appends($request?->query() ?? []);
    }

    private function requiredSubmissionFields(Builder $query): Builder
    {
        foreach ([
            'nomPrenom', 'dateNaissance', 'sexe', 'etatCivil', 'nationalite', 'email',
            'ville', 'pays', 'photo', 'secteur', 'profession', 'categorie', 'titreProjet',
            'lieuProjet', 'dateDebut', 'dateFin', 'resultats', 'presentation', 'fichierProjet',
        ] as $field) {
            $query->whereNotNull($field)->where($field, '<>', '');
        }

        return $query;
    }

    private function aboutisCategories(): array
    {
        return [
            'DSI Innovant',
            'Administration Territoriale Intelligente',
            'Cybersécurité des Territoires',
            'Inclusion Numérique et Accès Équitable aux Services',
            'ESN et Innovation Numérique pour les Communes et Collectivités',
            'Leadership Féminin et Inclusion Numérique',
            'Production de Contenu Numérique',
        ];
    }

    private function safeStoragePath(?string $path): string
    {
        $normalized = ltrim(str_replace('\\', '/', trim((string) $path)), '/');
        $segments = explode('/', $normalized);

        return $normalized !== ''
            && ! in_array('..', $segments, true)
            && ! in_array('.', $segments, true)
            && ! str_contains($normalized, "\0")
                ? $normalized
                : '';
    }

    private function authorizeAdmin(): void
    {
        $role = DB::table('roles')->where('id', auth()->user()->role_id)->value('libelle');
        abort_unless((string) auth()->user()->role_id === '1' || strtolower((string) $role) === 'admin', 403);
    }

    private function authorizeJury(): void
    {
        $role = DB::table('roles')->where('id', auth()->user()->role_id)->value('libelle');
        abort_unless(
            in_array((string) auth()->user()->role_id, ['1', '3'], true)
                || in_array(strtolower((string) $role), ['admin', 'jury'], true),
            403
        );
    }
}
