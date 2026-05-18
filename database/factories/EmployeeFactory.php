<?php

namespace Database\Factories;

use App\Models\Employee;
use App\Models\Office;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Employee>
 */
class EmployeeFactory extends Factory
{
    protected $model = Employee::class;

    public function definition(): array
    {
        $departments = ['IT', 'Бухгалтерия', 'HR', 'Продажи', 'Маркетинг', 'Производство', 'Логистика', 'Юридический'];
        $positions = ['Менеджер', 'Специалист', 'Инженер', 'Аналитик', 'Директор', 'Стажер', 'Ведущий специалист', 'Консультант'];

        return [
            'office_id' => Office::factory(),
            'full_name' => fake()->name('male'),
            'login' => fake()->unique()->userName(),
            'position' => fake()->randomElement($positions),
            'department' => fake()->randomElement($departments),
            'phone' => fake()->phoneNumber(),
            'address' => fake()->streetAddress(),
            'building' => fake()->buildingNumber(),
            'room' => fake()->numberBetween(100, 999),
            'pc_name' => 'PC-' . strtoupper(fake()->bothify('??###')),
            'vm_name' => fake()->boolean(30) ? 'VM-' . strtoupper(fake()->bothify('??###')) : null,
            'network_socket' => fake()->boolean(70) ? 'SW-' . fake()->numberBetween(1, 48) : null,
            'created_by' => null,
        ];
    }
}
