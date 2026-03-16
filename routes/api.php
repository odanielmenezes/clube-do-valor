<?php

use App\Http\Controllers\Api\External\AlphaInvestmentController;
use App\Http\Controllers\Api\External\BetaPortfolioController;
use App\Http\Controllers\Api\V1\PortfolioController;
use App\Http\Controllers\Api\V1\ReportController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::prefix('v1')->group(function (): void {
    Route::get('/portfolio/{client_id}', [PortfolioController::class, 'show']);
    Route::post('/portfolio/{client_id}/report', [PortfolioController::class, 'generateReport']);
    Route::get('/reports/{id}/status', [ReportController::class, 'status']);
});

Route::prefix('external')->group(function (): void {
    Route::get('/alpha/investments', [AlphaInvestmentController::class, 'index']);
    Route::get('/beta/portfolio/{id}', [BetaPortfolioController::class, 'show']);
});
