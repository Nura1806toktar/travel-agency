<?php

namespace Database\Factories;

use App\Models\City;
use Illuminate\Database\Eloquent\Factories\Factory;


class HotelFactory extends Factory
{
    public function definition(): array
    {
        return [
            'city_id' => City::inRandomOrder()->first()->id ?? City::factory(),
            'name' => $this->faker->company().' Hotel',
            'stars' => $this->faker->numberBetween(3, 5),
            'price_per_night' => $this->faker->numberBetween(15000, 90000),
        ];
    }
}
