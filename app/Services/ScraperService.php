<?php

namespace App\Services;

use App\Models\ScraperRun;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Process;
use Illuminate\Support\Str;
use RuntimeException;

class ScraperService
{
    public function __construct(private readonly OpportunityService $opportunities) {}

    public function run(?string $source = null): ScraperRun
    {
        $run = ScraperRun::create([
            'source' => $source,
            'status' => 'running',
            'started_at' => now(),
        ]);

        $outputFile = storage_path('app/scrapers/'.Str::uuid().'.json');

        try {
            if (! is_dir(dirname($outputFile))) {
                mkdir(dirname($outputFile), 0775, true);
            }

            $command = ['python', base_path('python/scraper_manager.py'), '--output', $outputFile];

            if ($source) {
                $command[] = '--source';
                $command[] = $source;
            }

            $result = Process::timeout(600)->run($command);

            if (! $result->successful()) {
                throw new RuntimeException($result->errorOutput() ?: $result->output());
            }

            $items = file_exists($outputFile)
                ? json_decode(file_get_contents($outputFile), true, flags: JSON_THROW_ON_ERROR)
                : [];

            $imported = $this->opportunities->importScraped($items);

            $run->update([
                'status' => 'success',
                'items_found' => count($items),
                'items_imported' => $imported,
                'finished_at' => now(),
            ]);
        } catch (\Throwable $exception) {
            Log::error('Scraper failed', ['source' => $source, 'error' => $exception->getMessage()]);

            $run->update([
                'status' => 'failed',
                'error_message' => $exception->getMessage(),
                'finished_at' => now(),
            ]);
        }

        return $run->refresh();
    }

    public function removeDuplicates(): int
    {
        $duplicates = 0;

        \App\Models\Opportunity::query()
            ->select('dedupe_hash')
            ->groupBy('dedupe_hash')
            ->havingRaw('count(*) > 1')
            ->pluck('dedupe_hash')
            ->each(function (string $hash) use (&$duplicates): void {
                $records = \App\Models\Opportunity::where('dedupe_hash', $hash)->orderBy('id')->get();
                $records->shift();
                $duplicates += $records->count();
                $records->each->delete();
            });

        return $duplicates;
    }
}
