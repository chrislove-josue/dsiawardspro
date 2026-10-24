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
        Schema::create('assistants', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->string('profil');
            $table->string('nom_sponsor')->nullable();
            $table->string('email');
            $table->string('telephone')->nullable();
            $table->string('edition')->nullable();
            //$table->foreignId('programme_id')->constrained('programmes')->onDelete('cascade');
            $table->string('formule')->nullable();
            $table->unsignedBigInteger('payment_id')->nullable();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->enum('statut', ['En attente', 'Rejeté', 'Validé']);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assistants');
    }
};
