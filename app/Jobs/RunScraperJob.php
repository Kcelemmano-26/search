<?php

namespace App\Jobs;

use App\Services\ScraperService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class RunScraperJob implements ShouldQueue
{
    use Queueable;

    public function __construct(public ?string $source = null) {}

    public function handle(ScraperService $scrapers): void
    {
        $scrapers->run($this->source);
    }
}
