<?php

namespace Database\Factories;

use App\Models\Office;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Office>
 */
class OfficeFactory extends Factory
{
    protected $model = Office::class;

    public function definition(): array
    {
        $city = fake()->city();
        $name = 'Офис ' . $city;

        return [
            'name' => $name,
            'slug' => Str::slug($name . '-' . uniqid()),
            'address' => fake()->streetAddress() . ', ' . $city,
            'description' => fake()->sentence(10),
            'is_active' => true,
        ];
    }
}
