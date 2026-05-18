<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Employee;
use App\Models\Hardware;
use App\Models\Office;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HardwareManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_hardware_can_be_assigned_to_employee(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $office = Office::factory()->create();
        $employee = Employee::factory()->create(['office_id' => $office->id]);
        $hardware = Hardware::factory()->create([
            'office_id' => $office->id,
            'status' => 'available',
            'employee_id' => null,
        ]);

        $hardware->assignTo($employee, 'Тестовое назначение');
        $hardware->refresh();

        $this->assertNotNull($hardware->employee_id);
        $this->assertEquals($employee->id, $hardware->employee_id);
        $this->assertEquals('active', $hardware->status);
        $this->assertNotNull($hardware->assigned_at);

        $assignment = $hardware->assignments()->first();
        $this->assertNotNull($assignment);
        $this->assertEquals($employee->id, $assignment->employee_id);
        $this->assertEquals('Тестовое назначение', $assignment->notes);
    }

    public function test_assigned_hardware_cannot_be_reassigned_without_unassign(): void
    {
        $office = Office::factory()->create();
        $employee1 = Employee::factory()->create(['office_id' => $office->id]);
        $employee2 = Employee::factory()->create(['office_id' => $office->id]);
        $hardware = Hardware::factory()->create([
            'office_id' => $office->id,
            'status' => 'available',
        ]);

        $hardware->assignTo($employee1);

        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('Техника уже привязана к сотруднику');

        $hardware->assignTo($employee2);
    }

    public function test_hardware_can_be_unassigned(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        auth()->login($admin);

        $office = Office::factory()->create();
        $employee = Employee::factory()->create(['office_id' => $office->id]);
        $hardware = Hardware::factory()->create([
            'office_id' => $office->id,
            'status' => 'available',
        ]);

        $hardware->assignTo($employee);
        $hardware->unassign('Возврат по заявке');
        $hardware->refresh();

        $this->assertNull($hardware->employee_id);
        $this->assertEquals('available', $hardware->status);
        $this->assertNotNull($hardware->returned_at);

        $assignment = $hardware->assignments()->first();
        $this->assertNotNull($assignment->returned_at);
        $this->assertEquals('Возврат по заявке', $assignment->notes);
    }

    public function test_unassign_throws_when_hardware_not_assigned(): void
    {
        $hardware = Hardware::factory()->create(['status' => 'available']);

        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('Техника не привязана к сотруднику');

        $hardware->unassign();
    }

    public function test_hardware_status_badge_and_label(): void
    {
        $hardware = new Hardware(['status' => 'active']);
        $this->assertEquals('bg-green-100 text-green-800', $hardware->status_badge_class);
        $this->assertEquals('Назначена', $hardware->status_label);

        $hardware->status = 'repair';
        $this->assertEquals('bg-yellow-100 text-yellow-800', $hardware->status_badge_class);
        $this->assertEquals('В ремонте', $hardware->status_label);
    }
}
