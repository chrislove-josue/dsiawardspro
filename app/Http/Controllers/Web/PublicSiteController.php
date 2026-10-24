<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Assistant;
use App\Models\CandidatureExpert;
use App\Models\categorie as Category;
use App\Models\Keynote;
use App\Models\nominee as Nominee;
use App\Models\Panel;
use App\Models\Parrainage;
use App\Models\Programme;
use App\Services\StatistiqueService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PublicSiteController extends Controller
{
    private const PAGES = [
        'appel-experts' => [
            'title' => 'Appel à experts',
            'eyebrow' => 'Rejoignez les échanges',
            'intro' => 'Candidatez comme panéliste ou modérateur et contribuez aux discussions sur l’innovation et la transformation numérique.',
        ],
        'candidature' => [
            'title' => 'Candidature DSI Awards 2026',
            'eyebrow' => 'Valorisez votre innovation',
            'intro' => 'Découvrez les catégories et les conditions de participation. La soumission complète de votre dossier se fait depuis votre espace candidat.',
        ],
        'categories' => [
            'title' => 'Catégories des DSI Awards',
            'eyebrow' => 'Les distinctions',
            'intro' => 'Découvrez les catégories ouvertes et les frais associés à chaque candidature.',
        ],
        'contact' => [
            'title' => 'Contactez-nous',
            'eyebrow' => 'Nous sommes à votre écoute',
            'intro' => 'Une question sur les DSI Awards ? Envoyez-nous un message et notre équipe vous répondra.',
        ],
        'dossier-presse' => [
            'title' => 'Dossier de presse',
            'eyebrow' => 'Presse & médias',
            'intro' => 'Retrouvez les ressources officielles, les informations sur l’événement et les éléments utiles aux médias.',
        ],
        'edition' => [
            'title' => 'Les éditions passées',
            'eyebrow' => 'Depuis la première édition',
            'intro' => 'Les DSI Awards célèbrent les initiatives numériques et les équipes qui transforment les organisations.',
        ],
        'keynotes' => [
            'title' => 'Keynotes DSI Awards 2026',
            'eyebrow' => 'Intervenants',
            'intro' => 'Découvrez les intervenants et leurs contributions au programme des DSI Awards.',
        ],
        'ma-candidature' => [
            'title' => 'Ma candidature',
            'eyebrow' => 'Espace candidat',
            'intro' => 'Connectez-vous pour consulter l’état de vos dossiers et les informations transmises au jury.',
        ],
        'modifier-candidature' => [
            'title' => 'Modifier ma candidature',
            'eyebrow' => 'Espace candidat',
            'intro' => 'Connectez-vous pour retrouver et mettre à jour les informations de votre dossier.',
        ],
        'panels' => [
            'title' => 'Panels',
            'eyebrow' => 'Échanges & expertise',
            'intro' => 'Explorez les panels proposés pour l’édition 2026 et les sujets au cœur des discussions.',
        ],
        'parrainage' => [
            'title' => 'Devenir partenaire',
            'eyebrow' => 'Parrainage',
            'intro' => 'Associez votre organisation aux DSI Awards. Laissez vos coordonnées pour être recontacté par notre équipe.',
        ],
        'partenaire' => [
            'title' => 'Nos partenaires',
            'eyebrow' => 'Ils nous accompagnent',
            'intro' => 'Les partenaires des DSI Awards contribuent à faire rayonner l’innovation numérique au Bénin.',
        ],
        'participer' => [
            'title' => 'Participer aux DSI Awards',
            'eyebrow' => 'Inscription',
            'intro' => 'Consultez les programmes disponibles et connectez-vous pour enregistrer votre participation.',
        ],
        'programme' => [
            'title' => 'Programme DSI Awards 2026',
            'eyebrow' => 'Le rendez-vous',
            'intro' => 'Consultez les formules et informations de participation disponibles pour l’édition 2026.',
        ],
        'soumissionner' => [
            'title' => 'Soumettre une candidature',
            'eyebrow' => 'DSI Awards 2026',
            'intro' => 'Préparez votre dossier puis connectez-vous ou créez un compte pour soumettre une candidature.',
        ],
        'test' => [
            'title' => 'Vérification du paiement',
            'eyebrow' => 'Espace de test',
            'intro' => 'Cette page de vérification ne déclenche aucun paiement. Les transactions sont réalisées depuis le parcours d’inscription.',
        ],
        'vote' => [
            'title' => 'Vote DSI Awards',
            'eyebrow' => 'Prix du public',
            'intro' => 'Découvrez les candidats nominés. Le vote est actuellement fermé.',
        ],
    ];

    public function show(string $slug): View
    {
        abort_unless(isset(self::PAGES[$slug]), 404);

        $data = self::PAGES[$slug];
        $data['slug'] = $slug;
        $data['categories'] = collect();
        $data['panels'] = collect();
        $data['keynotes'] = collect();
        $data['programmes'] = collect();
        $data['nominees'] = collect();

        if (in_array($slug, ['categories', 'candidature', 'soumissionner'], true)) {
            $data['categories'] = Category::where('statut', 'Actif')->orderBy('nom')->get();
        }

        if (in_array($slug, ['appel-experts', 'panels'], true)) {
            $data['panels'] = Panel::where('statut', 'actif')->orderBy('titre')->get();
        }

        if ($slug === 'keynotes') {
            $data['keynotes'] = Keynote::where('statut', 'valide')->orderBy('titre')->get();
        }

        if (in_array($slug, ['participer', 'programme'], true)) {
            $data['programmes'] = Programme::where('statut', '!=', 'Archivé')
                ->where(function ($query) {
                    $query->where('afficher_sur', 'Oui')->orWhereNull('afficher_sur');
                })
                ->orderBy('periode')
                ->get();
        }

        if ($slug === 'vote') {
            $data['nominees'] = Nominee::with(['soumission', 'categorie'])
                ->orderBy('code')
                ->get();
        }

        if ($slug === 'partenaire') {
            $data['sponsorLogos'] = collect(glob(public_path('images/sponsors/*')) ?: [])
                ->filter(fn (string $path) => is_file($path))
                ->map(fn (string $path) => basename($path));
        }

        return view('pages.public', $data);
    }

    public function storeParrainage(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nom' => ['required', 'string', 'max:100'],
            'prenom' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255'],
            'entreprise' => ['required', 'string', 'max:255'],
            'numero' => ['required', 'string', 'max:255'],
        ]);

        Parrainage::create($validated);

        return back()->with('status', 'Votre demande de partenariat a bien été envoyée.');
    }

    public function storeContact(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:255'],
            'subject' => ['required', 'string', 'max:180'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        $recipient = config('mail.from.address');
        if (!$recipient) {
            throw new \RuntimeException('Aucune adresse de réception des messages n’est configurée.');
        }

        Mail::raw(
            "Message de {$validated['name']} ({$validated['email']})\n\n{$validated['message']}",
            function ($mail) use ($recipient, $validated) {
                $mail->to($recipient)
                    ->replyTo($validated['email'], $validated['name'])
                    ->subject($validated['subject']);
            }
        );

        return back()->with('status', 'Votre message a bien été envoyé.');
    }

    public function storeExpertApplication(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'panel_id' => ['required', 'exists:panels,id'],
            'nom' => ['required', 'string', 'max:150'],
            'prenom' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:255', 'unique:candidatures_experts,email'],
            'telephone' => ['required', 'string', 'max:50'],
            'pays' => ['nullable', 'string', 'max:100'],
            'ville' => ['nullable', 'string', 'max:100'],
            'organisation' => ['nullable', 'string', 'max:180'],
            'fonction_actuelle' => ['nullable', 'string', 'max:180'],
            'domaine_expertise' => ['nullable', 'string', 'max:180'],
            'annees_experience' => ['nullable', 'integer', 'min:0', 'max:80'],
            'biographie' => ['nullable', 'string', 'max:5000'],
            'linkedin' => ['nullable', 'url', 'max:255'],
            'site_web' => ['nullable', 'url', 'max:255'],
            'role_souhaite' => ['required', 'in:paneliste,moderateur'],
            'motivation' => ['required', 'string', 'max:5000'],
            'photo' => ['required', 'image', 'max:2048'],
            'cv' => ['nullable', 'file', 'mimes:pdf', 'max:5120'],
        ]);

        $validated['photo_path'] = $request->file('photo')->store('photos', 'public');
        if ($request->hasFile('cv')) {
            $validated['cv_path'] = $request->file('cv')->store('cvs', 'public');
        }
        unset($validated['photo'], $validated['cv']);

        try {
            CandidatureExpert::create($validated);
        } catch (\Throwable $exception) {
            Storage::disk('public')->delete($validated['photo_path']);
            if (isset($validated['cv_path'])) {
                Storage::disk('public')->delete($validated['cv_path']);
            }

            throw $exception;
        }

        return back()->with('status', 'Votre candidature d’expert a bien été envoyée.');
    }

    public function storeKeynote(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'titre' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:sponsor,expert'],
            'organisateur' => ['nullable', 'string', 'max:255'],
            'nom_intervenant' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'biographie' => ['nullable', 'string', 'max:5000'],
            'probleme_aborde' => ['nullable', 'string', 'max:5000'],
            'solution_presentee' => ['nullable', 'string', 'max:5000'],
            'cas_utilisation' => ['nullable', 'string', 'max:5000'],
            'grands_points' => ['nullable', 'string', 'max:5000'],
            'duree' => ['nullable', 'integer', 'min:1', 'max:240'],
            'format' => ['nullable', 'string', 'max:100'],
            'photo' => ['nullable', 'image', 'max:2048'],
        ]);

        if ($request->hasFile('photo')) {
            $validated['photo_path'] = $request->file('photo')->store('photos', 'public');
        }
        unset($validated['photo']);
        $validated['statut'] = 'propose';

        try {
            Keynote::create($validated);
        } catch (\Throwable $exception) {
            if (isset($validated['photo_path'])) {
                Storage::disk('public')->delete($validated['photo_path']);
            }

            throw $exception;
        }

        return back()->with('status', 'Votre proposition de keynote a bien été envoyée.');
    }

    public function storeParticipation(Request $request): RedirectResponse
    {
        abort_unless($request->user(), 403);

        $validated = $request->validate([
            'profil' => ['required', 'in:Non membre,Membre,Sponsor'],
            'programme_ids' => ['required', 'array', 'min:1'],
            'programme_ids.*' => ['required', 'exists:programmes,id'],
            'formule' => ['nullable', 'string', 'max:100'],
            'nom_sponsor' => ['nullable', 'required_if:profil,Sponsor', 'string', 'max:100'],
        ]);

        $programmes = Programme::whereIn('id', $validated['programme_ids'])->get();
        $hasPaidProgramme = $programmes->contains(
            fn (Programme $programme) => (float) $programme->prix_solo > 0 || (float) $programme->prix_couple > 0
        );

        if ($validated['profil'] === 'Non membre' && $hasPaidProgramme) {
            return back()
                ->withErrors(['programme_ids' => 'Le paiement en ligne des programmes payants n’est pas disponible dans ce parcours.'])
                ->withInput();
        }

        DB::transaction(function () use ($request, $validated) {
            $user = $request->user();
            $participant = Assistant::create([
                'nom' => $user->name,
                'profil' => $validated['profil'],
                'nom_sponsor' => $validated['nom_sponsor'] ?? null,
                'email' => $user->email,
                'telephone' => $user->telephone,
                'edition' => now()->year,
                'formule' => $validated['formule'] ?? null,
                'user_id' => $user->id,
                'statut' => 'En attente',
            ]);
            $participant->programmes()->sync($validated['programme_ids']);

            $statistics = app(StatistiqueService::class);
            $statistics->incrementParticipants();
            $statistics->incrementGratuitOuPayant($participant->montant ?? 0);
        });

        return back()->with('status', 'Votre participation a bien été enregistrée.');
    }
}
