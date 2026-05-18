<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Office;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\PreventRequestForgery::class);
    }

    public function test_admin_can_access_admin_users_index(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('admin.users.index'))
            ->assertOk();
    }

    public function test_non_admin_cannot_access_admin_routes(): void
    {
        $user = User::factory()->create(['role' => 'user']);

        $this->actingAs($user)
            ->get(route('admin.users.index'))
            ->assertForbidden();
    }

    public function test_guest_cannot_access_admin_routes(): void
    {
        $this->get(route('admin.users.index'))
            ->assertRedirect(route('login'));
    }

    public function test_admin_can_access_office_management(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('admin.offices.index'))
            ->assertOk();
    }

    public function test_admin_can_create_office(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $slug = 'new-office-' . uniqid();

        $this->actingAs($admin)
            ->post(route('admin.offices.store'), [
                'name' => 'Новый офис',
                'slug' => $slug,
                'address' => 'ул. Тестовая, 1',
                'is_active' => true,
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('offices', ['slug' => $slug]);
    }
}
