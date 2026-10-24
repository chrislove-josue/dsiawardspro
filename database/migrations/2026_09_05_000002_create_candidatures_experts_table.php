<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('candidatures_experts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('panel_id')->constrained()->onDelete('cascade');
            
            // Informations personnelles
            $table->string('nom');
            $table->string('prenom');
            $table->string('email');
            $table->string('telephone');
            $table->string('pays')->nullable();
            $table->string('ville')->nullable();
            $table->string('organisation')->nullable();
            $table->string('fonction_actuelle')->nullable();
            
            // Profil professionnel
            $table->string('domaine_expertise')->nullable();
            $table->integer('annees_experience')->nullable();
            $table->text('biographie')->nullable();
            $table->string('linkedin')->nullable();
            $table->string('site_web')->nullable();
            
            // Médias
            $table->string('photo_path')->nullable();
            $table->string('cv_path')->nullable(); // CV optionnel
            
            // Candidature
            $table->enum('role_souhaite', ['paneliste', 'moderateur']);
            $table->text('motivation')->nullable();
            
            // Statut et évaluation
            $table->enum('statut', ['nouvelle', 'en_etude', 'selectionne', 'reserve', 'non_retenu'])->default('nouvelle');
            $table->integer('note_interne')->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('candidatures_experts');
    }
};
