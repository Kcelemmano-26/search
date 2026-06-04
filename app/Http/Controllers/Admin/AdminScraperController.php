<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Jobs\RunScraperJob;
use App\Services\ScraperService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AdminScraperController extends Controller
{
    public function run(Request $request): RedirectResponse
    {
        RunScraperJob::dispatch($request->string('source')->toString() ?: null);

        return back()->with('status', 'Scraping ajouté à la file.');
    }

    public function removeDuplicates(ScraperService $scrapers): RedirectResponse
    {
        $count = $scrapers->removeDuplicates();

        return back()->with('status', "{$count} doublon(s) supprimé(s).");
    }
}
