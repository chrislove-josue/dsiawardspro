<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Services\DsiAwards\ApplicationAnalyzer;
use App\Services\DsiAwards\CriteriaScorer;
use App\Services\DsiAwards\CategoryAnalyzer;
use App\Services\DsiAwards\ConsistencyAnalyzer;
use App\Services\DsiAwards\TextQualityAnalyzer;
use App\Services\DsiAwards\EvidenceAnalyzer;
use App\Services\DsiAwards\DocumentQualityAnalyzer;
use App\Services\DsiAwards\EligibilityAnalyzer;

class DsiAwardsServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->singleton(TextQualityAnalyzer::class);
        $this->app->singleton(EvidenceAnalyzer::class);
        $this->app->singleton(DocumentQualityAnalyzer::class);
        $this->app->singleton(ConsistencyAnalyzer::class);
        $this->app->singleton(CategoryAnalyzer::class);
        $this->app->singleton(CriteriaScorer::class, function ($app) {
            return new CriteriaScorer(
                $app->make(TextQualityAnalyzer::class),
                $app->make(EvidenceAnalyzer::class)
            );
        });
        $this->app->singleton(EligibilityAnalyzer::class);
        $this->app->singleton(ApplicationAnalyzer::class, function ($app) {
            return new ApplicationAnalyzer(
                $app->make(CriteriaScorer::class),
                $app->make(CategoryAnalyzer::class),
                $app->make(ConsistencyAnalyzer::class),
                $app->make(TextQualityAnalyzer::class),
                $app->make(EvidenceAnalyzer::class),
                $app->make(DocumentQualityAnalyzer::class),
                $app->make(EligibilityAnalyzer::class)
            );
        });
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
