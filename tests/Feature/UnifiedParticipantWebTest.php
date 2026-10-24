<?php

namespace Tests\Feature;

use App\Mail\SoumissionConfirmee;
use App\Mail\CandidatureSelectionnee;
use App\Mail\Validation as ParticipantValidation;
use App\Mail\SoumissionFileRecovery;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class UnifiedParticipantWebTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config(['app.key' => 'base64:' . base64_encode(str_repeat('p', 32))]);
        config(['app.submission_deadline' => now()->addDays(30)->toDateTimeString()]);

        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('telephone')->nullable();
            $table->string('statut')->nullable();
            $table->string('role_id')->nullable();
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();
        });
        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('libelle');
            $table->timestamps();
        });
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->decimal('prix')->nullable();
            $table->string('statut');
            $table->timestamps();
        });
        Schema::create('soumissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable();
            $table->string('nomPrenom');
            $table->date('dateNaissance');
            $table->string('sexe');
            $table->string('etatCivil');
            $table->string('nationalite');
            $table->string('email')->unique();
            $table->string('ville');
            $table->string('pays');
            $table->string('photo');
            $table->string('secteur');
            $table->string('profession');
            $table->string('categorie');
            $table->string('titreProjet');
            $table->string('lieuProjet');
            $table->date('dateDebut');
            $table->date('dateFin');
            $table->text('impact')->nullable();
            $table->text('beneficiaires')->nullable();
            $table->text('resultats');
            $table->text('indicateurs')->nullable();
            $table->text('presentation')->nullable();
            $table->text('partenaires')->nullable();
            $table->text('etapes')->nullable();
            $table->string('fichierProjet')->nullable();
            $table->string('lienSiteWeb', 2048)->nullable();
            $table->string('lienVideoDemo', 2048)->nullable();
            $table->string('nomination_decision')->nullable();
            $table->string('statut')->default('En attente');
            $table->timestamps();
        });
        Schema::create('programmes', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('periode')->nullable();
            $table->string('statut')->nullable();
            $table->decimal('prix_solo')->nullable();
            $table->decimal('prix_couple')->nullable();
            $table->text('detail')->nullable();
            $table->string('afficher_sur')->nullable();
            $table->foreignId('user_id')->nullable();
            $table->timestamps();
        });
        Schema::create('assistants', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->string('profil');
            $table->string('nom_sponsor')->nullable();
            $table->string('email');
            $table->string('telephone')->nullable();
            $table->string('edition')->nullable();
            $table->string('formule')->nullable();
            $table->unsignedBigInteger('payment_id')->nullable();
            $table->foreignId('user_id');
            $table->string('statut');
            $table->timestamps();
        });
        Schema::create('assistant_programmes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('assistant_id');
            $table->foreignId('programme_id');
            $table->timestamps();
        });
        Schema::create('panels', function (Blueprint $table) {
            $table->id();
            $table->string('titre')->nullable();
            $table->timestamps();
        });
        Schema::create('candidatures_experts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('panel_id')->nullable();
            $table->string('nom')->nullable();
            $table->string('prenom')->nullable();
            $table->string('email')->nullable();
            $table->string('organisation')->nullable();
            $table->string('domaine_expertise')->nullable();
            $table->string('role_souhaite')->nullable();
            $table->string('statut')->nullable();
            $table->decimal('note_jury')->nullable();
            $table->text('commentaire_jury')->nullable();
            $table->timestamps();
        });
        Schema::create('keynotes', function (Blueprint $table) {
            $table->id();
            $table->string('titre')->nullable();
            $table->string('type')->nullable();
            $table->string('nom_intervenant')->nullable();
            $table->string('email')->nullable();
            $table->string('format')->nullable();
            $table->string('statut')->nullable();
            $table->decimal('note_jury')->nullable();
            $table->text('commentaire_jury')->nullable();
            $table->timestamps();
        });
        Schema::create('nominees', function (Blueprint $table) {
            $table->id();
            $table->string('code')->nullable();
            $table->foreignId('soumission_id');
            $table->foreignId('categorie_id');
            $table->string('url_video')->nullable();
            $table->foreignId('user_id')->nullable();
            $table->integer('nombre_vote')->default(0);
            $table->timestamps();
        });
        Schema::create('votes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('nominee_id')->nullable();
            $table->string('type')->nullable();
            $table->integer('nombre')->nullable();
            $table->string('statut')->nullable();
            $table->decimal('montant')->nullable();
            $table->timestamps();
        });
        Schema::create('parametre_votes', function (Blueprint $table) {
            $table->id();
            $table->dateTime('date_debut')->nullable();
            $table->dateTime('date_fin')->nullable();
            $table->string('statut')->nullable();
            $table->timestamps();
        });
        Schema::create('soumission_file_recovery_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('soumission_id');
            $table->string('token_hash');
            $table->json('requested_files');
            $table->string('status');
            $table->dateTime('expires_at');
            $table->dateTime('sent_at')->nullable();
            $table->dateTime('completed_at')->nullable();
            $table->timestamps();
        });
    }

    public function test_participant_dashboard_profile_and_submission_form_render_from_session(): void
    {
        $user = $this->participant();
        $this->actingAs($user)
            ->get(route('participant.dashboard'))
            ->assertOk()
            ->assertSee('Bienvenue Participant');

        $this->actingAs($user)
            ->get(route('participant.profile'))
            ->assertOk()
            ->assertSee('Mes informations');

        $this->actingAs($user)
            ->get(route('participant.submission.create'))
            ->assertOk()
            ->assertSee('Soumettre ma candidature')
            ->assertSee('Présentation détaillée');
    }

    public function test_participant_can_submit_a_complete_project_and_receive_confirmation(): void
    {
        Mail::fake();
        Storage::fake('public');
        $user = $this->participant();
        \App\Models\categorie::create(['nom' => 'Innovation numérique', 'prix' => 0, 'statut' => 'Actif']);

        $this->actingAs($user)
            ->post(route('participant.submission.store'), $this->submissionData($user))
            ->assertRedirect(route('participant.submission.show'));

        $this->assertDatabaseHas('soumissions', [
            'user_id' => $user->id,
            'email' => $user->email,
            'titreProjet' => 'Projet numérique',
            'statut' => 'En attente',
        ]);
        Mail::assertSent(SoumissionConfirmee::class, fn (SoumissionConfirmee $mail) => $mail->hasTo($user->email));
        $this->actingAs($user)->get(route('participant.submission.show'))
            ->assertOk()
            ->assertSee('Projet numérique');
    }

    public function test_participant_cannot_view_another_users_submission(): void
    {
        $owner = $this->participant('owner@example.com');
        $other = $this->participant('other@example.com');
        $submission = \App\Models\Soumission::create($this->submissionRecord($owner));

        $this->actingAs($other)->get(route('participant.submission.show'))
            ->assertRedirect(route('participant.submission.create'));

        $this->actingAs($other)->get(route('participant.submission.edit'))
            ->assertNotFound();

        $this->assertDatabaseHas('soumissions', ['id' => $submission->id, 'user_id' => $owner->id]);
    }

    public function test_participant_can_update_only_their_profile(): void
    {
        $user = $this->participant();

        $this->actingAs($user)
            ->put(route('participant.profile.update'), [
                'name' => 'Updated Participant',
                'telephone' => '+22990000000',
            ])
            ->assertRedirect()
            ->assertSessionHas('status');

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Updated Participant',
            'telephone' => '+22990000000',
        ]);
    }

    public function test_admin_can_open_migrated_management_pages_and_update_submission_status(): void
    {
        $admin = $this->participant('admin@example.com');
        $admin->update(['role_id' => '1']);
        $submission = \App\Models\Soumission::create($this->submissionRecord($admin));
        Schema::create('soumission_prescreening_evaluations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('soumission_id');
            $table->unsignedBigInteger('jury_id');
            $table->json('criteria_reviews')->nullable();
            $table->string('decision')->nullable();
            $table->text('commentaire')->nullable();
            $table->timestamps();
            $table->unique(['soumission_id', 'jury_id']);
        });
        Schema::create('application_analyses', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('soumission_id');
            foreach ([
                'project_score', 'document_quality_score', 'category_alignment_score', 'coherence_score',
                'impact_score', 'innovation_score', 'feasibility_score', 'evidence_score',
                'originality_score', 'reproducibility_score',
            ] as $column) {
                $table->integer($column)->default(0);
            }
            $table->string('status')->default('pending');
            $table->boolean('eligible_for_jury_review')->default(false);
            $table->boolean('category_requirements_met')->default(false);
            $table->boolean('critical_inconsistency')->default(false);
            foreach (['strengths', 'weaknesses', 'inconsistencies', 'category_analysis', 'recommendations', 'analysis_data'] as $column) {
                $table->json($column)->nullable();
            }
            $table->string('analysis_version')->default('2026.1');
            $table->timestamps();
        });
        \Illuminate\Support\Facades\Storage::fake('public');
        \Illuminate\Support\Facades\Storage::disk('public')->put('fichiers_projets/owner.pdf', 'PDF');
        \Illuminate\Support\Facades\Storage::disk('public')->put('photos/owner.png', 'photo');

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Tableau de bord Admin')
            ->assertSee('Soumissions reçues')
            ->assertSee('Projets validés')
            ->assertSee('Liste des soumissions reçues')
            ->assertSee('Participant Example')
            ->assertSee('Voir la soumission')
            ->assertSee('Nominer')
            ->assertSee('admin/nominer?soumission_id=' . $submission->id);

        $this->actingAs($admin)
            ->get(route('admin.dashboard', ['category' => 'Innovation numérique', 'search' => 'Participant']))
            ->assertOk()
            ->assertSee('Participant Example')
            ->assertSee('Innovation numérique');

        $this->actingAs($admin)
            ->get(route('admin.page', 'dsi-awards-dashboard'))
            ->assertOk()
            ->assertSee('Analyse DSI Awards')
            ->assertSee('Liste des soumissions reçues');

        $this->actingAs($admin)
            ->get(route('admin.page', 'membres'))
            ->assertOk()
            ->assertSee('Membres et jurés')
            ->assertSee('class="admin-nav-icon"', false)
            ->assertSee('aria-hidden="true" focusable="false"', false)
            ->assertSee('admin@example.com');

        $this->actingAs($admin)
            ->get(route('admin.submission.show', $submission))
            ->assertOk()
            ->assertSee('Soumission N° ' . $submission->id)
            ->assertSee('Analyse automatique du dossier')
            ->assertSee('Étude individuelle de présélection')
            ->assertSee('Informations personnelles')
            ->assertSee('Détails du projet')
            ->assertSee('Ouvrir')
            ->assertSee('Télécharger')
            ->assertDontSee('nomPrenom');

        $this->actingAs($admin)
            ->get(route('admin.page', ['page' => 'nominer', 'soumission_id' => $submission->id]))
            ->assertOk()
            ->assertSee('Cette candidature doit être validée avant de pouvoir être nominée.')
            ->assertSee('Ouvrir le dossier');

        $submission->update(['statut' => 'Validé']);
        $this->actingAs($admin)
            ->get(route('admin.page', ['page' => 'nominer', 'soumission_id' => $submission->id]))
            ->assertOk()
            ->assertSee('value="' . $submission->id . '" selected', false);

        $submission->update(['statut' => 'En attente']);
        $this->actingAs($admin)
            ->get(route('admin.submission.files.show', ['soumission' => $submission, 'fileIndex' => 0]))
            ->assertOk();

        $this->actingAs($admin)
            ->get(route('admin.submission.photo.show', $submission))
            ->assertOk();

        $this->actingAs($admin)
            ->put(route('admin.submission.prescreening', $submission), [
                'criteria_reviews' => [
                    'innovation' => ['assessment' => 'Conforme', 'comment' => 'Approche différenciante'],
                ],
                'decision' => 'A_retenir',
                'commentaire' => 'Dossier à retenir',
            ])
            ->assertRedirect()
            ->assertSessionHas('status');
        $evaluation = \App\Models\SoumissionPrescreeningEvaluation::query()->firstOrFail();
        $this->assertSame('Conforme', data_get($evaluation->criteria_reviews, 'innovation.assessment'));
        $this->assertSame('A_retenir', $evaluation->decision);

        $this->actingAs($admin)
            ->post(route('admin.submission.analyze', $submission))
            ->assertRedirect()
            ->assertSessionHas('status');
        $this->assertDatabaseHas('application_analyses', ['soumission_id' => $submission->id]);

        $this->actingAs($admin)
            ->put(route('admin.submission.status', $submission), ['statut' => 'Validé'])
            ->assertRedirect()
            ->assertSessionHas('status');

        $this->assertDatabaseHas('soumissions', ['id' => $submission->id, 'statut' => 'Validé']);

        $this->actingAs($admin)
            ->post(route('admin.members.store'), [
                'name' => 'New Admin',
                'email' => 'new-admin@example.com',
                'password' => 'secure-pass-123',
            ])
            ->assertRedirect()
            ->assertSessionHas('status');
        $this->assertDatabaseHas('users', ['name' => 'New Admin', 'email' => 'new-admin@example.com', 'role_id' => '1']);

        $this->actingAs($admin)
            ->post(route('admin.programmes.store'), [
                'title' => 'Cérémonie de remise',
                'periode' => '30 juillet 2026',
                'statut' => 'A venir',
                'prix_solo' => 10000,
            ])
            ->assertRedirect()
            ->assertSessionHas('status');
        $this->assertDatabaseHas('programmes', ['title' => 'Cérémonie de remise', 'user_id' => $admin->id]);
        $this->actingAs($admin)
            ->get(route('admin.page', 'programme'))
            ->assertOk()
            ->assertSee('Cérémonie de remise');
    }

    public function test_admin_can_nominate_a_validated_submission_and_set_voting_dates(): void
    {
        $admin = $this->participant('admin-nomination@example.com');
        $admin->update(['role_id' => '1']);
        $category = \App\Models\categorie::create([
            'nom' => 'Innovation',
            'prix' => 0,
            'statut' => 'Actif',
        ]);
        $submission = \App\Models\Soumission::create($this->submissionRecord($admin));
        $submission->update(['statut' => 'Validé']);

        $this->actingAs($admin)
            ->post(route('admin.nominees.store'), [
                'soumission_id' => $submission->id,
                'categorie_ids' => [$category->id],
                'url_video' => 'https://example.com/demo',
            ])
            ->assertRedirect()
            ->assertSessionHas('status');

        $this->assertDatabaseHas('nominees', [
            'soumission_id' => $submission->id,
            'categorie_id' => $category->id,
            'user_id' => $admin->id,
        ]);

        $this->actingAs($admin)
            ->post(route('admin.vote-settings.update'), [
                'date_debut' => '2026-06-01 09:00:00',
                'date_fin' => '2026-07-30 18:00:00',
                'statut' => 'Activé',
            ])
            ->assertRedirect()
            ->assertSessionHas('status');
        $this->assertDatabaseHas('parametre_votes', ['id' => 1, 'statut' => 'Activé']);
    }

    public function test_admin_decision_updates_participant_and_sends_notification(): void
    {
        Mail::fake();
        $admin = $this->participant('admin-participants@example.com');
        $admin->update(['role_id' => '1']);
        $participant = $this->participant('approved-participant@example.com');
        $assistant = \App\Models\Assistant::create([
            'nom' => $participant->name,
            'profil' => 'Participant',
            'email' => $participant->email,
            'telephone' => '90000000',
            'edition' => '2026',
            'formule' => 'Standard',
            'statut' => 'En attente',
            'user_id' => $participant->id,
        ]);

        $this->actingAs($admin)
            ->post(route('admin.participants.decide', $assistant), ['decision' => 'Validé'])
            ->assertRedirect()
            ->assertSessionHas('status');

        $this->assertDatabaseHas('assistants', ['id' => $assistant->id, 'statut' => 'Validé']);
        Mail::assertSent(ParticipantValidation::class, fn (ParticipantValidation $mail) => $mail->hasTo($participant->email));
    }

    public function test_admin_can_send_secure_missing_file_recovery_link(): void
    {
        Mail::fake();
        Storage::fake('public');
        $admin = $this->participant('admin-recovery@example.com');
        $admin->update(['role_id' => '1']);
        $submission = \App\Models\Soumission::create($this->submissionRecord($admin));

        $this->actingAs($admin)
            ->post(route('admin.submission.recovery', $submission), [
                'files' => [['type' => 'photo', 'path' => 'photos/owner.png']],
            ])
            ->assertRedirect()
            ->assertSessionHas('status');

        $this->assertDatabaseHas('soumission_file_recovery_requests', [
            'soumission_id' => $submission->id,
            'status' => 'pending',
        ]);
        Mail::assertSent(SoumissionFileRecovery::class, fn (SoumissionFileRecovery $mail) => $mail->hasTo($submission->email));
    }

    public function test_jury_page_requires_jury_role(): void
    {
        $jury = $this->participant('jury@example.com');
        $jury->update(['role_id' => '3']);

        $this->actingAs($jury)
            ->get(route('jury.page', 'parametre'))
            ->assertOk()
            ->assertSee('Paramètres du jury')
            ->assertSee('Espace Jury DSI Awards')
            ->assertSee('Candidatures d’experts')
            ->assertDontSee('Espace Admin DSI Awards');

        $this->actingAs($jury)
            ->get(route('jury.dashboard'))
            ->assertOk()
            ->assertSee('Tableau de bord')
            ->assertSee('Espace Jury DSI Awards');

        $this->actingAs($this->participant('another@example.com'))
            ->get(route('jury.page', 'parametre'))
            ->assertForbidden();

        $admin = $this->participant('jury-admin@example.com');
        $admin->update(['role_id' => '1']);

        $this->actingAs($admin)
            ->get(route('jury.dashboard'))
            ->assertOk()
            ->assertSee('Espace Jury DSI Awards');
    }

    public function test_jury_can_review_expert_applications_and_save_a_score(): void
    {
        Mail::fake();
        $jury = $this->participant('jury-review@example.com');
        $jury->update(['role_id' => '3']);
        $candidature = \App\Models\CandidatureExpert::create([
            'nom' => 'Doe',
            'prenom' => 'Jane',
            'email' => 'jane@example.com',
            'statut' => 'nouvelle',
        ]);

        $this->actingAs($jury)
            ->get(route('jury.page', 'candidatures'))
            ->assertOk()
            ->assertSee('Jane Doe');

        $this->actingAs($jury)
            ->post(route('jury.expert.evaluate', $candidature), [
                'note_jury' => 17,
                'commentaire_jury' => 'Dossier pertinent',
                'statut' => 'selectionne',
            ])
            ->assertRedirect()
            ->assertSessionHas('status');

        $this->assertDatabaseHas('candidatures_experts', [
            'id' => $candidature->id,
            'note_jury' => 17,
            'commentaire_jury' => 'Dossier pertinent',
            'statut' => 'selectionne',
        ]);
        Mail::assertSent(CandidatureSelectionnee::class, fn (CandidatureSelectionnee $mail) => $mail->hasTo('jane@example.com'));
    }

    public function test_jury_expert_applications_are_paginated_ten_per_page(): void
    {
        $jury = $this->participant('jury-pagination@example.com');
        $jury->update(['role_id' => '3']);

        foreach (range(1, 12) as $number) {
            \App\Models\CandidatureExpert::create([
                'nom' => 'Candidat '.$number,
                'prenom' => 'Expert',
                'email' => 'expert-pagination-'.$number.'@example.com',
                'statut' => 'nouvelle',
            ]);
        }

        $this->actingAs($jury)
            ->get(route('jury.page', 'candidatures'))
            ->assertOk()
            ->assertSee('Affichage de 1 à 10 sur 12 résultats')
            ->assertSee('expert-pagination-12@example.com')
            ->assertSee('expert-pagination-3@example.com')
            ->assertDontSee('expert-pagination-2@example.com')
            ->assertSee(route('jury.page', 'candidatures') . '?page=2', false);

        $this->actingAs($jury)
            ->get(route('jury.page', 'candidatures') . '?page=2')
            ->assertOk()
            ->assertSee('Affichage de 11 à 12 sur 12 résultats')
            ->assertSee('expert-pagination-2@example.com')
            ->assertSee('expert-pagination-1@example.com')
            ->assertDontSee('expert-pagination-12@example.com');
    }

    public function test_recovery_link_page_is_available_without_authentication_and_not_cached(): void
    {
        $response = $this->get(route('participant.recovery', str_repeat('a', 64)));

        $response->assertOk()
            ->assertSee('Compléter les pièces de candidature');
        $this->assertStringContainsString('no-store', (string) $response->headers->get('Cache-Control'));
    }

    private function participant(string $email = 'participant@example.com'): User
    {
        return User::create([
            'name' => 'Participant',
            'email' => $email,
            'password' => Hash::make('secret123'),
            'role_id' => '2',
            'statut' => 'Actif',
        ]);
    }

    private function submissionData(User $user): array
    {
        return [
            'nomPrenom' => 'Participant Example',
            'dateNaissance' => '1990-01-01',
            'sexe' => 'masculin',
            'etatCivil' => 'celibataire',
            'nationalite' => 'Béninoise',
            'email' => $user->email,
            'ville' => 'Cotonou',
            'pays' => 'Bénin',
            'photo' => UploadedFile::fake()->image('photo.png'),
            'secteur' => 'Technologie',
            'profession' => 'Ingénieur',
            'categorie' => 'Innovation numérique',
            'titreProjet' => 'Projet numérique',
            'lieuProjet' => 'Cotonou',
            'dateDebut' => '2025-01-01',
            'dateFin' => '2026-01-01',
            'impact' => 'Impact mesurable',
            'beneficiaires' => '100 personnes',
            'resultats' => 'Résultats obtenus',
            'indicateurs' => 'Indicateurs définis',
            'presentation' => 'Présentation complète du projet',
            'partenaires' => 'Partenaire local',
            'etapes' => 'Déploiement et suivi',
            'fichiersProjet' => [UploadedFile::fake()->create('dossier.pdf', 200, 'application/pdf')],
        ];
    }

    private function submissionRecord(User $user): array
    {
        $data = $this->submissionData($user);
        unset($data['photo'], $data['fichiersProjet']);

        return array_merge($data, [
            'user_id' => $user->id,
            'photo' => 'photos/owner.png',
            'fichierProjet' => 'fichiers_projets/owner.pdf',
            'statut' => 'En attente',
        ]);
    }
}
