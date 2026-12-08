<?php

namespace Tests\Feature\Auth;

use App\Models\Pengguna;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_can_be_rendered(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Masuk ke Sistem');
    }

    public function test_user_can_log_in_with_valid_credentials(): void
    {
        $pengguna = Pengguna::factory()->create([
            'email' => 'guru@example.com',
            'password' => Hash::make('rahasia123'),
        ]);

        $this->post(route('login'), [
            'email' => $pengguna->email,
            'password' => 'rahasia123',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($pengguna);
    }

    public function test_invalid_credentials_are_rejected(): void
    {
        $pengguna = Pengguna::factory()->create([
            'password' => Hash::make('rahasia123'),
        ]);

        $this->from(route('login'))
            ->post(route('login'), [
                'email' => $pengguna->email,
                'password' => 'salah',
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_authenticated_user_can_log_out(): void
    {
        $pengguna = Pengguna::factory()->create();

        $this->actingAs($pengguna)
            ->post(route('logout'))
            ->assertRedirect(route('home'));

        $this->assertGuest();

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Laporkan', false)
            ->assertSee('Pelanggaran', false);
    }
}
