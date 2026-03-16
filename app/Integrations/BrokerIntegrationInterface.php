<?php

namespace App\Integrations;

use App\DTOs\BrokerFetchResult;

interface BrokerIntegrationInterface
{
    public function fetchByClientId(int $clientId): BrokerFetchResult;
}
