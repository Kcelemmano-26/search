<?php

namespace App\Providers;

use App\Repositories\EloquentOpportunityRepository;
use App\Repositories\EloquentSourceRepository;
use App\Repositories\OpportunityRepositoryInterface;
use App\Repositories\SourceRepositoryInterface;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(OpportunityRepositoryInterface::class, EloquentOpportunityRepository::class);
        $this->app->bind(SourceRepositoryInterface::class, EloquentSourceRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
