<?php

namespace Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class UnifiedPublicPagesTest extends TestCase
{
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
            ->assertSee('Innovation numérique')
            ->assertSee('25 000 FCFA');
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
