<?php

namespace App\Services;

use App\Models\Opportunity;
use App\Models\ScraperRun;
use App\Models\Source;
use Illuminate\Support\Facades\DB;

class DashboardService
{
    public function stats(): array
    {
        $runs = ScraperRun::query()->whereNotNull('finished_at');
        $totalRuns = (clone $runs)->count();
        $successfulRuns = (clone $runs)->where('status', 'success')->count();

        return [
            'total_opportunities' => Opportunity::count(),
            'opportunities_today' => Opportunity::whereDate('created_at', now()->toDateString())->count(),
            'by_category' => Opportunity::select('category', DB::raw('count(*) as total'))->groupBy('category')->orderByDesc('total')->get(),
            'by_country' => Opportunity::select('country', DB::raw('count(*) as total'))->whereNotNull('country')->groupBy('country')->orderByDesc('total')->get(),
            'active_sources' => Source::where('status', 'active')->count(),
            'scraper_success_rate' => $totalRuns > 0 ? round(($successfulRuns / $totalRuns) * 100, 2) : 0,
            'recent_runs' => ScraperRun::latest()->limit(10)->get(),
        ];
    }
}
