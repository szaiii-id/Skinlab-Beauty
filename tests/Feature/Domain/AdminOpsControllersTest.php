<?php

namespace Tests\Feature\Domain;

use App\Models\Admin;
use App\Models\Brand;
use App\Models\Category;
use App\Models\ProductVariant;
use App\Models\PromoBanner;
use App\Models\StockHistory;
use App\Models\StockOpname;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * Admin operations controllers without prior coverage:
 * stock-opname lifecycle (snapshot → draft → finalize →
 * guarded delete), staff account safety rules, banner CRUD
 * with variant sync, customer notification endpoints, and
 * product upload validation.
 */
class AdminOpsControllersTest extends TestCase
{
    use RefreshDatabase;

    private function admin(string $role = Admin::ROLE_SUPER_ADMIN): Admin
    {
        return Admin::create([
            'name' => 'Admin '.$role,
            'email' => $role.'-'.fake()->unique()->numberBetween(10000, 99999).'@example.test',
            'password' => Hash::make('password123'),
            'role' => $role,
            'is_active' => true,
        ]);
    }

    public function test_stock_opname_full_lifecycle_snapshot_draft_finalize(): void
    {
        $this->actingAs($this->admin(), 'admin');
        $variantA = ProductVariant::factory()->create(['stock' => 10]);
        $variantB = ProductVariant::factory()->create(['stock' => 5]);

        $this->post(route('admin.stock-opname.store'))
            ->assertRedirect();

        $opname = StockOpname::first();
        $this->assertSame('processing', $opname->status);
        $this->assertCount(2, $opname->items);
        $this->assertSame(
            10,
            (int) $opname->items()->where('product_variant_id', $variantA->id)->first()->system_qty
        );

        $itemA = $opname->items()->where('product_variant_id', $variantA->id)->first();

        // Draft save must not touch master stock yet.
        $this->put(route('admin.stock-opname.update', $opname->id), [
            'items' => [$itemA->id => 8],
        ])->assertRedirect();
        $this->assertSame(10, $variantA->fresh()->stock);
        $this->assertSame(8, (int) $itemA->fresh()->physical_qty);

        // Finish: A corrected 10 → 8 in master stock with history;
        // B left uncounted (null) counts as matching system qty.
        $this->post(route('admin.stock-opname.finish', $opname->id), [
            'items' => [$itemA->id => 8],
        ])->assertRedirect(route('admin.stock-opname.index'));

        $this->assertSame(8, $variantA->fresh()->stock);
        $this->assertSame(5, $variantB->fresh()->stock);
        $this->assertSame('completed', $opname->fresh()->status);
        $this->assertSame(1, StockHistory::where('product_variant_id', $variantA->id)->count());
        $this->assertSame(-2, (int) StockHistory::where('product_variant_id', $variantA->id)->first()->qty_change);

        // Finishing again is rejected; deleting a completed session is guarded.
        $this->post(route('admin.stock-opname.finish', $opname->id))
            ->assertSessionHasErrors();
        $this->delete(route('admin.stock-opname.destroy', $opname->id))
            ->assertSessionHasErrors();
        $this->assertNotNull($opname->fresh());
    }

    public function test_stock_opname_processing_session_can_be_deleted(): void
    {
        $this->actingAs($this->admin(), 'admin');
        ProductVariant::factory()->create();

        $this->post(route('admin.stock-opname.store'));
        $opname = StockOpname::first();

        $this->delete(route('admin.stock-opname.destroy', $opname->id))
            ->assertRedirect();
        $this->assertNull(StockOpname::find($opname->id));
    }

    public function test_staff_crud_and_self_protection_rules(): void
    {
        $super = $this->admin();
        $this->actingAs($super, 'admin');

        $this->post(route('admin.staff.store'), [
            'name' => 'Staff Baru',
            'email' => 'baru@example.test',
            'role' => 'warehouse',
            'password' => 'secret123',
        ])->assertRedirect(route('admin.staff.index'));

        $staff = Admin::where('email', 'baru@example.test')->first();
        $this->assertNotNull($staff);
        $this->assertTrue(Hash::check('secret123', $staff->password));

        // Duplicate email & invalid role are validation errors.
        $this->post(route('admin.staff.store'), [
            'name' => 'Duplikat',
            'email' => 'baru@example.test',
            'role' => 'warehouse',
            'password' => 'secret123',
        ])->assertSessionHasErrors('email');

        $this->post(route('admin.staff.store'), [
            'name' => 'Role Aneh',
            'email' => 'aneh@example.test',
            'role' => 'root',
            'password' => 'secret123',
        ])->assertSessionHasErrors('role');

        // Self-protection: cannot demote, deactivate, or delete self.
        $this->put(route('admin.staff.update', $super->id), [
            'name' => $super->name,
            'email' => $super->email,
            'role' => 'warehouse',
        ])->assertSessionHasErrors('role');

        $this->patch(route('admin.staff.toggle', $super->id))
            ->assertSessionHasErrors();
        $this->assertTrue((bool) $super->fresh()->is_active);

        $this->delete(route('admin.staff.destroy', $super->id))
            ->assertSessionHasErrors();
        $this->assertNotNull($super->fresh());

        // Toggle + delete another staff member works.
        $this->patch(route('admin.staff.toggle', $staff->id))->assertRedirect();
        $this->assertFalse((bool) $staff->fresh()->is_active);

        $this->delete(route('admin.staff.destroy', $staff->id))->assertRedirect();
        $this->assertNull(Admin::find($staff->id));
    }

    public function test_banner_store_syncs_variant_discounts_and_toggle_delete(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin(), 'admin');
        $variant = ProductVariant::factory()->create(['price' => 100000]);

        $this->post(route('admin.banners.store'), [
            'title' => 'Promo 12.12',
            'subtitle' => 'Diskon akhir tahun',
            'image' => UploadedFile::fake()->image('banner.jpg'),
            'start_date' => now()->subDay()->toDateString(),
            'end_date' => now()->addDays(5)->toDateString(),
            'variants' => [[
                'id' => $variant->id,
                'discount_type' => 'percent',
                'discount_value' => 30,
            ]],
        ], [
            'Accept' => 'text/html',
        ])->assertRedirect();

        $banner = PromoBanner::where('title', 'Promo 12.12')->first();
        $this->assertNotNull($banner);
        $this->assertSame(1, $banner->variants()->count());
        $this->assertSame(30, (int) $banner->variants()->first()->pivot->discount_value);

        $this->post(route('admin.banners.toggle', $banner->id))->assertRedirect();
        $this->assertFalse((bool) $banner->fresh()->is_active);

        $this->delete(route('admin.banners.destroy', $banner->id))->assertRedirect();
        $this->assertNull(PromoBanner::find($banner->id));
    }

    public function test_banner_store_requires_image_and_valid_variant_ids(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin(), 'admin');

        $this->post(route('admin.banners.store'), [
            'title' => 'Tanpa Gambar',
        ])->assertSessionHasErrors('image');

        $this->post(route('admin.banners.store'), [
            'title' => 'Varian Hantu',
            'image' => UploadedFile::fake()->image('banner.jpg'),
            'variants' => [[
                'id' => 999999,
                'discount_type' => 'percent',
                'discount_value' => 10,
            ]],
        ])->assertSessionHasErrors('variants.0.id');
    }

    public function test_notification_endpoints_are_scoped_to_owner(): void
    {

        $user = User::factory()->create();
        $other = User::factory()->create();

        $user->notify(new class extends Notification
        {
            public function via($notifiable)
            {
                return ['database'];
            }

            public function toArray($notifiable)
            {
                return ['title' => 'Halo', 'message' => 'Pesan uji'];
            }
        });
        $other->notify(new class extends Notification
        {
            public function via($notifiable)
            {
                return ['database'];
            }

            public function toArray($notifiable)
            {
                return ['title' => 'Milik orang lain'];
            }
        });

        $this->actingAs($user);

        $response = $this->getJson(route('notifications.index'));
        $response->assertOk();
        $response->assertJsonPath('unread_count', 1);
        $response->assertJsonCount(1, 'notifications');

        $own = DatabaseNotification::where('notifiable_id', $user->id)->first();
        $foreign = DatabaseNotification::where('notifiable_id', $other->id)->first();

        // Marking a foreign notification must not touch it.
        $this->postJson(route('notifications.read', $foreign->id))
            ->assertOk();
        $this->assertNull($foreign->fresh()->read_at);

        $this->postJson(route('notifications.read', $own->id))->assertOk();
        $this->assertNotNull($own->fresh()->read_at);

        // readAll + clear affect only the caller's notifications.
        $this->post(route('notifications.readAll'))->assertRedirect();
        $this->delete(route('notifications.clear'))->assertRedirect();
        $this->assertSame(0, DatabaseNotification::where('notifiable_id', $user->id)->count());
        $this->assertSame(1, DatabaseNotification::where('notifiable_id', $other->id)->count());
    }

    public function test_product_store_rejects_non_image_thumbnail_and_oversized_upload(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin(), 'admin');

        $brand = Brand::factory()->create();
        $category = Category::factory()->create();

        $payload = [
            'name' => 'Produk Uji',
            'description' => 'Deskripsi uji',
            'brand_id' => $brand->id,
            'category_id' => $category->id,
            'variants' => [[
                'volume' => '30ml',
                'price' => 50000,
                'stock' => 3,
                'sku' => 'UJI-001',
            ]],
        ];

        $this->post(route('admin.products.store'), $payload + [
            'thumbnail' => UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf'),
        ])->assertSessionHasErrors('thumbnail');

        $this->post(route('admin.products.store'), $payload + [
            'thumbnail' => UploadedFile::fake()->image('besar.jpg')->size(3000),
        ])->assertSessionHasErrors('thumbnail');
    }
}
