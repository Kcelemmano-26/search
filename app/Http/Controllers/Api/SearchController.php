<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\OpportunityService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function __invoke(Request $request, OpportunityService $opportunities): JsonResponse
    {
        return response()->json($opportunities->search($request->query(), (int) $request->integer('per_page', 15)));
    }
}
