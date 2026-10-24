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
        Schema::create('application_analyses', function (Blueprint $table) {
            $table->id();
            
            // Référence à la soumission analysée
            $table->foreignId('soumission_id')->constrained('soumissions')->onDelete('cascade');
            
            // Scores principaux (4 scores séparés selon la spécification)
            $table->integer('project_score')->default(0)->comment('Score du projet /100');
            $table->integer('document_quality_score')->default(0)->comment('Qualité documentaire /100');
            $table->integer('category_alignment_score')->default(0)->comment('Adéquation catégorie /10');
            $table->integer('coherence_score')->default(0)->comment('Cohérence du dossier /100');
            
            // Scores par critère (0-5 chacun)
            $table->integer('impact_score')->default(0)->comment('Impact /5');
            $table->integer('innovation_score')->default(0)->comment('Innovation /5');
            $table->integer('feasibility_score')->default(0)->comment('Faisabilité /5');
            $table->integer('evidence_score')->default(0)->comment('Preuves /5');
            $table->integer('originality_score')->default(0)->comment('Originalité /5');
            $table->integer('reproducibility_score')->default(0)->comment('Reproductibilité /5');
            
            // Statut et éligibilité
            $table->string('status')->default('pending')->comment('Statut: sufficient, clarification, incomplete');
            $table->boolean('eligible_for_jury_review')->default(false)->comment('Éligible pour examen du jury');
            $table->boolean('category_requirements_met')->default(false)->comment('Exigences catégorie respectées');
            $table->boolean('critical_inconsistency')->default(false)->comment('Incohérence critique détectée');
            
            // Commentaires et analyses (JSON)
            $table->json('strengths')->nullable()->comment('Forces détectées');
            $table->json('weaknesses')->nullable()->comment('Faiblesses détectées');
            $table->json('inconsistencies')->nullable()->comment('Incohérences détectées');
            $table->json('category_analysis')->nullable()->comment('Analyse de la catégorie');
            $table->json('recommendations')->nullable()->comment('Recommandations');
            
            // Données détaillées de l'analyse (JSON complet)
            $table->json('analysis_data')->nullable()->comment('Données détaillées de l\'analyse');
            
            // Traçabilité
            $table->string('analysis_version')->default('2026.1')->comment('Version des règles d\'analyse');
            
            $table->timestamps();
            
            // Index pour les performances
            $table->index('soumission_id');
            $table->index('status');
            $table->index('project_score');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('application_analyses');
    }
};
