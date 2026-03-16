<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PortfolioConsolidationTest extends TestCase
{
    public function test_it_consolidates_portfolio_and_applies_tax_and_fee(): void
    {
        config()->set('brokers.alpha_url', 'https://alpha-broker.test/api/external/alpha/investments');
        config()->set('brokers.beta_url', 'https://beta-broker.test/api/external/beta/portfolio');

        Http::fake([
            'https://alpha-broker.test/api/external/alpha/investments*' => Http::response([
                ['asset' => 'CDB', 'type' => 'fixed_income', 'value' => 50000],
                ['asset' => 'Tesouro', 'type' => 'fixed_income', 'value' => 25000],
            ], 200),
            'https://beta-broker.test/api/external/beta/portfolio/*' => Http::response([
                ['asset' => 'Acoes', 'type' => 'variable_income', 'value' => 30000],
                ['asset' => 'FIIs', 'type' => 'variable_income', 'value' => 20000],
            ], 200),
        ]);

        $response = $this->getJson('/api/v1/portfolio/1');

        $response->assertOk();
        $response->assertJsonPath('partial_data', false);
        $this->assertCount(4, $response->json('assets'));

        $this->assertEqualsWithDelta(125000.0, (float) $response->json('gross_total'), 0.01);
        $this->assertEqualsWithDelta(22500.0, (float) $response->json('tax_withheld'), 0.01);
        $this->assertEqualsWithDelta(512.50, (float) $response->json('consulting_fee'), 0.01);
        $this->assertEqualsWithDelta(101987.50, (float) $response->json('net_total'), 0.01);
    }
}
