<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\OpportunityRequest;
use App\Models\Opportunity;
use App\Services\OpportunityService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OpportunityController extends Controller
{
    public function __construct(private readonly OpportunityService $opportunities) {}

    public function index(Request $request): JsonResponse
    {
        return response()->json($this->opportunities->search($request->query(), (int) $request->integer('per_page', 15)));
    }

    public function store(OpportunityRequest $request): JsonResponse
    {
        return response()->json($this->opportunities->create($request->validated()), 201);
    }

    public function show(Opportunity $opportunity): JsonResponse
    {
        return response()->json($opportunity->load(['categoryModel', 'sourceModel']));
    }

    public function update(OpportunityRequest $request, Opportunity $opportunity): JsonResponse
    {
        return response()->json($this->opportunities->update($opportunity, $request->validated()));
    }

    public function destroy(Opportunity $opportunity): JsonResponse
    {
        $this->opportunities->delete($opportunity);

        return response()->json(status: 204);
    }
}
