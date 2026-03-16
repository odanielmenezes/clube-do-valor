<?php

namespace App\Integrations;

use App\DTOs\AssetPositionData;
use App\DTOs\BrokerFetchResult;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class AlphaBrokerIntegration implements BrokerIntegrationInterface
{
    public function fetchByClientId(int $clientId): BrokerFetchResult
    {
        $start = microtime(true);

        try {
            $response = Http::timeout(5)
                ->acceptJson()
                ->get(config('brokers.alpha_url'), ['client_id' => $clientId]);

            if ($response->failed()) {
                Log::warning('Alpha integration failed with HTTP error', [
                    'client_id' => $clientId,
                    'status' => $response->status(),
                ]);

                return BrokerFetchResult::failure('alpha');
            }

            $assets = array_map(
                static fn (array $asset): AssetPositionData => AssetPositionData::fromArray($asset),
                $response->json() ?? []
            );

            return BrokerFetchResult::success('alpha', $assets);
        } catch (Throwable $exception) {
            Log::error('Alpha integration exception', [
                'client_id' => $clientId,
                'message' => $exception->getMessage(),
            ]);

            return BrokerFetchResult::failure('alpha');
        } finally {
            Log::info('Alpha integration response time', [
                'client_id' => $clientId,
                'duration_ms' => (int) round((microtime(true) - $start) * 1000),
            ]);
        }
    }
}
