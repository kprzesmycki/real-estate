<?php

namespace Database\Factories;

use App\Enums\ListingStatus;
use App\Enums\PropertyMarket;
use App\Enums\UserStatus;
use App\Models\Listing;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Listing>
 */
class ListingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $area = fake()->randomFloat(2, 25, 120);
        $rooms = max(1, (int) round($area / 25));
        $floorsTotal = fake()->numberBetween(4, 12);

        return [
            'title' => "Mieszkanie {$rooms}-pokojowe, ".fake()->streetName(),
            'price' => (int) round($area * fake()->numberBetween(9000, 16000), -3),
            'area_m2' => $area,
            'rooms' => $rooms,
            'floor' => fake()->numberBetween(0, $floorsTotal),
            'floors_total' => $floorsTotal,
            'year_built' => fake()->numberBetween(1960, 2024),
            'market' => fake()->randomElement(PropertyMarket::cases()),
            'city' => 'Kraków',
            'district' => fake()->randomElement(['Krowodrza', 'Podgórze', 'Nowa Huta', 'Bronowice', 'Prądnik']),
            'street' => fake()->streetName(),
            'description' => fake()->paragraphs(2, true),
            'images' => [],
            'status' => ListingStatus::Active,
            'user_status' => UserStatus::New,
        ];
    }
}
