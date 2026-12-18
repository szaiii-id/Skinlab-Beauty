<?php

namespace Tests\Feature\Domain;

use App\Models\Admin;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Role matrix for the admin panel: super_admin reaches every area,
 * warehouse is operations-only, marketing is content-only.
 */
class AdminRoleMatrixTest extends TestCase
{
    use RefreshDatabase;

    private function admin(string $role): Admin
    {
        return Admin::create([
            'name' => 'Admin '.$role,
            'email' => $role.'-'.fake()->unique()->numberBetween(1000, 9999).'@example.test',
            'password' => 'password123',
            'role' => $role,
            'is_active' => true,
        ]);
    }

    public function test_warehouse_cannot_open_marketing_area(): void
    {
        $warehouse = $this->admin(Admin::ROLE_WAREHOUSE);

        $this->actingAs($warehouse, 'admin')
            ->get(route('admin.banners.index'))
            ->assertForbidden();
    }

    public function test_marketing_cannot_open_warehouse_area(): void
    {
        $marketing = $this->admin(Admin::ROLE_MARKETING);

        $this->actingAs($marketing, 'admin')
            ->get(route('admin.products.index'))
            ->assertForbidden();
    }

    public function test_super_admin_reaches_both_areas(): void
    {
        $superAdmin = $this->admin(Admin::ROLE_SUPER_ADMIN);

        $this->actingAs($superAdmin, 'admin')
            ->get(route('admin.banners.index'))
            ->assertOk();

        $this->actingAs($superAdmin, 'admin')
            ->get(route('admin.products.index'))
            ->assertOk();
    }

    public function test_marketing_cannot_approve_ban_requests(): void
    {
        $marketing = $this->admin(Admin::ROLE_MARKETING);

        $this->actingAs($marketing, 'admin')
            ->get(route('admin.ban-requests.index'))
            ->assertForbidden();
    }

    public function test_super_admin_can_open_ban_requests(): void
    {
        $superAdmin = $this->admin(Admin::ROLE_SUPER_ADMIN);

        $this->actingAs($superAdmin, 'admin')
            ->get(route('admin.ban-requests.index'))
            ->assertOk();
    }

    public function test_guest_cannot_open_admin_panel(): void
    {
        $this->get(route('admin.products.index'))
            ->assertRedirect(route('admin.login'));
    }
}
