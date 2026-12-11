<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\AddOn;
use App\Models\Court;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Inertia\Testing\AssertableInertia;
use Tests\TestCase;

class CourtsAdminTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_courts_page(): void
    {
        $admin = User::factory()->create(['role' => UserRole::Admin]);
        Court::factory()->count(2)->create();
        AddOn::factory()->create();

        $this->actingAs($admin)
            ->get(route('admin.courts'))
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('Admin/Courts/Index')
                ->has('courts', 2)
                ->has('addOns', 1));
    }

    public function test_admin_can_create_and_update_a_court_with_rates(): void
    {
        $admin = User::factory()->create(['role' => UserRole::Admin]);

        $this->actingAs($admin)
            ->post(route('admin.courts.store'), [
                'name' => 'Court G',
                'slug' => '',
                'type' => 'indoor',
                'image' => '/images/court-indoor.avif',
                'description' => 'Lapangan uji.',
                'price_offpeak' => 200000,
                'price_peak' => 260000,
                'price_weekend' => 280000,
                'sort_order' => 7,
            ])
            ->assertRedirect();

        $court = Court::query()->where('slug', 'court-g')->firstOrFail();

        $this->assertSame('available', $court->status->value);

        $this->actingAs($admin)
            ->put(route('admin.courts.update', $court), [
                'name' => 'Court G',
                'slug' => 'court-g',
                'type' => 'outdoor',
                'image' => '/images/court-outdoor.avif',
                'description' => 'Lapangan uji.',
                'price_offpeak' => 120000,
                'price_peak' => 160000,
                'price_weekend' => 180000,
                'sort_order' => 7,
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('courts', [
            'id' => $court->id,
            'type' => 'outdoor',
            'price_peak' => 160000,
        ]);
    }

    public function test_admin_can_upload_a_court_photo(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create(['role' => UserRole::Admin]);

        $this->actingAs($admin)
            ->post(route('admin.courts.store'), $this->courtPayload([
                'image' => null,
                'image_file' => UploadedFile::fake()->image('court-h.jpg'),
            ]))
            ->assertRedirect();

        $court = Court::query()->where('slug', 'court-h')->firstOrFail();

        $this->assertStringStartsWith('/storage/courts/', $court->image);
        Storage::disk('public')->assertExists(Str::after($court->image, '/storage/'));
    }

    public function test_admin_can_override_hourly_rates(): void
    {
        $admin = User::factory()->create(['role' => UserRole::Admin]);
        $court = Court::factory()->create();

        $payload = $this->courtPayload([
            'name' => $court->name,
            'slug' => $court->slug,
            'sort_order' => $court->sort_order,
        ]);

        $payload['rates'] = [
            [
                'day_type' => 'weekend',
                'start_time' => '07:00',
                'end_time' => '12:00',
                'price' => 300000,
            ],
        ];

        $this->actingAs($admin)
            ->put(route('admin.courts.update', $court), $payload)
            ->assertRedirect();

        $this->assertDatabaseHas('court_rates', [
            'court_id' => $court->id,
            'day_type' => 'weekend',
            'start_time' => '07:00',
            'price' => 300000,
        ]);

        $payload['rates'] = [
            [
                'day_type' => 'weekday',
                'start_time' => '18:00',
                'end_time' => '23:00',
                'price' => 350000,
            ],
        ];

        $this->actingAs($admin)
            ->put(route('admin.courts.update', $court), $payload)
            ->assertRedirect();

        $this->assertSame(1, $court->rates()->count());
        $this->assertDatabaseHas('court_rates', [
            'court_id' => $court->id,
            'day_type' => 'weekday',
            'price' => 350000,
        ]);

        $payload['rates'][0]['day_type'] = 'holiday';

        $this->actingAs($admin)
            ->put(route('admin.courts.update', $court), $payload)
            ->assertSessionHasErrors('rates.0.day_type');
    }

    public function test_overlapping_or_inverted_rate_rows_are_rejected(): void
    {
        $admin = User::factory()->create(['role' => UserRole::Admin]);
        $court = Court::factory()->create();

        $payload = $this->courtPayload([
            'name' => $court->name,
            'slug' => $court->slug,
            'sort_order' => $court->sort_order,
        ]);

        $payload['rates'] = [
            [
                'day_type' => 'weekday',
                'start_time' => '07:00',
                'end_time' => '12:00',
                'price' => 100000,
            ],
            [
                'day_type' => 'weekday',
                'start_time' => '11:00',
                'end_time' => '15:00',
                'price' => 150000,
            ],
        ];

        $this->actingAs($admin)
            ->put(route('admin.courts.update', $court), $payload)
            ->assertSessionHasErrors('rates.1.start_time');

        $payload['rates'] = [
            [
                'day_type' => 'weekend',
                'start_time' => '12:00',
                'end_time' => '12:00',
                'price' => 100000,
            ],
        ];

        $this->actingAs($admin)
            ->put(route('admin.courts.update', $court), $payload)
            ->assertSessionHasErrors('rates.0.end_time');

        $this->assertSame(0, $court->rates()->count());
    }

    public function test_admin_can_toggle_maintenance_and_delete_a_court(): void
    {
        $admin = User::factory()->create(['role' => UserRole::Admin]);
        $court = Court::factory()->create();

        $this->actingAs($admin)
            ->patch(route('admin.courts.status', $court))
            ->assertRedirect();

        $this->assertSame('maintenance', $court->refresh()->status->value);

        $this->actingAs($admin)
            ->delete(route('admin.courts.destroy', $court))
            ->assertRedirect();

        $this->assertModelMissing($court);
    }

    public function test_admin_can_manage_add_ons(): void
    {
        $admin = User::factory()->create(['role' => UserRole::Admin]);

        $this->actingAs($admin)
            ->post(route('admin.add-ons.store'), [
                'name' => 'Sewa sepatu',
                'category' => 'rental',
                'price' => 25000,
                'unit' => 'per sesi',
                'stock' => 10,
            ])
            ->assertRedirect();

        $addOn = AddOn::query()->where('name', 'Sewa sepatu')->firstOrFail();
        $this->assertTrue($addOn->is_active);

        $this->actingAs($admin)
            ->put(route('admin.add-ons.update', $addOn), [
                'name' => 'Sewa sepatu',
                'category' => 'rental',
                'price' => 30000,
                'unit' => 'per sesi',
                'stock' => 8,
            ])
            ->assertRedirect();

        $this->assertSame(30000, $addOn->refresh()->price);

        $this->actingAs($admin)
            ->patch(route('admin.add-ons.toggle', $addOn))
            ->assertRedirect();

        $this->assertFalse($addOn->refresh()->is_active);
    }

    public function test_customer_cannot_manage_courts(): void
    {
        $customer = User::factory()->create(['role' => UserRole::Customer]);

        $this->actingAs($customer)
            ->get(route('admin.courts'))
            ->assertForbidden();

        $this->actingAs($customer)
            ->post(route('admin.courts.store'), [])
            ->assertForbidden();
    }

    public function test_public_pricing_page_uses_courts_and_active_add_ons(): void
    {
        Court::factory()->create([
            'name' => 'Court A',
            'slug' => 'court-a',
            'type' => 'indoor',
            'price_offpeak' => 180000,
            'price_peak' => 240000,
            'price_weekend' => 260000,
            'sort_order' => 1,
        ]);

        AddOn::factory()->create(['name' => 'Sewa raket', 'is_active' => true]);
        AddOn::factory()->create(['name' => 'Item nonaktif', 'is_active' => false]);

        $this->get(route('pricing.index'))
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('Public/Pricing')
                ->has('courts', 1)
                ->where('courts.0.name', 'Court A')
                ->where('courts.0.price_peak', 240000)
                ->has('addOns', 1)
                ->where('addOns.0.name', 'Sewa raket')
            );
    }

    public function test_public_court_page_resolves_slug_and_flags_maintenance(): void
    {
        Court::factory()->create([
            'name' => 'Court B',
            'slug' => 'court-b',
            'status' => 'maintenance',
        ]);

        $this->get(route('courts.show', 'court-b'))
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('Public/CourtDetail')
                ->where('courtData.name', 'Court B')
                ->where('courtData.status', 'maintenance')
            );

        $this->get('/lapangan/tidak-ada')->assertNotFound();
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function courtPayload(array $overrides = []): array
    {
        return [
            'name' => 'Court H',
            'slug' => 'court-h',
            'type' => 'indoor',
            'description' => 'Lapangan uji.',
            'price_offpeak' => 180000,
            'price_peak' => 240000,
            'price_weekend' => 260000,
            'sort_order' => 8,
            ...$overrides,
        ];
    }
}
