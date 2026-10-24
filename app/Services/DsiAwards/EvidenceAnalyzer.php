<?php

namespace App\Services\DsiAwards;

use Illuminate\Support\Facades\Storage;

class EvidenceAnalyzer
{
    /**
     * Analyse les preuves matérielles
     */
    public function analyze(array $application): array
    {
        $evidence = [
            'has_files' => false,
            'has_website' => false,
            'has_video' => false,
            'has_indicators' => false,
            'has_quantitative_results' => false,
            'level' => 0,
            'score' => 0,
        ];

        // Vérifier les fichiers
        if ($this->hasStoredProjectFile($application['fichierProjet'] ?? null)) {
            $evidence['has_files'] = true;
            $evidence['level']++;
        }

        // Vérifier le site web
        if ($this->isHttpUrl($application['lienSiteWeb'] ?? null)) {
            $evidence['has_website'] = true;
            $evidence['level']++;
        }

        // Vérifier la vidéo
        if ($this->isHttpUrl($application['lienVideoDemo'] ?? null)) {
            $evidence['has_video'] = true;
            $evidence['level']++;
        }

        // Vérifier les indicateurs
        $indicateurs = $application['indicateurs'] ?? '';
        if (is_string($indicateurs) && trim($indicateurs) !== '') {
            $evidence['has_indicators'] = true;
            $evidence['level']++;
        }

        // Vérifier les résultats quantitatifs
        $resultats = $application['resultats'] ?? '';
        if (is_string($resultats) && preg_match('/\d+/', $resultats)) {
            $evidence['has_quantitative_results'] = true;
            $evidence['level']++;
        }

        // Calculer le score sur 5
        $evidence['score'] = $this->calculateEvidenceScore($evidence);

        return $evidence;
    }

    private function hasStoredProjectFile(mixed $filePaths): bool
    {
        if (!is_string($filePaths) || trim($filePaths) === '') {
            return false;
        }

        $storage = Storage::disk('public');
        foreach (explode(',', $filePaths) as $path) {
            $path = ltrim(str_replace('\\', '/', trim($path)), '/');
            $segments = explode('/', $path);
            if ($path !== ''
                && !in_array('.', $segments, true)
                && !in_array('..', $segments, true)
                && $storage->exists($path)) {
                return true;
            }
        }

        return false;
    }

    private function isHttpUrl(mixed $value): bool
    {
        if (!is_string($value) || filter_var($value, FILTER_VALIDATE_URL) === false) {
            return false;
        }

        return in_array(strtolower((string) parse_url($value, PHP_URL_SCHEME)), ['http', 'https'], true);
    }

    /**
     * Calcule le score des preuves (0-5)
     */
    private function calculateEvidenceScore(array $evidence): int
    {
        $score = 0;

        // Niveau 0 : Aucune preuve
        if ($evidence['level'] === 0) {
            return 0;
        }

        // Niveau 1 : Déclaration du candidat uniquement
        if ($evidence['level'] === 1) {
            return 1;
        }

        // Niveau 2 : Description détaillée ou document fourni
        if ($evidence['level'] === 2) {
            return 2;
        }

        // Niveau 3 : Captures, documents, chiffres, liens
        if ($evidence['level'] === 3) {
            return 3;
        }

        // Niveau 4 : Démonstration + indicateurs + documents
        if ($evidence['level'] === 4) {
            return 4;
        }

        // Niveau 5 : Plusieurs éléments concordants et vérifiables
        if ($evidence['level'] >= 5) {
            return 5;
        }

        return $score;
    }
}
