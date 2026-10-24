<?php

namespace App\Services\DsiAwards;

class TextQualityAnalyzer
{
    /**
     * Analyse la qualité textuelle d'un champ
     */
    public function analyze(?string $text): array
    {
        if (!$text || trim($text) === '') {
            return [
                'length' => 0,
                'word_count' => 0,
                'unique_words' => 0,
                'quality' => 'absent',
                'has_numbers' => false,
                'has_dates' => false,
                'has_locations' => false,
                'has_beneficiaries' => false,
                'has_results' => false,
                'has_indicators' => false,
                'has_technical_terms' => false,
                'precision_score' => 0,
            ];
        }

        $words = preg_split('/\s+/', trim($text));
        $wordCount = count(array_filter($words, fn($w) => strlen($w) > 0));
        $uniqueWords = count(array_unique(array_map('strtolower', $words)));
        $length = strlen(trim($text));

        // Classification de la qualité
        $quality = $this->classifyQuality($wordCount);

        // Détection d'éléments spécifiques
        $hasNumbers = preg_match('/\d+/', $text) === 1;
        $hasDates = preg_match('/\d{2}[-\/]\d{2}[-\/]\d{4}|\d{4}[-\/]\d{2}[-\/]\d{2}|janvier|février|mars|avril|mai|juin|juillet|août|septembre|octobre|novembre|décembre/i', $text) === 1;
        $hasLocations = preg_match('/commune|ville|département|région|territoire|bénin|cotonou|parakou|porto-novo/i', $text) === 1;
        $hasBeneficiaries = preg_match('/bénéficiaire|usager|utilisateur|citoyen|population|habitant/i', $text) === 1;
        $hasResults = preg_match('/résultat|succès|réussite|accomplissement|réalisation|amélioration/i', $text) === 1;
        $hasIndicators = preg_match('/indicateur|taux|pourcentage|%|ratio|indice|mesure/i', $text) === 1;
        $hasTechnicalTerms = preg_match('/technologie|système|plateforme|architecture|api|base de données|algorithm|intelligence artificielle|machine learning|iot|blockchain|cloud|serveur|réseau/i', $text) === 1;

        // Score de précision (0-100)
        $precisionScore = $this->calculatePrecisionScore(
            $hasNumbers,
            $hasDates,
            $hasLocations,
            $hasBeneficiaries,
            $hasResults,
            $hasIndicators,
            $hasTechnicalTerms
        );

        return [
            'length' => $length,
            'word_count' => $wordCount,
            'unique_words' => $uniqueWords,
            'quality' => $quality,
            'has_numbers' => $hasNumbers,
            'has_dates' => $hasDates,
            'has_locations' => $hasLocations,
            'has_beneficiaries' => $hasBeneficiaries,
            'has_results' => $hasResults,
            'has_indicators' => $hasIndicators,
            'has_technical_terms' => $hasTechnicalTerms,
            'precision_score' => $precisionScore,
        ];
    }

    /**
     * Classifie la qualité selon le nombre de mots
     */
    private function classifyQuality(int $wordCount): string
    {
        $thresholds = config('dsi_awards.text_quality');

        if ($wordCount < $thresholds['very_weak']) return 'very_weak';
        if ($wordCount < $thresholds['weak']) return 'weak';
        if ($wordCount < $thresholds['medium']) return 'medium';
        if ($wordCount < $thresholds['good']) return 'good';
        return 'very_good';
    }

    /**
     * Calcule le score de précision
     */
    private function calculatePrecisionScore(
        bool $hasNumbers,
        bool $hasDates,
        bool $hasLocations,
        bool $hasBeneficiaries,
        bool $hasResults,
        bool $hasIndicators,
        bool $hasTechnicalTerms
    ): int {
        $score = 0;
        $totalChecks = 7;

        if ($hasNumbers) $score++;
        if ($hasDates) $score++;
        if ($hasLocations) $score++;
        if ($hasBeneficiaries) $score++;
        if ($hasResults) $score++;
        if ($hasIndicators) $score++;
        if ($hasTechnicalTerms) $score++;

        return round(($score / $totalChecks) * 100);
    }
}
