<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\PortfolioResource;
use App\Jobs\GenerateAuditReportJob;
use App\Models\Report;
use App\Services\PortfolioOrchestrationService;
use Illuminate\Http\JsonResponse;

class PortfolioController extends Controller
{
    public function show(int $client_id, PortfolioOrchestrationService $portfolioOrchestrationService): PortfolioResource
    {
        $portfolio = $portfolioOrchestrationService->consolidateByClientId($client_id);

        return new PortfolioResource((object) $portfolio->toArray());
    }

    public function generateReport(int $client_id): JsonResponse
    {
        $report = Report::query()->create([
            'client_id' => $client_id,
            'status' => Report::STATUS_PENDING,
        ]);

        GenerateAuditReportJob::dispatch($report->id);

        return response()->json([
            'report_id' => $report->id,
            'status' => strtolower($report->status),
        ], 202);
    }
}
