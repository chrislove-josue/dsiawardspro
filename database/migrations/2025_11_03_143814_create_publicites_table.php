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
        Schema::create('publicites', function (Blueprint $table) {
            $table->id();
            $table->string('titre');
            $table->text('description')->nullable();
            $table->string('url')->nullable();
            $table->string('url_redirect')->nullable();
            $table->enum('type', ['Image', 'Video'])->default('Image');
            $table->enum('emplacement', ['HautFAQ', 'HautListePrix','Footer','Banniere'])->default('Banniere');
            $table->date('date_debut')->nullable();
            $table->date('date_fin')->nullable();
            $table->enum('statut', ['Activé', 'Désactivé'])->default('Désactivé');

            $table->unsignedBigInteger('vues')->default(0);
            $table->unsignedBigInteger('clics')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('publicites');
    }
};
