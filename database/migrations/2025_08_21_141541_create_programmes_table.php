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
        Schema::create('programmes', function (Blueprint $table) {
            $table->id();
            $table->string('periode');
            $table->string('title');
            $table->enum('statut', ['En cours', 'Effectué', 'A venir', 'Archivé']);
            $table->double('prix_solo')->nullable()->default(0);
            $table->double('prix_couple')->nullable()->default(0);
            $table->text('detail')->nullable();
            $table->string('afficher_sur')->nullable()->default('Non');
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('programmes');
    }
};
