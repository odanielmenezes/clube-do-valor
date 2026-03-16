<?php

namespace App\Jobs;

use App\Models\Report;
use App\Services\PortfolioOrchestrationService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Throwable;

class GenerateAuditReportJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public function __construct(public readonly int $reportId)
    {
    }

    public function handle(PortfolioOrchestrationService $portfolioOrchestrationService): void
    {
        $report = Report::query()->find($this->reportId);

        if (! $report) {
            return;
        }

        Log::info('GenerateAuditReportJob started', [
            'report_id' => $report->id,
            'client_id' => $report->client_id,
        ]);

        try {
            $report->update(['status' => Report::STATUS_PROCESSING]);

            sleep(5);

            $result = $portfolioOrchestrationService
                ->consolidateByClientId((int) $report->client_id)
                ->toArray();

            $report->update([
                'status' => Report::STATUS_COMPLETED,
                'result_json' => $result,
            ]);

            Log::info('GenerateAuditReportJob finished', [
                'report_id' => $report->id,
                'client_id' => $report->client_id,
            ]);
        } catch (Throwable $exception) {
            $report->update(['status' => Report::STATUS_FAILED]);

            Log::error('GenerateAuditReportJob failed', [
                'report_id' => $report->id,
                'client_id' => $report->client_id,
                'message' => $exception->getMessage(),
            ]);
        }
    }
}
