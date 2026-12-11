<?php

namespace App\Sources\Data;

use App\Enums\PropertyMarket;

final readonly class ListingData
{
    /**
     * @param  list<string>  $images
     * @param  array<string, mixed>  $payload
     */
    public function __construct(
        public string $externalId,
        public string $url,
        public string $title,
        public ?int $price = null,
        public ?float $areaM2 = null,
        public ?int $rooms = null,
        public ?int $floor = null,
        public ?int $floorsTotal = null,
        public ?int $yearBuilt = null,
        public ?PropertyMarket $market = null,
        public ?string $city = null,
        public ?string $district = null,
        public ?string $street = null,
        public ?string $description = null,
        public array $images = [],
        public array $payload = [],
    ) {}

    public function contentHash(): string
    {
        $data = get_object_vars($this);
        unset($data['payload']);

        return hash('sha256', json_encode($data, JSON_THROW_ON_ERROR));
    }
}
