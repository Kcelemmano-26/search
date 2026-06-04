<?php

namespace App\Console\Commands;

use App\Services\ScraperService;
use Illuminate\Console\Command;

class RunScraperCommand extends Command
{
    protected $signature = 'scraper:run {source? : Source name to run}';

    protected $description = 'Run Python opportunity scrapers and import results.';

    public function handle(ScraperService $scrapers): int
    {
        $run = $scrapers->run($this->argument('source'));

        $this->info("Scraper run {$run->status}: {$run->items_imported}/{$run->items_found} imported.");

        return $run->status === 'success' ? self::SUCCESS : self::FAILURE;
    }
}
