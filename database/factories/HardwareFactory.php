<?php

namespace Database\Factories;

use App\Models\Hardware;
use App\Models\Office;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Hardware>
 */
class HardwareFactory extends Factory
{
    protected $model = Hardware::class;

    public function definition(): array
    {
        $types = ['Компьютер', 'Ноутбук', 'Монитор', 'Принтер', 'Сканер', 'Телефон', 'Планшет', 'Другое'];
        $type = fake()->randomElement($types);

        $brands = ['Dell', 'HP', 'Lenovo', 'Asus', 'Acer', 'Apple', 'Samsung', 'Canon', 'Epson', 'Cisco'];
        $brand = fake()->randomElement($brands);

        return [
            'office_id' => Office::factory(),
            'employee_id' => null,
            'type' => $type,
            'name' => $brand . ' ' . fake()->words(2, true),
            'serial_number' => strtoupper(fake()->bothify('SN????#######')),
            'inventory_number' => 'INV-' . fake()->unique()->numberBetween(100000, 999999),
            'description' => fake()->boolean(70) ? fake()->sentence(8) : null,
            'status' => 'available',
            'assigned_at' => null,
            'returned_at' => null,
            'created_by' => null,
        ];
    }
}
