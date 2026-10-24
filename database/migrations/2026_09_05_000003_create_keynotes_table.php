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
        Schema::create('keynotes', function (Blueprint $table) {
            $table->id();
            $table->string('titre');
            $table->enum('type', ['sponsor', 'expert']);
            $table->string('organisateur')->nullable();
            $table->string('nom_intervenant');
            $table->text('biographie')->nullable();
            $table->string('photo_path')->nullable();
            $table->text('probleme_aborde')->nullable();
            $table->text('solution_presentee')->nullable();
            $table->text('cas_utilisation')->nullable();
            $table->text('grands_points')->nullable();
            $table->integer('duree')->default(15);
            $table->string('format')->nullable();
            $table->enum('statut', ['propose', 'valide', 'rejete'])->default('propose');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('keynotes');
    }
};
