<?php

namespace App\DTOs;

class PortfolioConsolidationData
{
    public function __construct(
        public readonly float $grossTotal,
        public readonly float $taxWithheld,
        public readonly float $consultingFee,
        public readonly float $netTotal,
        public readonly bool $partialData,
        public readonly array $assets
    ) {
    }

    public function toArray(): array
    {
        return [
            'gross_total' => $this->grossTotal,
            'tax_withheld' => $this->taxWithheld,
            'consulting_fee' => $this->consultingFee,
            'net_total' => $this->netTotal,
            'partial_data' => $this->partialData,
            'assets' => $this->assets,
        ];
    }
}
