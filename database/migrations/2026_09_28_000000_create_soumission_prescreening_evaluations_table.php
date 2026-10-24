<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('soumission_prescreening_evaluations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('soumission_id')->constrained('soumissions')->cascadeOnDelete();
            $table->foreignId('jury_id')->constrained('users')->cascadeOnDelete();
            $table->json('criteria_reviews')->nullable();
            $table->string('decision')->nullable();
            $table->text('commentaire')->nullable();
            $table->timestamps();
            $table->unique(['soumission_id', 'jury_id']);
        });

        Schema::table('soumissions', function (Blueprint $table) {
            $table->string('nomination_decision')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('soumissions', function (Blueprint $table) {
            $table->dropColumn('nomination_decision');
        });

        Schema::dropIfExists('soumission_prescreening_evaluations');
    }
};