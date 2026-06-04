<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\DashboardService;
use Illuminate\Http\JsonResponse;

class StatsController extends Controller
{
    public function __invoke(DashboardService $dashboard): JsonResponse
    {
        return response()->json($dashboard->stats());
    }
}
