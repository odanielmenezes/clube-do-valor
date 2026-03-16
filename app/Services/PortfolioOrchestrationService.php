<?php

namespace App\Services;

use App\DTOs\PortfolioConsolidationData;
use App\Integrations\AlphaBrokerIntegration;
use App\Integrations\BetaBrokerIntegration;
use App\Integrations\BrokerIntegrationInterface;

class PortfolioOrchestrationService
{
    private const TAX_RATE_BY_TYPE = [
        'fixed_income' => 0.20,
        'variable_income' => 0.15,
    ];

    private const CONSULTING_FEE_RATE = 0.005;

    /**
     * @var BrokerIntegrationInterface[]
     */
    private array $integrations;

    public function __construct(
        AlphaBrokerIntegration $alphaBrokerIntegration,
        BetaBrokerIntegration $betaBrokerIntegration
    ) {
        $this->integrations = [
            $alphaBrokerIntegration,
            $betaBrokerIntegration,
        ];
    }

    public function consolidateByClientId(int $clientId): PortfolioConsolidationData
    {
        $assets = [];
        $partialData = false;

        foreach ($this->integrations as $integration) {
            $result = $integration->fetchByClientId($clientId);
            $partialData = $partialData || $result->failed;

            foreach ($result->assets as $asset) {
                $taxRate = self::TAX_RATE_BY_TYPE[$asset->type] ?? 0;
                $taxWithheld = round($asset->value * $taxRate, 2);
                $netValue = round($asset->value - $taxWithheld, 2);

                $assets[] = [
                    'asset' => $asset->asset,
                    'type' => $asset->type,
                    'gross_value' => round($asset->value, 2),
                    'tax_rate' => $taxRate,
                    'tax_withheld' => $taxWithheld,
                    'net_value' => $netValue,
                ];
            }
        }

        $grossTotal = round(array_sum(array_column($assets, 'gross_value')), 2);
        $taxWithheld = round(array_sum(array_column($assets, 'tax_withheld')), 2);
        $netAfterTax = round($grossTotal - $taxWithheld, 2);
        $consultingFee = round($netAfterTax * self::CONSULTING_FEE_RATE, 2);
        $netTotal = round($netAfterTax - $consultingFee, 2);

        return new PortfolioConsolidationData(
            grossTotal: $grossTotal,
            taxWithheld: $taxWithheld,
            consultingFee: $consultingFee,
            netTotal: $netTotal,
            partialData: $partialData,
            assets: $assets
        );
    }
}
