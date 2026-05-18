<?php

namespace Database\Factories;

use App\Models\CartridgeModel;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CartridgeModel>
 */
class CartridgeModelFactory extends Factory
{
    protected $model = CartridgeModel::class;

    public function definition(): array
    {
        $brands = ['HP', 'Canon', 'Epson', 'Brother', 'Xerox', 'Kyocera', 'Samsung'];
        $colors = ['black', 'cyan', 'magenta', 'yellow'];

        return [
            'brand' => fake()->randomElement($brands),
            'model' => fake()->bothify('???-###') . fake()->randomElement(['A', 'X', 'H', '']),
            'color' => fake()->randomElement($colors),
            'resource_pages' => fake()->randomElement([1000, 1500, 2000, 2500, 3000, 5000]),
            'description' => fake()->boolean(50) ? fake()->sentence(6) : null,
        ];
    }
}
