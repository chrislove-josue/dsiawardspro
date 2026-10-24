<?php

namespace App\Services\DsiAwards;

class CriteriaScorer
{
    private TextQualityAnalyzer $textQualityAnalyzer;
    private EvidenceAnalyzer $evidenceAnalyzer;

    public function __construct(TextQualityAnalyzer $textQualityAnalyzer, EvidenceAnalyzer $evidenceAnalyzer)
    {
        $this->textQualityAnalyzer = $textQualityAnalyzer;
        $this->evidenceAnalyzer = $evidenceAnalyzer;
    }

    /**
     * Analyse tous les critères d'une candidature
     */
    public function analyze(array $application): array
    {
        $criteria = config('dsi_awards.criteria');
        $results = [];

        foreach ($criteria as $key => $config) {
            $results[$key] = $this->scoreCriterion($key, $application, $config);
        }

        return $results;
    }

    /**
     * Évalue un critère spécifique (note sur 5)
     */
    private function scoreCriterion(string $criterionKey, array $application, array $config): array
    {
        $fields = $config['fields'];
        $searchTerms = $config['search_terms'];

        // Récupérer le contenu des champs pertinents
        $content = $this->getContentFromFields($application, $fields);

        // Analyser la qualité du contenu
        $textQuality = $this->textQualityAnalyzer->analyze($content);

        // Calculer la note sur 5
        $score = $criterionKey === 'evidence'
            ? $this->evidenceAnalyzer->analyze($application)['score']
            : $this->calculateScore($textQuality, $content, $searchTerms, $criterionKey);

        // Calculer le score pondéré
        $weight = $config['weight'];
        $weightedScore = ($score / 5) * $weight;

        return [
            'label' => $config['label'],
            'score' => $score,
            'weight' => $weight,
            'weighted_score' => round($weightedScore, 1),
            'text_quality' => $textQuality,
            'fields_analyzed' => $fields,
        ];
    }

    /**
     * Récupère le contenu des champs spécifiés
     */
    private function getContentFromFields(array $application, array $fields): string
    {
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
     * Calcule la note sur 5 pour un critère
     */
    private function calculateScore(array $textQuality, string $content, array $searchTerms, string $criterionKey): int
    {
        // Si pas de contenu
        if ($textQuality['word_count'] === 0) {
            return 0;
        }

        $score = 0;

        // Analyse basée sur la qualité textuelle
        $qualityScore = $this->getQualityScore($textQuality['quality']);
        $score += $qualityScore;

        // Analyse basée sur les termes de recherche
        $termScore = $this->getTermScore($content, $searchTerms);
        $score += $termScore;

        // Analyse spécifique selon le critère
        $specificScore = $this->getSpecificScore($criterionKey, $textQuality);
        $score += $specificScore;

        // Limiter à 5
        return min(5, max(0, (int) round($score)));
    }

    /**
     * Convertit la qualité textuelle en score
     */
    private function getQualityScore(string $quality): int
    {
        return match($quality) {
            'very_weak' => 0,
            'weak' => 1,
            'medium' => 2,
            'good' => 3,
            'very_good' => 4,
            default => 0,
        };
    }

    /**
     * Calcule le score basé sur les termes de recherche
     */
    private function getTermScore(string $content, array $searchTerms): float
    {
        $contentLower = strtolower($this->normalizeText($content));
        $foundTerms = 0;

        foreach ($searchTerms as $term) {
            if (str_contains($contentLower, strtolower($this->normalizeText($term)))) {
                $foundTerms++;
            }
        }

        // Score basé sur le nombre de termes trouvés (max 1 point)
        if ($foundTerms >= 5) return 1;
        if ($foundTerms >= 3) return 0.5;
        return 0;
    }

    /**
     * Score spécifique selon le type de critère
     */
    private function getSpecificScore(string $criterionKey, array $textQuality): float
    {
        return match($criterionKey) {
            'impact' => $this->getImpactScore($textQuality),
            'evidence' => $this->getEvidenceScore($textQuality),
            'innovation' => $this->getInnovationScore($textQuality),
            default => 0,
        };
    }

    /**
     * Score spécifique pour l'impact
     */
    private function getImpactScore(array $textQuality): float
    {
        $score = 0;

        // Bonus pour les chiffres et indicateurs
        if ($textQuality['has_numbers']) $score += 0.5;
        if ($textQuality['has_indicators']) $score += 0.5;
        if ($textQuality['has_beneficiaries']) $score += 0.5;

        return $score;
    }

    /**
     * Score spécifique pour les preuves
     */
    private function getEvidenceScore(array $textQuality): float
    {
        $score = 0;

        // Bonus pour les éléments de preuve
        if ($textQuality['has_numbers']) $score += 0.5;
        if ($textQuality['has_dates']) $score += 0.5;
        if ($textQuality['has_indicators']) $score += 0.5;

        return $score;
    }

    /**
     * Score spécifique pour l'innovation
     */
    private function getInnovationScore(array $textQuality): float
    {
        $score = 0;

        // Bonus pour les termes techniques
        if ($textQuality['has_technical_terms']) $score += 0.5;

        return $score;
    }

    /**
     * Normalise le texte (accents, casse)
     */
    private function normalizeText(string $text): string
    {
        $text = strtolower($text);
        $text = preg_replace('/[\x80-\xFF]/', '', $text);
        return $text;
    }
}
