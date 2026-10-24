<?php

namespace App\Services\DsiAwards;

use App\Models\Soumission;
use App\Models\ApplicationAnalysis;

class ApplicationAnalyzer
{
    private CriteriaScorer $criteriaScorer;
    private CategoryAnalyzer $categoryAnalyzer;
    private ConsistencyAnalyzer $consistencyAnalyzer;
    private TextQualityAnalyzer $textQualityAnalyzer;
    private EvidenceAnalyzer $evidenceAnalyzer;
    private DocumentQualityAnalyzer $documentQualityAnalyzer;
    private EligibilityAnalyzer $eligibilityAnalyzer;

    public function __construct(
        CriteriaScorer $criteriaScorer,
        CategoryAnalyzer $categoryAnalyzer,
        ConsistencyAnalyzer $consistencyAnalyzer,
        TextQualityAnalyzer $textQualityAnalyzer,
        EvidenceAnalyzer $evidenceAnalyzer,
        DocumentQualityAnalyzer $documentQualityAnalyzer,
        EligibilityAnalyzer $eligibilityAnalyzer
    ) {
        $this->criteriaScorer = $criteriaScorer;
        $this->categoryAnalyzer = $categoryAnalyzer;
        $this->consistencyAnalyzer = $consistencyAnalyzer;
        $this->textQualityAnalyzer = $textQualityAnalyzer;
        $this->evidenceAnalyzer = $evidenceAnalyzer;
        $this->documentQualityAnalyzer = $documentQualityAnalyzer;
        $this->eligibilityAnalyzer = $eligibilityAnalyzer;
    }

    /**
     * Analyse une candidature complète
     */
    public function analyze(Soumission $soumission): array
    {
        // Convertir le modèle en tableau
        $application = $soumission->toArray();

        // 1. Analyser les critères
        $criteria = $this->criteriaScorer->analyze($application);

        // 2. Analyser la catégorie
        $category = $this->categoryAnalyzer->analyze($application);

        // 3. Analyser la cohérence
        $consistency = $this->consistencyAnalyzer->analyze($application);

        // 4. Analyser la qualité documentaire
        $documentQuality = $this->documentQualityAnalyzer->analyze($application);

        // 5. Analyser les preuves
        $evidence = $this->evidenceAnalyzer->analyze($application);

        // 6. Déterminer l'éligibilité
        $eligibility = $this->eligibilityAnalyzer->analyze(
            $application,
            $criteria,
            $category,
            $consistency
        );

        // 7. Générer les commentaires contextuels
        $comments = $this->generateComments(
            $application,
            $criteria,
            $consistency,
            $category,
            $evidence
        );

        // 8. Construire le rapport
        $report = $this->buildReport(
            $soumission,
            $criteria,
            $category,
            $consistency,
            $documentQuality,
            $evidence,
            $eligibility,
            $comments
        );

        // 9. Sauvegarder l'analyse en base de données
        $this->saveAnalysis($soumission->id, $report);

        return $report;
    }

    /**
     * Génère les commentaires contextuels
     */
    private function generateComments(array $application, array $criteria, array $consistency, array $category, array $evidence): array
    {
        $strengths = [];
        $weaknesses = [];
        $recommendations = [];

        // Forces
        foreach ($criteria as $key => $criterion) {
            if ($criterion['score'] >= 4) {
                $strengths[] = $this->getCriterionLabel($key) . ' bien documenté';
            }
        }

        if ($evidence['level'] >= 3) {
            $strengths[] = 'Plusieurs éléments de preuve sont présents';
        }

        if ($category['score'] >= 7) {
            $strengths[] = 'Projet correctement aligné avec la catégorie sélectionnée';
        }

        // Faiblesses
        foreach ($criteria as $key => $criterion) {
            if ($criterion['score'] <= 2) {
                $weaknesses[] = $this->getCriterionLabel($key) . ' insuffisamment documenté';
            }
        }

        if ($evidence['level'] <= 1) {
            $weaknesses[] = 'Peu de preuves matérielles disponibles';
        }

        if ($category['score'] <= 4) {
            $weaknesses[] = 'Adéquation avec la catégorie à vérifier';
        }

        // Recommandations
        foreach ($consistency['issues'] as $issue) {
            $recommendations[] = $issue;
        }

        if (empty($application['indicateurs'] ?? null) && !empty($application['resultats'] ?? null)) {
            $recommendations[] = 'Ajouter des indicateurs pour mesurer les résultats annoncés';
        }

        return [
            'strengths' => $strengths,
            'weaknesses' => $weaknesses,
            'recommendations' => $recommendations,
        ];
    }

    /**
     * Construit le rapport d'analyse
     */
    private function buildReport(
        Soumission $soumission,
        array $criteria,
        array $category,
        array $consistency,
        array $documentQuality,
        array $evidence,
        array $eligibility,
        array $comments
    ): array {
        return [
            'application_id' => $soumission->id,
            'project' => [
                'title' => $soumission->titreProjet,
                'category' => $soumission->categorie,
            ],
            'scores' => [
                'project' => $eligibility['project_score'],
                'document_quality' => $documentQuality['total_score'],
                'category_alignment' => $category['score'],
                'coherence' => $consistency['score'],
            ],
            'criteria' => $criteria,
            'eligibility' => [
                'eligible_for_jury_review' => $eligibility['eligible_for_jury_review'],
                'category_requirements_met' => $eligibility['category_requirements_met'],
                'critical_inconsistency' => $eligibility['critical_inconsistency'],
            ],
            'consistency' => [
                'issues' => $consistency['issues'],
            ],
            'strengths' => $comments['strengths'],
            'weaknesses' => $comments['weaknesses'],
            'inconsistencies' => $consistency['issues'],
            'category_analysis' => [
                'score' => $category['score'],
                'matched_concepts' => $category['matched_concepts'],
                'missing_concepts' => $category['missing_concepts'],
                'alignment' => $category['alignment'],
                'category_type' => $category['category_type'] ?? null,
            ],
            'recommendations' => $comments['recommendations'],
            'status' => $eligibility['status'],
            'analysis_version' => config('dsi_awards.version'),
        ];
    }

    /**
     * Sauvegarde l'analyse en base de données
     */
    private function saveAnalysis(int $soumissionId, array $report): void
    {
        $analysis = ApplicationAnalysis::query()
            ->where('soumission_id', $soumissionId)
            ->latest('id')
            ->first() ?? new ApplicationAnalysis(['soumission_id' => $soumissionId]);

        $analysis->fill([
            'soumission_id' => $soumissionId,
            'project_score' => $report['scores']['project'],
            'document_quality_score' => $report['scores']['document_quality'],
            'category_alignment_score' => $report['scores']['category_alignment'],
            'coherence_score' => $report['scores']['coherence'],
            'impact_score' => $report['criteria']['impact']['score'],
            'innovation_score' => $report['criteria']['innovation']['score'],
            'feasibility_score' => $report['criteria']['feasibility']['score'],
            'evidence_score' => $report['criteria']['evidence']['score'],
            'originality_score' => $report['criteria']['originality']['score'],
            'reproducibility_score' => $report['criteria']['reproducibility']['score'],
            'status' => $report['status'],
            'eligible_for_jury_review' => $report['eligibility']['eligible_for_jury_review'],
            'category_requirements_met' => $report['eligibility']['category_requirements_met'],
            'critical_inconsistency' => $report['eligibility']['critical_inconsistency'],
            'strengths' => $report['strengths'],
            'weaknesses' => $report['weaknesses'],
            'inconsistencies' => $report['inconsistencies'],
            'category_analysis' => $report['category_analysis'],
            'recommendations' => $report['recommendations'],
            'analysis_data' => $report,
            'analysis_version' => $report['analysis_version'],
        ])->save();
    }

    /**
     * Retourne le label d'un critère
     */
    private function getCriterionLabel(string $key): string
    {
        $criteria = config('dsi_awards.criteria');
        return $criteria[$key]['label'] ?? $key;
    }
}
