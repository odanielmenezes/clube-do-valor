<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ReportStatusResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $payload = [
            'status' => strtolower((string) $this->status),
        ];

        if (strtoupper((string) $this->status) === 'COMPLETED') {
            $payload['data'] = $this->result_json;
        }

        return $payload;
    }
}
