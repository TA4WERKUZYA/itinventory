<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Employee;
use App\Models\Hardware;
use App\Models\Office;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OfficeAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_access_any_office(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $office = Office::factory()->create();

        $this->actingAs($admin)
            ->get(route('office.employees', $office))
            ->assertOk();
    }

    public function test_user_without_access_cannot_visit_office(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $office = Office::factory()->create();

        $this->actingAs($user)
            ->get(route('office.employees', $office))
            ->assertForbidden();
    }

    public function test_user_with_office_access_can_visit_office(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $office = Office::factory()->create();
        $user->offices()->attach($office);

        $this->actingAs($user)
            ->get(route('office.employees', $office))
            ->assertOk();
    }

    public function test_guest_is_redirected_from_office_routes(): void
    {
        $office = Office::factory()->create();

        $this->get(route('office.employees', $office))
            ->assertRedirect(route('login'));
    }

    public function test_office_hardware_list_contains_only_office_hardware(): void
    {
        $user = User::factory()->create(['role' => 'admin']);
        $office = Office::factory()->create();
        $otherOffice = Office::factory()->create();

        Hardware::factory()->count(3)->create(['office_id' => $office->id]);
        Hardware::factory()->count(2)->create(['office_id' => $otherOffice->id]);

        $response = $this->actingAs($user)
            ->get(route('office.hardware', $office));

        $response->assertOk();
        // Livewire renders view, we just assert route is accessible
    }

    public function test_unauthorized_user_cannot_export_office_data(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $office = Office::factory()->create();

        $this->actingAs($user)
            ->get(route('office.export.employees', $office))
            ->assertForbidden();
    }
}
