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
        Schema::create('soumissions', function (Blueprint $table) {
            $table->id();

            $table->string('nomPrenom');
            $table->date('dateNaissance');
            $table->enum('sexe', ['masculin', 'feminin']);
            $table->enum('etatCivil', ['celibataire', 'marie']);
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

            $table->enum('statut', ['En attente', 'Validé', 'Refusé'])->default('En attente');


            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('soumissions');
    }
};
