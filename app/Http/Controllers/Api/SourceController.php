<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\SourceRequest;
use App\Models\Source;
use Illuminate\Http\JsonResponse;

class SourceController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(Source::orderBy('name')->paginate());
    }

    public function store(SourceRequest $request): JsonResponse
    {
        return response()->json(Source::create($request->validated()), 201);
    }

    public function show(Source $source): JsonResponse
    {
        return response()->json($source);
    }

    public function update(SourceRequest $request, Source $source): JsonResponse
    {
        $source->update($request->validated());

        return response()->json($source->refresh());
    }

    public function destroy(Source $source): JsonResponse
    {
        $source->delete();

        return response()->json(status: 204);
    }
}
