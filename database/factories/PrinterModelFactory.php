<?php

namespace Database\Factories;

use App\Models\PrinterModel;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PrinterModel>
 */
class PrinterModelFactory extends Factory
{
    protected $model = PrinterModel::class;

    public function definition(): array
    {
        $brands = ['HP', 'Canon', 'Epson', 'Brother', 'Xerox', 'Kyocera', 'Samsung'];
        $types = ['laser', 'inkjet', 'mfp'];
        $formats = ['A4', 'A3'];

        return [
            'brand' => fake()->randomElement($brands),
            'model' => fake()->bothify('???-####') . ' ' . fake()->randomElement(['Pro', 'Plus', 'Max', 'Ultra', '']),
            'type' => fake()->randomElement($types),
            'is_color' => fake()->boolean(40),
            'format' => fake()->randomElement($formats),
            'description' => fake()->boolean(50) ? fake()->sentence(6) : null,
        ];
    }
}
