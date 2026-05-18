<?php

namespace Database\Factories;

use App\Models\Cartridge;
use App\Models\Office;
use App\Models\CartridgeModel;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Cartridge>
 */
class CartridgeFactory extends Factory
{
    protected $model = Cartridge::class;

    public function definition(): array
    {
        return [
            'office_id' => Office::factory(),
            'cartridge_model_id' => CartridgeModel::factory(),
            'quantity' => fake()->numberBetween(0, 20),
            'minimum_stock' => fake()->numberBetween(1, 5),
            'location' => fake()->boolean(70) ? 'Склад ' . fake()->numberBetween(1, 5) : null,
            'notes' => fake()->boolean(30) ? fake()->sentence(5) : null,
            'created_by' => null,
        ];
    }
}
