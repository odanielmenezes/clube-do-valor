<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\ReportStatusResource;
use App\Models\Report;

class ReportController extends Controller
{
    public function status(int $id): ReportStatusResource
    {
        $report = Report::query()->findOrFail($id);

        return new ReportStatusResource($report);
    }
}
