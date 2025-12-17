<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\{Country, City, Hotel, Client, Employee, Tour, Service};
use Faker\Factory as Faker;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $countries = \App\Models\Country::factory(15)->create();
        $cities = \App\Models\City::factory(40)->create();
        $hotels = \App\Models\Hotel::factory(25)->create();
        $clients = \App\Models\Client::factory(30)->create();
        $employees = \App\Models\Employee::factory(10)->create();

        // Жүрсінбаева Мерейді қосу
        \App\Models\Employee::create([
            'full_name' => 'Жүрсінбаева Мерей',
            'position' => 'Бас директор',
            'salary' => 950000,
        ]);

        $tours = \App\Models\Tour::factory(50)->create();

        $services = \App\Models\Service::insert([
            ['name' => 'Әуежайдан қарсы алу', 'price' => 10000],
            ['name' => 'Экскурсия', 'price' => 15000],
            ['name' => 'Сақтандыру', 'price' => 5000],
            ['name' => 'VIP көлік', 'price' => 20000],
        ]);
    }

}
