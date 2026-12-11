<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia;
use Tests\TestCase;

class AdminCmsTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<string, string>
     */
    private function heroPayload(): array
    {
        return [
            'eyebrow' => 'Jakarta / Indonesia',
            'line1' => 'Main.',
            'line2' => 'Bertanding.',
            'line3' => 'Terhubung.',
            'description' => 'Klub padel premium dengan enam lapangan.',
            'image' => '/images/court-indoor.avif',
        ];
    }

    public function test_admin_can_open_cms_page(): void
    {
        $admin = User::factory()->create(['role' => UserRole::Admin]);

        $this->actingAs($admin)
            ->get('/admin/cms')
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('Admin/Cms')
            );
    }

    public function test_admin_can_update_hero_and_public_home_uses_it(): void
    {
        $admin = User::factory()->create(['role' => UserRole::Admin]);

        $this->actingAs($admin)
            ->put('/admin/cms/hero', $this->heroPayload())
            ->assertRedirect();

        $this->assertDatabaseHas('site_contents', ['key' => 'hero']);

        $this->get('/')
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('Public/Welcome')
                ->where('content.hero.line1', 'Main.')
                ->where('content.hero.image', '/images/court-indoor.avif')
            );
    }

    public function test_admin_can_update_banner(): void
    {
        $admin = User::factory()->create(['role' => UserRole::Admin]);

        $this->actingAs($admin)
            ->put('/admin/cms/banner', [
                'enabled' => false,
                'text' => 'Libur pemeliharaan 15 Desember.',
                'href' => '/tentang',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('site_contents', ['key' => 'banner']);
    }

    public function test_admin_can_update_rules_and_faqs(): void
    {
        $admin = User::factory()->create(['role' => UserRole::Admin]);

        $this->actingAs($admin)
            ->put('/admin/cms/rules', [
                'items' => [
                    ['title' => 'Sepatu non-marking', 'tag' => 'Wajib', 'detail' => 'Wajib di semua lapangan.'],
                ],
            ])
            ->assertRedirect();

        $this->actingAs($admin)
            ->put('/admin/cms/faqs', [
                'items' => [
                    ['topic' => 'Pembayaran', 'question' => 'Bayar pakai QRIS?', 'answer' => 'Bisa.'],
                ],
            ])
            ->assertRedirect();

        $this->get('/tentang')
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('Public/About')
                ->where('content.rules.items.0.title', 'Sepatu non-marking')
                ->where('content.faqs.items.0.question', 'Bayar pakai QRIS?')
            );
    }

    public function test_invalid_hero_payload_is_rejected(): void
    {
        $admin = User::factory()->create(['role' => UserRole::Admin]);

        $this->actingAs($admin)
            ->put('/admin/cms/hero', ['line1' => 'Main.'])
            ->assertSessionHasErrors(['eyebrow', 'line2', 'line3', 'description', 'image']);
    }

    public function test_guest_cannot_update_content(): void
    {
        $this->put('/admin/cms/hero', $this->heroPayload())
            ->assertRedirect('/login');
    }

    public function test_unknown_section_returns_not_found(): void
    {
        $admin = User::factory()->create(['role' => UserRole::Admin]);

        $this->actingAs($admin)
            ->put('/admin/cms/unknown', [])
            ->assertNotFound();
    }
}
