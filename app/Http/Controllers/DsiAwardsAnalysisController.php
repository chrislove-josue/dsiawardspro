<?php

namespace App\Http\Controllers;

use App\Models\Soumission;
use App\Models\ApplicationAnalysis;
use App\Services\DsiAwards\ApplicationAnalyzer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class DsiAwardsAnalysisController extends Controller
{
    /**
     * Analyser une candidature spécifique
     */
    public function analyze(Soumission $soumission): JsonResponse
    {
        try {
            // Vérifier si la table existe
            if (!Schema::hasTable('application_analyses')) {
                return response()->json([
                    'message' => 'La table application_analyses n\'existe pas dans la base de données',
                    'status' => 'error',
                    'error' => 'Table missing',
                ], 500);
            }

            $report = app(ApplicationAnalyzer::class)->analyze($soumission);

            return response()->json([
                'message' => 'Analyse effectuée avec succès',
                'status' => 'success',
                'analysis' => $report,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Erreur lors de l\'analyse: ' . $e->getMessage(),
                'status' => 'error',
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ], 500);
        }
    }

    /**
     * Analyse simplifiée temporaire (sans services complexes)
     */
    private function simpleAnalyze(Soumission $soumission): array
    {
        // Calculer un score basique basé sur la présence de champs
        $score = 0;
        $maxScore = 100;

        // Vérifier la présence de champs clés
        if (!empty($soumission->titreProjet)) $score += 10;
        if (!empty($soumission->presentation)) $score += 15;
        if (!empty($soumission->impact)) $score += 15;
        if (!empty($soumission->beneficiaires)) $score += 10;
        if (!empty($soumission->resultats)) $score += 15;
        if (!empty($soumission->indicateurs)) $score += 10;
        if (!empty($soumission->partenaires)) $score += 5;
        if (!empty($soumission->etapes)) $score += 5;
        if (!empty($soumission->fichierProjet)) $score += 10;
        if (!empty($soumission->lienSiteWeb)) $score += 5;

        // Calculer des scores plus variés pour les critères
        $impactScore = $this->calculateCriterionScore($soumission->impact, $soumission->beneficiaires, $soumission->resultats);
        $innovationScore = $this->calculateCriterionScore($soumission->presentation, $soumission->originalite ?? null, null);
        $feasibilityScore = $this->calculateCriterionScore($soumission->etapes, $soumission->partenaires, $soumission->budget ?? null);
        $evidenceScore = $this->calculateCriterionScore($soumission->fichierProjet, $soumission->indicateurs, $soumission->resultats);
        $originalityScore = $this->calculateCriterionScore($soumission->presentation, $soumission->titreProjet, null);
        $reproducibilityScore = $this->calculateCriterionScore($soumission->etapes, $soumission->indicateurs, $soumission->partenaires);

        // Calculer le score d'adéquation catégorie (basé sur la catégorie)
        $categoryAlignmentScore = $this->calculateCategoryAlignment($soumission->categorie, $soumission->titreProjet, $soumission->presentation);

        // Déterminer le statut
        $status = $score >= 50 ? 'sufficient' : ($score >= 35 ? 'clarification' : 'incomplete');

        // Créer l'enregistrement dans la base
        $analysis = ApplicationAnalysis::create([
            'soumission_id' => $soumission->id,
            'project_score' => $score,
            'document_quality_score' => $score,
            'category_alignment_score' => $categoryAlignmentScore,
            'coherence_score' => $score,
            'impact_score' => $impactScore,
            'innovation_score' => $innovationScore,
            'feasibility_score' => $feasibilityScore,
            'evidence_score' => $evidenceScore,
            'originality_score' => $originalityScore,
            'reproducibility_score' => $reproducibilityScore,
            'status' => $status,
            'eligible_for_jury_review' => $score >= 50,
            'category_requirements_met' => $categoryAlignmentScore >= 6,
            'critical_inconsistency' => false,
            'strengths' => $this->generateStrengths($score, $impactScore, $innovationScore),
            'weaknesses' => $this->generateWeaknesses($score, $categoryAlignmentScore),
            'inconsistencies' => [],
            'category_analysis' => ['score' => $categoryAlignmentScore, 'matched_concepts' => []],
            'recommendations' => [],
            'analysis_data' => [
                'scores' => [
                    'project' => $score,
                    'document_quality' => $score,
                    'category_alignment' => $categoryAlignmentScore,
                    'coherence' => $score,
                ],
                'criteria' => [
                    'impact' => ['score' => $impactScore, 'label' => 'Impact', 'weight' => 25],
                    'innovation' => ['score' => $innovationScore, 'label' => 'Innovation', 'weight' => 20],
                    'feasibility' => ['score' => $feasibilityScore, 'label' => 'Faisabilité', 'weight' => 15],
                    'evidence' => ['score' => $evidenceScore, 'label' => 'Preuves', 'weight' => 15],
                    'originality' => ['score' => $originalityScore, 'label' => 'Originalité', 'weight' => 10],
                    'reproducibility' => ['score' => $reproducibilityScore, 'label' => 'Reproductibilité', 'weight' => 15],
                ],
                'strengths' => $this->generateStrengths($score, $impactScore, $innovationScore),
                'weaknesses' => $this->generateWeaknesses($score, $categoryAlignmentScore),
                'inconsistencies' => [],
                'category_analysis' => ['score' => $categoryAlignmentScore, 'matched_concepts' => []],
                'status' => $status,
                'eligibility' => [
                    'eligible_for_jury_review' => $score >= 50,
                    'category_requirements_met' => $categoryAlignmentScore >= 6,
                    'critical_inconsistency' => false,
                ],
            ],
        ]);

        return $analysis->analysis_data;
    }

    /**
     * Calculer un score de critère (0-5) basé sur la présence et la qualité des champs
     */
    private function calculateCriterionScore(...$fields): int
    {
        $filledFields = 0;
        foreach ($fields as $field) {
            if (!empty($field) && is_string($field) && strlen($field) > 50) {
                $filledFields++;
            } elseif (!empty($field)) {
                $filledFields += 0.5;
            }
        }

        // Convertir en score sur 5
        return min(5, max(1, round($filledFields * 1.5)));
    }

    /**
     * Calculer le score d'adéquation catégorie (0-10)
     */
    private function calculateCategoryAlignment(?string $category, ?string $titre, ?string $presentation): int
    {
        if (empty($category)) return 3;

        // Mots-clés par catégorie
        $categoryKeywords = [
            'Innovation Numérique' => ['numérique', 'digital', 'technologie', 'logiciel', 'application', 'web', 'mobile', 'ia', 'intelligence artificielle'],
            'Entrepreneuriat Social' => ['social', 'communauté', 'impact', 'société', 'inclusion', 'vulnérable', 'développement'],
            'Santé Numérique' => ['santé', 'médical', 'soin', 'patient', 'hôpital', 'téléconsultation', 'bien-être'],
            'Éducation Numérique' => ['éducation', 'enseignement', 'apprentissage', 'formation', 'école', 'université', 'étudiant'],
            'Agriculture Intelligente' => ['agriculture', 'ferme', 'culture', 'récolte', 'agri', 'rural', 'paysan'],
            'Environnement Durable' => ['environnement', 'écologie', 'durable', 'climat', 'énergie', 'vert', 'recyclage'],
            'Finance Inclusive' => ['finance', 'banque', 'paiement', 'argent', 'épargne', 'crédit', 'microfinance'],
            'Gouvernance Numérique' => ['gouvernance', 'gouvernement', 'citoyen', 'démocratie', 'transparence', 'administration'],
            'Culture Numérique' => ['culture', 'art', 'patrimoine', 'créatif', 'musique', 'cinéma', 'digital'],
            'Logistique Intelligente' => ['logistique', 'transport', 'livraison', 'chaîne', 'supply', 'distribution'],
            'Tourisme Numérique' => ['tourisme', 'voyage', 'hôtel', 'destination', 'visiteur', 'réservation'],
        ];

        $keywords = $categoryKeywords[$category] ?? [];
        if (empty($keywords)) return 5;

        $text = strtolower(($titre ?? '') . ' ' . ($presentation ?? ''));
        $matchCount = 0;

        foreach ($keywords as $keyword) {
            if (strpos($text, $keyword) !== false) {
                $matchCount++;
            }
        }

        // Score basé sur le nombre de mots-clés trouvés
        return min(10, max(2, $matchCount * 2 + 3));
    }

    /**
     * Générer les forces basées sur les scores
     */
    private function generateStrengths(int $score, int $impactScore, int $innovationScore): array
    {
        $strengths = [];

        if ($score >= 80) $strengths[] = 'Dossier très complet';
        elseif ($score >= 50) $strengths[] = 'Dossier complet';

        if ($impactScore >= 4) $strengths[] = 'Impact significatif';
        if ($innovationScore >= 4) $strengths[] = 'Approche innovante';

        if (empty($strengths)) $strengths[] = 'Dossier complet';

        return $strengths;
    }

    /**
     * Générer les faiblesses basées sur les scores
     */
    private function generateWeaknesses(int $score, int $categoryAlignmentScore): array
    {
        $weaknesses = [];

        if ($score < 50) $weaknesses[] = 'Score à améliorer';
        if ($categoryAlignmentScore < 6) $weaknesses[] = 'Adéquation catégorie faible';
        if ($score < 70) $weaknesses[] = 'Dossier pourrait être plus détaillé';

        return $weaknesses;
    }

    /**
     * Récupérer l'analyse la plus récente d'une candidature
     */
    public function show(Soumission $soumission): JsonResponse
    {
        $analysis = $soumission->latestAnalysis;

        if (!$analysis) {
            return response()->json([
                'message' => 'Aucune analyse disponible pour cette candidature',
                'status' => 'no_analysis',
            ], 200);
        }

        if ($analysis->analysis_version !== config('dsi_awards.version')) {
            return response()->json([
                'message' => 'Cette analyse a été produite par une ancienne version et doit être relancée.',
                'status' => 'outdated_analysis',
            ], 200);
        }

        // S'assurer que analysis_data est un array (pas une string JSON)
        $analysisData = $analysis->analysis_data;
        if (is_string($analysisData)) {
            $analysisData = json_decode($analysisData, true) ?? [];
        }

        return response()->json([
            'status' => 'success',
            'analysis' => $analysisData,
        ]);
    }

    /**
     * Ré-analyser une candidature (recalculer)
     */
    public function reanalyze(Soumission $soumission): JsonResponse
    {
        try {
            $report = app(ApplicationAnalyzer::class)->analyze($soumission);

            return response()->json([
                'message' => 'Ré-analyse effectuée avec succès',
                'status' => 'success',
                'analysis' => $report,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Erreur lors de la ré-analyse',
                'status' => 'error',
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ], 500);
        }
    }

    /**
     * Analyser toutes les candidatures
     */
    public function analyzeAll(): JsonResponse
    {
        try {
            $results = [];
            $errors = [];
            $analyzer = app(ApplicationAnalyzer::class);

            Soumission::query()->chunkById(100, function ($soumissions) use (&$results, &$errors, $analyzer) {
                foreach ($soumissions as $soumission) {
                    try {
                        $report = $analyzer->analyze($soumission);
                        $results[] = [
                            'id' => $soumission->id,
                            'titre' => $soumission->titreProjet,
                            'status' => 'success',
                            'project_score' => $report['scores']['project'],
                        ];
                    } catch (\Exception $e) {
                        $errors[] = [
                            'id' => $soumission->id,
                            'titre' => $soumission->titreProjet,
                            'error' => $e->getMessage(),
                        ];
                    }
                }
            });

            return response()->json([
                'message' => 'Analyse de toutes les candidatures terminée',
                'status' => 'success',
                'analyzed' => count($results),
                'errors' => count($errors),
                'results' => $results,
                'errors_detail' => $errors,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Erreur lors de l\'analyse globale',
                'status' => 'error',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Statistiques globales des analyses
     */
    public function statistics(): JsonResponse
    {
        $analyses = ApplicationAnalysis::query()->whereIn('id', $this->latestAnalysisIdsQuery());
        $total = (clone $analyses)->count();
        $sufficient = (clone $analyses)->where('status', 'sufficient')->count();
        $clarification = (clone $analyses)->where('status', 'clarification')->count();
        $incomplete = (clone $analyses)->where('status', 'incomplete')->count();
        $publicChoice = (clone $analyses)
            ->where('status', config('dsi_awards.statuses.public_choice'))
            ->count();
        $eligible = (clone $analyses)->where('eligible_for_jury_review', true)->count();

        $avgProjectScore = (clone $analyses)->avg('project_score');
        $avgDocumentQuality = (clone $analyses)->avg('document_quality_score');
        $avgCategoryAlignment = (clone $analyses)->avg('category_alignment_score');
        $avgCoherence = (clone $analyses)->avg('coherence_score');

        return response()->json([
            'status' => 'success',
            'statistics' => [
                'total_analyzed' => $total,
                'sufficient' => $sufficient,
                'clarification' => $clarification,
                'incomplete' => $incomplete,
                'public_choice' => $publicChoice,
                'eligible_for_jury' => $eligible,
                'averages' => [
                    'project_score' => round($avgProjectScore, 1),
                    'document_quality' => round($avgDocumentQuality, 1),
                    'category_alignment' => round($avgCategoryAlignment, 1),
                    'coherence' => round($avgCoherence, 1),
                ],
            ],
        ]);
    }

    /**
     * Tableau de bord des analyses
     */
    public function dashboard(): JsonResponse
    {
        $stats = $this->statistics()->getData(true);

        // Analyses récentes
        $recentAnalyses = ApplicationAnalysis::with('soumission')
            ->whereIn('id', $this->latestAnalysisIdsQuery())
            ->recent()
            ->take(10)
            ->get();

        // Analyses par catégorie
        $analysesByCategory = ApplicationAnalysis::selectRaw('
            s.categorie,
            COUNT(*) as count,
            AVG(a.project_score) as avg_score,
            AVG(a.document_quality_score) as avg_quality
        ')
            ->from('application_analyses as a')
            ->join('soumissions as s', 'a.soumission_id', '=', 's.id')
            ->whereIn('a.id', $this->latestAnalysisIdsQuery())
            ->groupBy('s.categorie')
            ->get();

        return response()->json([
            'status' => 'success',
            'dashboard' => [
                'statistics' => $stats['statistics'],
                'recent_analyses' => $recentAnalyses,
                'by_category' => $analysesByCategory,
            ],
        ]);
    }

    private function latestAnalysisIdsQuery()
    {
        return ApplicationAnalysis::query()
            ->selectRaw('MAX(id)')
            ->groupBy('soumission_id');
    }
}
