<?php

namespace App\Services\DsiAwards;

class EligibilityAnalyzer
{
    /**
     * Détermine l'éligibilité pour l'examen du jury
     */
    public function analyze(array $application, array $criteriaScores, array $categoryAnalysis, array $consistency): array
    {
        $thresholds = config('dsi_awards.thresholds');

        // Calculer le score du projet
        $projectScore = $this->calculateProjectScore($criteriaScores);

        // Vérifier les exigences de catégorie
        $categoryRequirementsMet = $this->checkCategoryRequirements($application, $categoryAnalysis);

        // Vérifier les incohérences critiques
        $hasCriticalInconsistency = $consistency['has_critical_inconsistency'];
        $categoryType = config('dsi_awards.categories.' . ($application['categorie'] ?? '') . '.type');
        $isPublicChoice = $categoryType === 'public_choice';

        // Déterminer le statut
        $status = $isPublicChoice
            ? config('dsi_awards.statuses.public_choice')
            : $this->determineStatus(
                $projectScore,
                $hasCriticalInconsistency,
                $categoryRequirementsMet,
                $thresholds
            );

        // Déterminer l'éligibilité
        $eligibleForJuryReview = (
            !$isPublicChoice &&
            $projectScore >= $thresholds['jury_review'] &&
            !$hasCriticalInconsistency &&
            $categoryRequirementsMet
        );

        return [
            'project_score' => $projectScore,
            'eligible_for_jury_review' => $eligibleForJuryReview,
            'category_requirements_met' => $categoryRequirementsMet,
            'critical_inconsistency' => $hasCriticalInconsistency,
            'evaluation_mode' => $isPublicChoice ? 'public_choice' : 'jury',
            'status' => $status,
        ];
    }

    /**
     * Calcule le score du projet (0-100)
     */
    private function calculateProjectScore(array $criteriaScores): int
    {
        $totalWeightedScore = 0;

        foreach ($criteriaScores as $criterion) {
            $totalWeightedScore += $criterion['weighted_score'];
        }

        return round($totalWeightedScore);
    }

    /**
     * Vérifie les exigences de catégorie
     */
    private function checkCategoryRequirements(array $application, array $categoryAnalysis): bool
    {
        $category = $application['categorie'] ?? '';
        $categoryConfig = config('dsi_awards.categories.' . $category);

        if (!$categoryConfig) {
            return false;
        }

        $categoryType = $categoryConfig['type'];

        // Pour les projets aboutis (catégories 1-7)
        if ($categoryType === 'completed_project') {
            return $this->checkCompletedProjectRequirements($application);
        }

        // Pour les projets prometteurs (catégories 8-10)
        if ($categoryType === 'promising_project') {
            return $this->checkPromisingProjectRequirements($application);
        }

        // Pour le prix coup de cœur (catégorie 11)
        if ($categoryType === 'public_choice') {
            return $this->checkPublicChoiceRequirements($application);
        }

        return true;
    }

    /**
     * Vérifie les exigences pour les projets aboutis
     */
    private function checkCompletedProjectRequirements(array $application): bool
    {
        $requirements = config('dsi_awards.completed_project_requirements');

        // Vérifier les résultats
        if ($requirements['results_available'] && !$this->hasContent($application['resultats'] ?? null)) {
            return false;
        }

        // Vérifier les bénéficiaires
        if ($requirements['beneficiaries_identified'] && !$this->hasContent($application['beneficiaires'] ?? null)) {
            return false;
        }

        // Vérifier l'impact
        if ($requirements['impact_demonstrable'] && !$this->hasContent($application['impact'] ?? null)) {
            return false;
        }

        // Vérifier les preuves (fichiers ou liens)
        if ($requirements['evidence_available']) {
            $hasFiles = $this->hasContent($application['fichierProjet'] ?? null);
            $hasWebsite = $this->hasContent($application['lienSiteWeb'] ?? null);
            $hasVideo = $this->hasContent($application['lienVideoDemo'] ?? null);

            if (!$hasFiles && !$hasWebsite && !$hasVideo) {
                return false;
            }
        }

        return true;
    }

    /**
     * Vérifie les exigences pour les projets prometteurs
     */
    private function checkPromisingProjectRequirements(array $application): bool
    {
        // Les projets prometteurs sont plus flexibles
        // Ils doivent avoir au minimum une présentation et un plan
        if (!$this->hasContent($application['presentation'] ?? null)) {
            return false;
        }

        if (!$this->hasContent($application['etapes'] ?? null)) {
            return false;
        }

        return true;
    }

    /**
     * Vérifie les exigences pour le prix coup de cœur
     */
    private function checkPublicChoiceRequirements(array $application): bool
    {
        // Juste vérifier que le projet existe
        return $this->hasContent($application['titreProjet'] ?? null)
            && $this->hasContent($application['presentation'] ?? null);
    }

    private function hasContent(mixed $value): bool
    {
        return is_string($value) ? trim($value) !== '' : !empty($value);
    }

    /**
     * Détermine le statut
     */
    private function determineStatus(int $projectScore, bool $hasCriticalInconsistency, bool $categoryRequirementsMet, array $thresholds): string
    {
        $statuses = config('dsi_awards.statuses');

        // Incohérence critique
        if ($hasCriticalInconsistency) {
            return $statuses['clarification'];
        }

        // Exigences catégorie non respectées
        if (!$categoryRequirementsMet) {
            return $statuses['incomplete'];
        }

        // Score suffisant pour examen du jury
        if ($projectScore >= $thresholds['jury_review']) {
            return $statuses['sufficient'];
        }

        // Score nécessitant clarification
        if ($projectScore >= $thresholds['clarification']) {
            return $statuses['clarification'];
        }

        // Dossier incomplet
        return $statuses['incomplete'];
    }
}
