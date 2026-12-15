<?php

namespace Tests\Feature\Domain;

use App\Enums\OrderStatus;

use App\Models\Order;
use App\Models\User;
use App\Models\UserAddress;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Ownership rules must be enforced consistently. Order and address
 * policies are the single source of truth; controllers translate a
 * denial into the same 404 responses they returned when scoping was
 * done by hand per query.
 */
class PolicyOwnershipTest extends TestCase
{
    use RefreshDatabase;

    public function test_gate_allows_owner_and_denies_other_user_for_order(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $order = Order::factory()->for($owner)->create();

        $this->assertTrue($owner->can('view', $order));
        $this->assertTrue($owner->can('update', $order));
        $this->assertFalse($other->can('view', $order));
        $this->assertFalse($other->can('update', $order));
    }

    public function test_gate_allows_owner_and_denies_other_user_for_address(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $address = UserAddress::factory()->for($owner)->create();

        $this->assertTrue($owner->can('view', $address));
        $this->assertTrue($owner->can('update', $address));
        $this->assertTrue($owner->can('delete', $address));
        $this->assertFalse($other->can('view', $address));
        $this->assertFalse($other->can('update', $address));
        $this->assertFalse($other->can('delete', $address));
    }

    public function test_complete_rejects_other_users_order_with_404(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $order = Order::factory()->for($owner)->create(['order_status' => 'shipped']);

        $this->actingAs($other)
            ->post(route('orders.complete', $order->id))
            ->assertNotFound();

        $this->assertSame(OrderStatus::Shipped, $order->fresh()->order_status);
    }

    public function test_owner_can_complete_shipped_order(): void
    {
        $owner = User::factory()->create();
        $order = Order::factory()->for($owner)->create(['order_status' => 'shipped']);

        $this->actingAs($owner)
            ->post(route('orders.complete', $order->id))
            ->assertSessionHas('toast_success');

        $this->assertSame(OrderStatus::Completed, $order->fresh()->order_status);
    }

    public function test_address_update_by_other_user_returns_404_and_changes_nothing(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $address = UserAddress::factory()->for($owner)->create([
            'receiver_name' => 'Pemilik Asli',
        ]);

        $this->actingAs($other)
            ->putJson('/api/addresses/'.$address->id, ['receiver_name' => 'Peretas'])
            ->assertNotFound()
            ->assertJson(['success' => false, 'message' => 'Address not found']);

        $this->assertSame('Pemilik Asli', $address->fresh()->receiver_name);
    }

    public function test_address_update_by_owner_succeeds(): void
    {
        $owner = User::factory()->create();
        $address = UserAddress::factory()->for($owner)->create();

        $this->actingAs($owner)
            ->putJson('/api/addresses/'.$address->id, ['receiver_name' => 'Nama Baru'])
            ->assertOk()
            ->assertJson(['success' => true]);

        $this->assertSame('Nama Baru', $address->fresh()->receiver_name);
    }

    public function test_address_delete_by_other_user_returns_404(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $address = UserAddress::factory()->for($owner)->create();

        $this->actingAs($other)
            ->deleteJson('/api/addresses/'.$address->id)
            ->assertNotFound()
            ->assertJson(['success' => false, 'message' => 'Address not found']);

        $this->assertNotSoftDeleted($address);
    }

    public function test_set_default_by_other_user_returns_404(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $address = UserAddress::factory()->for($owner)->create(['is_default' => false]);

        $this->actingAs($other)
            ->patchJson('/api/addresses/'.$address->id.'/set-default')
            ->assertNotFound()
            ->assertJson(['success' => false, 'message' => 'Address not found']);

        $this->assertFalse((bool) $address->fresh()->is_default);
    }
}
