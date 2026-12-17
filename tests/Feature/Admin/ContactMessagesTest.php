<?php

namespace Tests\Feature\Admin;

use App\Models\Admin;
use App\Models\ContactMessage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class ContactMessagesTest extends TestCase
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

    public function test_super_admin_can_list_and_open_messages(): void
    {
        $superAdmin = $this->admin(Admin::ROLE_SUPER_ADMIN);
        $message = ContactMessage::factory()->create([
            'status' => ContactMessage::STATUS_NEW,
            'name' => 'Sari Dewi',
        ]);

        $this->actingAs($superAdmin, 'admin')
            ->get(route('admin.messages.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Admin/Messages/Index')
                ->where('messages.data.0.id', $message->id)
                ->where('counts.new', 1)
                ->etc());

        $this->actingAs($superAdmin, 'admin')
            ->get(route('admin.messages.show', $message))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Admin/Messages/Show')
                ->where('message.id', $message->id)
                ->where('message.status', ContactMessage::STATUS_READ)
                ->etc());

        $this->assertSame(ContactMessage::STATUS_READ, $message->fresh()->status);
    }

    public function test_warehouse_and_marketing_cannot_open_inbox(): void
    {
        $message = ContactMessage::factory()->create();

        foreach ([Admin::ROLE_WAREHOUSE, Admin::ROLE_MARKETING] as $role) {
            $this->actingAs($this->admin($role), 'admin')
                ->get(route('admin.messages.index'))
                ->assertForbidden();

            $this->actingAs($this->admin($role), 'admin')
                ->get(route('admin.messages.show', $message))
                ->assertForbidden();
        }
    }

    public function test_guest_is_redirected_to_admin_login(): void
    {
        $this->get(route('admin.messages.index'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_super_admin_can_mark_message_replied_and_back(): void
    {
        $superAdmin = $this->admin(Admin::ROLE_SUPER_ADMIN);
        $message = ContactMessage::factory()->create([
            'status' => ContactMessage::STATUS_READ,
        ]);

        $this->actingAs($superAdmin, 'admin')
            ->patch(route('admin.messages.status', $message), [
                'status' => ContactMessage::STATUS_REPLIED,
            ])
            ->assertRedirect(route('admin.messages.index'))
            ->assertSessionHas('toast_success');

        $this->assertSame(ContactMessage::STATUS_REPLIED, $message->fresh()->status);

        $this->actingAs($superAdmin, 'admin')
            ->patch(route('admin.messages.status', $message), [
                'status' => 'tidak-valid',
            ])
            ->assertSessionHasErrors('status');
    }
}
