<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PortfolioResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'gross_total' => round((float) $this->gross_total, 2),
            'tax_withheld' => round((float) $this->tax_withheld, 2),
            'consulting_fee' => round((float) $this->consulting_fee, 2),
            'net_total' => round((float) $this->net_total, 2),
            'partial_data' => (bool) $this->partial_data,
            'assets' => $this->assets,
        ];
    }
}
