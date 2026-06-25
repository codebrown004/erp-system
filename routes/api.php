<?php

use App\Http\Controllers\Api\V1\Organization\CompanyController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')
    ->prefix('v1')
    ->name('api.v1.')
    ->group(function (): void {
        Route::apiResource('companies', CompanyController::class)
            ->only(['index', 'store', 'show']);
    });
