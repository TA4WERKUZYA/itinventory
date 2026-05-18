<?php

namespace Database\Factories;

use App\Models\Printer;
use App\Models\Office;
use App\Models\PrinterModel;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Printer>
 */
class PrinterFactory extends Factory
{
    protected $model = Printer::class;

    public function definition(): array
    {
        return [
            'office_id' => Office::factory(),
            'printer_model_id' => PrinterModel::factory(),
            'employee_id' => null,
            'serial_number' => strtoupper(fake()->bothify('PR????#######')),
            'inventory_number' => 'PR-' . fake()->unique()->numberBetween(100000, 999999),
            'location' => fake()->boolean(70) ? 'Кабинет ' . fake()->numberBetween(100, 500) : null,
            'ip_address' => fake()->boolean(60) ? fake()->ipv4() : null,
            'network_name' => fake()->boolean(50) ? 'PRINTER-' . strtoupper(fake()->bothify('??###')) : null,
            'service_contract' => fake()->boolean(30) ? fake()->bothify('SC-####-????') : null,
            'purchase_date' => fake()->dateTimeBetween('-5 years', '-1 month'),
            'status' => fake()->randomElement(['active', 'active', 'active', 'repair']),
            'notes' => fake()->boolean(30) ? fake()->sentence(5) : null,
            'created_by' => null,
        ];
    }
}
