<?php

namespace App\Services\DsiAwards;

use Illuminate\Support\Str;

class CategoryAnalyzer
{
    /**
     * Analyse l'adéquation avec la catégorie choisie
     */
    public function analyze(array $application): array
    {
        $category = $application['categorie'] ?? '';
        $categoryConfig = config('dsi_awards.categories.' . $category);

        if (!$categoryConfig) {
            return [
                'score' => 0,
                'matched_concepts' => [],
                'missing_concepts' => [],
                'alignment' => 'unknown',
            ];
        }

        // Récupérer le contenu du projet
        $content = $this->getProjectContent($application);
        $contentLower = strtolower($this->normalizeText($content));

        $concepts = $categoryConfig['concepts'];
        $matchedConcepts = [];
        $missingConcepts = [];

        foreach ($concepts as $concept) {
            $conceptLower = strtolower($this->normalizeText($concept));
            if (str_contains($contentLower, $conceptLower)) {
                $matchedConcepts[] = $concept;
            } else {
                $missingConcepts[] = $concept;
            }
        }

        // Calculer le score d'adéquation (sur 10)
        $score = $this->calculateAlignmentScore($matchedConcepts, $concepts);

        // Déterminer le niveau d'adéquation
        $alignment = $this->getAlignmentLabel($score);

        return [
            'score' => $score,
            'matched_concepts' => $matchedConcepts,
            'missing_concepts' => $missingConcepts,
            'alignment' => $alignment,
            'category_type' => $categoryConfig['type'],
        ];
    }

    /**
     * Récupère tout le contenu du projet
     */
    private function getProjectContent(array $application): string
    {
        $fields = [
            'titreProjet', 'presentation', 'impact', 'beneficiaires',
            'resultats', 'indicateurs', 'partenaires', 'etapes'
        ];

        $content = [];
        foreach ($fields as $field) {
            $value = $application[$field] ?? '';
            if (!empty($value)) {
                $content[] = $value;
            }
        }

        return implode(' ', $content);
    }

    /**
     * Calcule le score d'adéquation (0-10)
     */
    private function calculateAlignmentScore(array $matchedConcepts, array $allConcepts): int
    {
        if (count($allConcepts) === 0) return 0;

        $matchRatio = count($matchedConcepts) / count($allConcepts);
        $score = round($matchRatio * 10);

        return min(10, max(0, $score));
    }

    /**
     * Retourne le label d'adéquation
     */
    private function getAlignmentLabel(int $score): string
    {
        $thresholds = config('dsi_awards.thresholds.category_alignment');

        if ($score <= $thresholds['very_low']) return 'very_low';
        if ($score <= $thresholds['low']) return 'low';
        if ($score <= $thresholds['correct']) return 'correct';
        if ($score <= $thresholds['good']) return 'good';
        if ($score <= $thresholds['very_good']) return 'very_good';
        return 'excellent';
    }

    /**
     * Normalise le texte
     */
    private function normalizeText(string $text): string
    {
        return Str::lower(Str::ascii($text));
    }
}
