<?php

namespace App\Integrations;

use App\DTOs\AssetPositionData;
use App\DTOs\BrokerFetchResult;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class BetaBrokerIntegration implements BrokerIntegrationInterface
{
    public function fetchByClientId(int $clientId): BrokerFetchResult
    {
        $start = microtime(true);

        try {
            $response = Http::timeout(7)
                ->acceptJson()
                ->get(sprintf('%s/%d', rtrim((string) config('brokers.beta_url'), '/'), $clientId));

            if ($response->failed()) {
                Log::warning('Beta integration failed with HTTP error', [
                    'client_id' => $clientId,
                    'status' => $response->status(),
                ]);

                return BrokerFetchResult::failure('beta');
            }

            $assets = array_map(
                static fn (array $asset): AssetPositionData => AssetPositionData::fromArray($asset),
                $response->json() ?? []
            );

            return BrokerFetchResult::success('beta', $assets);
        } catch (Throwable $exception) {
            Log::error('Beta integration exception', [
                'client_id' => $clientId,
                'message' => $exception->getMessage(),
            ]);

            return BrokerFetchResult::failure('beta');
        } finally {
            Log::info('Beta integration response time', [
                'client_id' => $clientId,
                'duration_ms' => (int) round((microtime(true) - $start) * 1000),
            ]);
        }
    }
}
