<?php

namespace App\DTOs;

class AssetPositionData
{
    public function __construct(
        public readonly string $asset,
        public readonly string $type,
        public readonly float $value
    ) {
    }

    public static function fromArray(array $payload): self
    {
        return new self(
            asset: (string) ($payload['asset'] ?? ''),
            type: (string) ($payload['type'] ?? ''),
            value: (float) ($payload['value'] ?? 0)
        );
    }

    public function toArray(): array
    {
        return [
            'asset' => $this->asset,
            'type' => $this->type,
            'value' => $this->value,
        ];
    }
}
