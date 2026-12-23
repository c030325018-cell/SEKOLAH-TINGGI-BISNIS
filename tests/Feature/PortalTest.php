<?php

namespace Tests\Feature;

use App\Models\Startup;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortalTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_portal_pages_are_accessible(): void
    {
        $this->seed();

        $this->get('/')->assertOk()->assertSee('Sekolah Tinggi Bisnis Nusantara');
        $this->get('/profil')->assertOk()->assertSee('Visi');
        $this->get('/program-studi')->assertOk()->assertSee('Manajemen Bisnis');
        $this->get('/fasilitas')->assertOk()->assertSee('Co-Working Space');
        $this->get('/berita')->assertOk()->assertSee('Demo Day Inkubator Bisnis');
        $this->get('/pengumuman')->assertOk()->assertSee('Inkubator Bisnis');
        $this->get('/inkubator')->assertOk()->assertSee('KasirNusa');
    }

    public function test_guest_is_redirected_to_login_when_accessing_admin(): void
    {
        $this->get('/admin/dashboard')->assertRedirect('/login');
        $this->get('/admin/startups')->assertRedirect('/login');
        $this->get('/admin/users')->assertRedirect('/login');
    }

    public function test_editor_is_forbidden_from_accessing_user_management(): void
    {
        $editor = User::factory()->create(['role' => 'editor']);

        $this->actingAs($editor)
            ->get('/admin/dashboard')
            ->assertOk();

        $this->actingAs($editor)
            ->get('/admin/startups')
            ->assertOk();

        $this->actingAs($editor)
            ->get('/admin/news')
            ->assertOk();

        $this->actingAs($editor)
            ->get('/admin/users')
            ->assertForbidden();

        $this->actingAs($editor)
            ->post('/admin/users', [
                'name' => 'Unauthorized',
                'email' => 'unauth@stbn.ac.id',
                'role' => 'editor',
                'password' => 'password123',
            ])
            ->assertForbidden();

        $this->actingAs($editor)
            ->get('/admin/study-programs')
            ->assertForbidden();

        $this->actingAs($editor)
            ->get('/admin/facilities')
            ->assertForbidden();
    }

    public function test_admin_can_manage_users(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get('/admin/users')
            ->assertOk();

        $this->actingAs($admin)
            ->post('/admin/users', [
                'name' => 'Editor Baru',
                'email' => 'editor.baru@stbn.ac.id',
                'role' => 'editor',
                'password' => 'Password123!',
            ])
            ->assertRedirect('/admin/users');

        $this->assertDatabaseHas('users', [
            'email' => 'editor.baru@stbn.ac.id',
            'role' => 'editor',
        ]);
    }

    public function test_startup_incubator_crud_generates_unique_slug_and_renders_public_detail(): void
    {
        $editor = User::factory()->create(['role' => 'editor']);

        $payload = [
            'name' => 'AgroBisnis Digital',
            'product_name' => 'AgroSmart Supply',
            'tagline' => 'Rantai pasok digital hasil tani.',
            'category' => 'Agribisnis',
            'stage' => 'mvp',
            'founder_names' => 'Ridho Karim, Budi Santoso',
            'cohort_year' => '2026',
            'description' => 'Platform distribusi hasil pertanian langsung ke mitra ritel.',
            'is_published' => '1',
        ];

        $this->actingAs($editor)->post('/admin/startups', $payload)->assertRedirect('/admin/startups');
        $this->actingAs($editor)->post('/admin/startups', $payload)->assertRedirect('/admin/startups');

        $this->assertDatabaseHas('startups', ['slug' => 'agrobisnis-digital']);
        $this->assertDatabaseHas('startups', ['slug' => 'agrobisnis-digital-1']);

        $this->get('/inkubator/agrobisnis-digital')
            ->assertOk()
            ->assertSee('AgroSmart Supply');
    }

    public function test_server_side_validation_rejects_invalid_startup_payload(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->post('/admin/startups', [
                'name' => '',
                'product_name' => '',
                'stage' => 'invalid-stage',
            ])
            ->assertSessionHasErrors(['name', 'product_name', 'category', 'stage', 'founder_names', 'cohort_year', 'description']);
    }
}
