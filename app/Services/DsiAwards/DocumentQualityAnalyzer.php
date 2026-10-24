<?php

namespace App\Services\DsiAwards;

class DocumentQualityAnalyzer
{
    private TextQualityAnalyzer $textQualityAnalyzer;
    private EvidenceAnalyzer $evidenceAnalyzer;

    public function __construct(TextQualityAnalyzer $textQualityAnalyzer, EvidenceAnalyzer $evidenceAnalyzer)
    {
        $this->textQualityAnalyzer = $textQualityAnalyzer;
        $this->evidenceAnalyzer = $evidenceAnalyzer;
    }

    /**
     * Analyse la qualité documentaire globale
     */
    public function analyze(array $application): array
    {
        $weights = config('dsi_awards.document_quality');

        // 1. Complétude (20%)
        $completenessScore = $this->calculateCompleteness($application);

        // 2. Précision (20%)
        $precisionScore = $this->calculatePrecision($application);

        // 3. Cohérence (20%)
        $coherenceScore = $this->calculateCoherence($application);

        // 4. Indicateurs (15%)
        $indicatorsScore = $this->calculateIndicators($application);

        // 5. Preuves (15%)
        $evidenceScore = $this->calculateEvidence($this->evidenceAnalyzer->analyze($application));

        // 6. Informations techniques (10%)
        $technicalScore = $this->calculateTechnicalInfo($application);

        // Score total
        $totalScore = round(
            ($completenessScore * $weights['completeness'] / 100) +
            ($precisionScore * $weights['precision'] / 100) +
            ($coherenceScore * $weights['coherence'] / 100) +
            ($indicatorsScore * $weights['indicators'] / 100) +
            ($evidenceScore * $weights['evidence'] / 100) +
            ($technicalScore * $weights['technical_info'] / 100)
        );

        return [
            'total_score' => $totalScore,
            'completeness' => $completenessScore,
            'precision' => $precisionScore,
            'coherence' => $coherenceScore,
            'indicators' => $indicatorsScore,
            'evidence' => $evidenceScore,
            'technical_info' => $technicalScore,
        ];
    }

    /**
     * Calcule le score de complétude
     */
    private function calculateCompleteness(array $application): int
    {
        $requiredFields = [
            'titreProjet', 'presentation', 'impact', 'resultats',
            'beneficiaires', 'etapes', 'fichierProjet'
        ];

        $filledFields = 0;
        foreach ($requiredFields as $field) {
            $value = $application[$field] ?? '';
            if (!empty(trim($value))) {
                $filledFields++;
            }
        }

        return round(($filledFields / count($requiredFields)) * 100);
    }

    /**
     * Calcule le score de précision
     */
    private function calculatePrecision(array $application): int
    {
        $fields = ['presentation', 'impact', 'resultats', 'beneficiaires'];
        $totalPrecision = 0;

        foreach ($fields as $field) {
            $quality = $this->textQualityAnalyzer->analyze($application[$field] ?? '');
            $totalPrecision += $quality['precision_score'];
        }

        return round($totalPrecision / count($fields));
    }

    /**
     * Calcule le score de cohérence
     */
    private function calculateCoherence(array $application): int
    {
        // Vérifier que les champs liés sont cohérents
        $score = 100;

        // Impact sans bénéficiaires
        if (!empty($application['impact']) && empty($application['beneficiaires'])) {
            $score -= 20;
        }

        // Résultats sans indicateurs
        if (!empty($application['resultats']) && empty($application['indicateurs'])) {
            $score -= 20;
        }

        return max(0, $score);
    }

    /**
     * Calcule le score des indicateurs
     */
    private function calculateIndicators(array $application): int
    {
        $indicateurs = $application['indicateurs'] ?? '';
        $resultats = $application['resultats'] ?? '';

        if (empty($indicateurs)) return 0;

        $score = 50; // Présence d'indicateurs

        // Bonus si les résultats sont quantifiés
        if (!empty($resultats) && preg_match('/\d+/', $resultats)) {
            $score += 30;
        }

        // Bonus si les indicateurs sont détaillés (plus de 20 mots)
        if (str_word_count($indicateurs) > 20) {
            $score += 20;
        }

        return min(100, $score);
    }

    /**
     * Calcule le score des preuves
     */
    private function calculateEvidence(array $evidence): int
    {
        $score = 0;

        if ($evidence['has_files']) {
            $score += 30;
        }

        if ($evidence['has_website']) {
            $score += 30;
        }

        if ($evidence['has_video']) {
            $score += 40;
        }

        return $score;
    }

    /**
     * Calcule le score des informations techniques
     */
    private function calculateTechnicalInfo(array $application): int
    {
        $fields = ['presentation', 'etapes'];
        $totalScore = 0;

        foreach ($fields as $field) {
            $quality = $this->textQualityAnalyzer->analyze($application[$field] ?? '');
            if ($quality['has_technical_terms']) {
                $totalScore += 50;
            }
        }

        return min(100, $totalScore);
    }
}
