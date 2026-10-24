<?php

namespace Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class UnifiedPublicPagesTest extends TestCase
{
    public function test_all_migrated_public_pages_render(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->decimal('prix')->nullable();
            $table->string('statut');
            $table->timestamps();
        });
        Schema::create('panels', function (Blueprint $table) {
            $table->id();
            $table->string('titre');
            $table->text('objectif')->nullable();
            $table->json('axes_discussion')->nullable();
            $table->string('statut')->nullable();
            $table->timestamps();
        });
        Schema::create('keynotes', function (Blueprint $table) {
            $table->id();
            $table->string('titre');
            $table->string('type')->nullable();
            $table->string('nom_intervenant')->nullable();
            $table->string('photo_path')->nullable();
            $table->text('biographie')->nullable();
            $table->string('statut')->nullable();
            $table->timestamps();
        });
        Schema::create('programmes', function (Blueprint $table) {
            $table->id();
            $table->string('periode')->nullable();
            $table->string('title');
            $table->string('statut')->nullable();
            $table->string('afficher_sur')->nullable();
            $table->decimal('prix_solo')->nullable();
            $table->decimal('prix_couple')->nullable();
            $table->text('detail')->nullable();
            $table->timestamps();
        });
        Schema::create('soumissions', function (Blueprint $table) {
            $table->id();
            $table->string('nomPrenom')->nullable();
            $table->string('titreProjet')->nullable();
            $table->string('photo')->nullable();
        });
        Schema::create('nominees', function (Blueprint $table) {
            $table->id();
            $table->string('code');
            $table->foreignId('soumission_id')->nullable();
            $table->foreignId('categorie_id')->nullable();
            $table->unsignedBigInteger('nombre_vote')->nullable();
            $table->timestamps();
        });

        $pages = [
            'appel-experts', 'candidature', 'categories', 'contact', 'dossier-presse',
            'edition', 'keynotes', 'panels', 'parrainage', 'partenaire', 'participer',
            'programme', 'test', 'vote',
        ];

        foreach ($pages as $page) {
            $routeName = 'public.' . str_replace('-', '.', $page);
            $this->get(route($routeName))->assertOk();
        }
    }

    public function test_public_categories_page_uses_active_database_categories(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->decimal('prix')->nullable();
            $table->string('statut');
            $table->timestamps();
        });

        DB::table('categories')->insert([
            'nom' => 'Innovation numérique',
            'prix' => 25000,
            'statut' => 'Actif',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->get(route('public.categories'))
            ->assertOk()
            ->assertSee('Les Catégories des DSI Awards 2026')
            ->assertSee('Le numérique au service des territoires')
            ->assertSee('images/categories/dsi_innovant.jpg')
            ->assertSee('Catégorie Transversale')
            ->assertSee('Innovation numérique')
            ->assertSee('25 000 FCFA');
    }

    public function test_homepage_contains_the_official_2026_sections_and_images(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('À propos de l’événement')
            ->assertSee('Soumettez votre candidature')
            ->assertSee('Pourquoi candidater ?')
            ->assertSee('Candidater en ligne')
            ->assertSee('Télécharger le dossier')
            ->assertSee(route('participant.submission.create'), false)
            ->assertSee('Dossier de candidature 2026.pdf')
            ->assertSee('Découvrez nos lauréats de l’édition précédente')
            ->assertSee('Questions fréquentes')
            ->assertSee('Quels sont les frais de dossier ?')
            ->assertSee('data-hero-carousel')
            ->assertSee('data-footer-slide="edition"', false)
            ->assertSee('data-footer-slide="stats"', false)
            ->assertSee('+ 6 catégories')
            ->assertSee('Participants')
            ->assertSee('Partenaires')
            ->assertSee('Invités')
            ->assertSee('data-video-dialog')
            ->assertSee('data-flip-card')
            ->assertSee('dsi-awards5.PNG')
            ->assertSee('videos/dsi-awards-2026.mp4');
    }

    public function test_public_partnership_form_saves_a_valid_request(): void
    {
        Schema::create('parrainages', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->string('prenom');
            $table->string('email');
            $table->string('entreprise');
            $table->string('numero');
            $table->timestamps();
        });

        $this->from(route('public.parrainage'))
            ->post(route('public.parrainage.submit'), [
                'nom' => 'Doe',
                'prenom' => 'Jane',
                'email' => 'jane@example.com',
                'entreprise' => 'Example SA',
                'numero' => '+22990000000',
            ])
            ->assertRedirect(route('public.parrainage'))
            ->assertSessionHas('status');

        $this->assertDatabaseHas('parrainages', [
            'email' => 'jane@example.com',
            'entreprise' => 'Example SA',
        ]);
    }

    public function test_contact_form_sends_a_message_to_the_configured_mailbox(): void
    {
        config(['mail.from.address' => 'contact@example.com']);
        Mail::shouldReceive('raw')->once();

        $this->from(route('public.contact'))
            ->post(route('public.contact.submit'), [
                'name' => 'Jane Doe',
                'email' => 'jane@example.com',
                'subject' => 'Question sur les Awards',
                'message' => 'Bonjour, pouvez-vous me renseigner ?',
            ])
            ->assertRedirect(route('public.contact'))
            ->assertSessionHas('status');
    }
}
