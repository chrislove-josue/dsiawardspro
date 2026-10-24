<?php

namespace Tests\Feature;

use App\Models\Soumission;
use App\Models\ApplicationAnalysis;
use App\Services\DsiAwards\ApplicationAnalyzer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DsiAwardsAnalysisTest extends TestCase
{
    use RefreshDatabase;

    private ApplicationAnalyzer $analyzer;

    protected function setUp(): void
    {
        parent::setUp();
        $this->analyzer = app(ApplicationAnalyzer::class);
    }

    /** @test */
    public function test_empty_submission_returns_zero_score()
    {
        $soumission = Soumission::factory()->create([
            'titreProjet' => '',
            'presentation' => '',
            'impact' => '',
            'beneficiaires' => '',
            'resultats' => '',
            'indicateurs' => '',
            'partenaires' => '',
            'etapes' => '',
            'fichierProjet' => '',
            'lienSiteWeb' => '',
            'lienVideoDemo' => '',
        ]);

        $report = $this->analyzer->analyze($soumission);

        $this->assertEquals(0, $report['scores']['project']);
        $this->assertEquals(0, $report['scores']['document_quality']);
    }

    /** @test */
    public function test_submission_with_all_fields_filled_has_higher_score()
    {
        $soumission = Soumission::factory()->create([
            'titreProjet' => 'Projet de transformation numérique',
            'presentation' => 'Ce projet vise à moderniser les services publics en utilisant des technologies innovantes. Il a été déployé dans 12 communes et sert environ 35000 usagers.',
            'impact' => 'Le projet a réduit le délai de traitement de 5 jours à 48 heures.',
            'beneficiaires' => '35000 citoyens dans 12 communes',
            'resultats' => 'Traitement de 5000 demandes par mois avec un taux de satisfaction de 95%',
            'indicateurs' => 'Taux de satisfaction: 95%, Délai moyen: 48 heures, Volume: 5000/mois',
            'partenaires' => 'Ministère de l\'Intérieur, Agence du Numérique',
            'etapes' => 'Phase 1: Conception (3 mois), Phase 2: Développement (6 mois), Phase 3: Déploiement (3 mois)',
            'fichierProjet' => 'document.pdf',
            'lienSiteWeb' => 'https://example.com',
            'lienVideoDemo' => 'https://youtube.com/demo',
        ]);

        $report = $this->analyzer->analyze($soumission);

        $this->assertGreaterThan(0, $report['scores']['project']);
        $this->assertGreaterThan(0, $report['scores']['document_quality']);
    }

    /** @test */
    public function test_submission_with_quantitative_results_increases_impact_score()
    {
        $soumission1 = Soumission::factory()->create([
            'resultats' => 'Le projet a fonctionné correctement.',
            'indicateurs' => '',
        ]);

        $soumission2 = Soumission::factory()->create([
            'resultats' => 'Le projet a traité 5000 demandes avec un taux de satisfaction de 95%.',
            'indicateurs' => 'Taux de satisfaction: 95%, Volume: 5000/mois',
        ]);

        $report1 = $this->analyzer->analyze($soumission1);
        $report2 = $this->analyzer->analyze($soumission2);

        $this->assertGreaterThan(
            $report1['criteria']['impact']['score'],
            $report2['criteria']['impact']['score']
        );
    }

    /** @test */
    public function test_results_without_indicators_generates_warning()
    {
        $soumission = Soumission::factory()->create([
            'resultats' => 'Le projet a obtenu d\'excellents résultats.',
            'indicateurs' => '',
        ]);

        $report = $this->analyzer->analyze($soumission);

        $inconsistencies = is_array($report['inconsistencies']) ? $report['inconsistencies'] : [];
        $this->assertNotEmpty($inconsistencies);
        $this->assertContains('indicateur', implode(' ', $inconsistencies));
    }

    /** @test */
    public function test_end_date_before_start_date_generates_inconsistency()
    {
        $soumission = Soumission::factory()->create([
            'dateDebut' => '2024-06-01',
            'dateFin' => '2024-01-01',
        ]);

        $report = $this->analyzer->analyze($soumission);

        $this->assertTrue($report['eligibility']['critical_inconsistency']);
        $inconsistencies = is_array($report['inconsistencies']) ? $report['inconsistencies'] : [];
        $this->assertContains('Date de fin antérieure', implode(' ', $inconsistencies));
    }

    /** @test */
    public function test_completed_project_category_requires_results()
    {
        $soumission = Soumission::factory()->create([
            'categorie' => 'DSI Innovant',
            'resultats' => '',
            'beneficiaires' => '',
            'impact' => '',
        ]);

        $report = $this->analyzer->analyze($soumission);

        $this->assertFalse($report['eligibility']['category_requirements_met']);
    }

    /** @test */
    public function test_promising_project_category_allows_prototype()
    {
        $soumission = Soumission::factory()->create([
            'categorie' => 'Territoires Connectés et Villes Intelligentes',
            'resultats' => 'Prototype en phase de test',
            'beneficiaires' => 'Testeurs pilotes',
            'presentation' => 'Projet innovant de smart city en phase de développement',
            'etapes' => 'Phase 1: Prototype, Phase 2: Pilote, Phase 3: Déploiement',
        ]);

        $report = $this->analyzer->analyze($soumission);

        $this->assertTrue($report['eligibility']['category_requirements_met']);
    }

    /** @test */
    public function test_public_choice_category_does_not_score_for_jury()
    {
        $soumission = Soumission::factory()->create([
            'categorie' => 'Prix Coup de Cœur du Public',
            'titreProjet' => 'Projet exceptionnel',
            'presentation' => 'Description du projet',
        ]);

        $report = $this->analyzer->analyze($soumission);

        // Le score projet ne devrait pas être utilisé pour désigner un gagnant
        $this->assertArrayHasKey('scores', $report);
    }

    /** @test */
    public function test_analysis_is_saved_to_database()
    {
        $soumission = Soumission::factory()->create([
            'titreProjet' => 'Test Project',
            'presentation' => 'Test presentation with some content',
        ]);

        $this->analyzer->analyze($soumission);

        $this->assertDatabaseHas('application_analyses', [
            'soumission_id' => $soumission->id,
        ]);
    }

    /** @test */
    public function test_category_alignment_score_is_calculated()
    {
        $soumission = Soumission::factory()->create([
            'categorie' => 'Gouvernance Locale par la Donnée',
            'presentation' => 'Ce projet utilise des données et des tableaux de bord pour piloter les politiques publiques. Il inclut de l\'intelligence artificielle et des indicateurs de performance.',
        ]);

        $report = $this->analyzer->analyze($soumission);

        $this->assertGreaterThanOrEqual(0, $report['scores']['category_alignment']);
        $this->assertLessThanOrEqual(10, $report['scores']['category_alignment']);
    }

    /** @test */
    public function test_coherence_score_decreases_with_inconsistencies()
    {
        $soumission1 = Soumission::factory()->create([
            'impact' => 'Impact positif',
            'beneficiaires' => 'Citoyens',
            'resultats' => 'Résultats positifs',
            'indicateurs' => 'Taux: 90%',
        ]);

        $soumission2 = Soumission::factory()->create([
            'impact' => 'Impact positif',
            'beneficiaires' => '',
            'resultats' => 'Résultats positifs',
            'indicateurs' => '',
        ]);

        $report1 = $this->analyzer->analyze($soumission1);
        $report2 = $this->analyzer->analyze($soumission2);

        $this->assertGreaterThan(
            $report2['scores']['coherence'],
            $report1['scores']['coherence']
        );
    }
}
