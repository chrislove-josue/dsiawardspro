<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('soumission_evaluations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('soumission_id')->constrained('soumissions')->cascadeOnDelete();
            $table->foreignId('jury_id')->constrained('users')->cascadeOnDelete();
            $table->unsignedTinyInteger('note')->nullable();
            $table->enum('decision', ['Accepte', 'Refuse'])->nullable();
            $table->text('commentaire')->nullable();
            $table->timestamps();

            $table->unique(['soumission_id', 'jury_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('soumission_evaluations');
    }
};
