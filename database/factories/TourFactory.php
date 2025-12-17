<?php

namespace Database\Factories;

use App\Models\{Country, City, Hotel};
use Illuminate\Database\Eloquent\Factories\Factory;

class TourFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => $this->faker->sentence(3),
            'country_id' => Country::inRandomOrder()->first()->id ?? Country::factory(),
            'city_id' => City::inRandomOrder()->first()->id ?? City::factory(),
            'hotel_id' => Hotel::inRandomOrder()->first()->id ?? Hotel::factory(),
            'start_date' => $this->faker->dateTimeBetween('now', '+3 months'),
            'end_date' => $this->faker->dateTimeBetween('+3 months', '+6 months'),
            'price' => $this->faker->numberBetween(250000, 1500000),
        ];
    }
}
