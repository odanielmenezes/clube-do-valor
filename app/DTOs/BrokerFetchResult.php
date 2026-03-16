<?php

namespace App\DTOs;

class BrokerFetchResult
{
    /**
     * @param AssetPositionData[] $assets
     */
    public function __construct(
        public readonly string $broker,
        public readonly array $assets,
        public readonly bool $failed = false
    ) {
    }

    public static function success(string $broker, array $assets): self
    {
        return new self(
            broker: $broker,
            assets: $assets,
            failed: false
        );
    }

    public static function failure(string $broker): self
    {
        return new self(
            broker: $broker,
            assets: [],
            failed: true
        );
    }
}
