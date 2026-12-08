<?php

namespace Tests\Feature;

use App\Models\Pengguna;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_root_menampilkan_beranda_publik_untuk_guest(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Laporkan', false)
            ->assertSee('Pelanggaran', false)
            ->assertSee('Masuk')
            ->assertDontSee('id="acme-hero"', false);
    }

    public function test_root_redirects_authenticated_user_to_dashboard(): void
    {
        $this->actingAs(Pengguna::factory()->create())
            ->get('/')
            ->assertRedirect(route('dashboard'));
    }

    public function test_landing_route_tidak_tersedia(): void
    {
        $this->get('/landing')->assertNotFound();
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
    }

    public function test_guest_yang_mencoba_lapor_diarahkan_ke_login(): void
    {
        $this->get(route('pelanggaran.create'))->assertRedirect(route('login'));
    }
}
