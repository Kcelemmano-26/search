<?php

use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\OpportunityController;
use App\Http\Controllers\Api\SearchController;
use App\Http\Controllers\Api\SourceController;
use App\Http\Controllers\Api\StatsController;
use Illuminate\Support\Facades\Route;

Route::apiResource('opportunities', OpportunityController::class);
Route::apiResource('categories', CategoryController::class);
Route::apiResource('sources', SourceController::class);

Route::get('search', SearchController::class);
Route::get('stats', StatsController::class);
