<?php

namespace App\Services\DsiAwards;

class ConsistencyAnalyzer
{
    /**
     * Analyse la cohérence d'une candidature
     */
    public function analyze(array $application): array
    {
        $issues = [];
        $score = 100; // Score de cohérence initial

        // Vérification des dates
        $dateIssues = $this->checkDates($application);
        $issues = array_merge($issues, $dateIssues);
        $score -= count($dateIssues) * 10;
        $hasCriticalInconsistency = in_array('Date de fin antérieure à la date de début', $dateIssues, true);

        // Vérification impact / bénéficiaires
        $impactBeneficiaryIssue = $this->checkImpactBeneficiaries($application);
        if ($impactBeneficiaryIssue) {
            $issues[] = $impactBeneficiaryIssue;
            $score -= 10;
        }

        // Vérification résultats / indicateurs
        $resultsIndicatorIssue = $this->checkResultsIndicators($application);
        if ($resultsIndicatorIssue) {
            $issues[] = $resultsIndicatorIssue;
            $score -= 10;
        }

        // Vérification présentation
        $presentationIssue = $this->checkPresentationLength($application);
        if ($presentationIssue) {
            $issues[] = $presentationIssue;
            $score -= 5;
        }

        return [
            'issues' => $issues,
            'score' => max(0, $score),
            'has_critical_inconsistency' => $hasCriticalInconsistency,
        ];
    }

    /**
     * Vérifie la cohérence des dates
     */
    private function checkDates(array $application): array
    {
        $issues = [];

        if (empty($application['dateDebut']) || empty($application['dateFin'])) {
            return $issues;
        }

        $debut = strtotime($application['dateDebut']);
        $fin = strtotime($application['dateFin']);
        $today = time();

        if ($debut === false || $fin === false) {
            return ['Une date du projet est invalide et doit être vérifiée'];
        }

        if ($fin < $debut) {
            $issues[] = 'Date de fin antérieure à la date de début';
        }

        if ($debut > $today) {
            $issues[] = 'Date de début dans le futur (projet non démarré)';
        }

        // Vérifier si le projet est présenté comme terminé mais avec une date future
        if ($fin > $today && $this->isPresentedAsCompleted($application)) {
            $issues[] = 'Projet présenté comme terminé mais date de fin future';
        }

        return $issues;
    }

    /**
     * Vérifie si le projet est présenté comme terminé
     */
    private function isPresentedAsCompleted(array $application): bool
    {
        $text = strtolower(
            ($application['presentation'] ?? '') . ' ' .
            ($application['resultats'] ?? '') . ' ' .
            ($application['impact'] ?? '')
        );

        return str_contains($text, 'terminé') ||
               str_contains($text, 'achevé') ||
               str_contains($text, 'finalisé') ||
               str_contains($text, 'complété');
    }

    /**
     * Vérifie la cohérence impact / bénéficiaires
     */
    private function checkImpactBeneficiaries(array $application): ?string
    {
        $impact = trim($application['impact'] ?? '');
        $beneficiaires = trim($application['beneficiaires'] ?? '');

        if (!empty($impact) && empty($beneficiaires)) {
            return 'Impact déclaré mais bénéficiaires non identifiés';
        }

        return null;
    }

    /**
     * Vérifie la cohérence résultats / indicateurs
     */
    private function checkResultsIndicators(array $application): ?string
    {
        $resultats = trim($application['resultats'] ?? '');
        $indicateurs = trim($application['indicateurs'] ?? '');

        if (!empty($resultats) && empty($indicateurs)) {
            return 'Des résultats sont annoncés mais aucun indicateur permettant de les mesurer n\'est fourni';
        }

        return null;
    }

    /**
     * Vérifie la longueur de la présentation
     */
    private function checkPresentationLength(array $application): ?string
    {
        $presentation = trim($application['presentation'] ?? '');

        if (!empty($presentation) && strlen($presentation) < 50) {
            return 'Présentation trop courte pour évaluer correctement le projet';
        }

        return null;
    }
}
