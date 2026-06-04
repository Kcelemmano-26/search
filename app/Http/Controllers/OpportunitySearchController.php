<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Services\OpportunityService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OpportunitySearchController extends Controller
{
    public function __invoke(Request $request, OpportunityService $opportunities): View
    {
        return view('opportunities.index', [
            'opportunities' => $opportunities->search($request->query(), 12),
            'categories' => Category::orderBy('name')->get(),
            'filters' => $request->query(),
        ]);
    }
}
