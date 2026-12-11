<?php

namespace Database\Factories;

use App\Models\Listing;
use App\Models\RawListing;
use App\Models\Source;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<RawListing>
 */
class RawListingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $externalId = (string) fake()->unique()->numberBetween(10_000_000, 99_999_999);

        return [
            'source_id' => Source::factory(),
            'listing_id' => Listing::factory(),
            'external_id' => $externalId,
            'url' => fake()->url(),
            'price' => fake()->numberBetween(300, 1500) * 1000,
            'payload' => [],
            'content_hash' => hash('sha256', $externalId),
            'first_seen_at' => now(),
            'last_seen_at' => now(),
            'is_active' => true,
        ];
    }
}
