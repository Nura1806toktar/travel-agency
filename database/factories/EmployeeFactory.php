<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class EmployeeFactory extends Factory
{
    public function definition(): array
    {
        return [
            'full_name' => $this->faker->name(),
            'position' => $this->faker->randomElement(['Менеджер', 'Бас маман', 'Тур кеңесшісі']),
            'salary' => $this->faker->numberBetween(300000, 700000),
        ];
    }
}
