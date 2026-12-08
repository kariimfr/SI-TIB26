<?php

namespace Tests\Feature;

use App\Models\TataTertib;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TataTertibPublikTest extends TestCase
{
    use RefreshDatabase;

    public function test_tamu_melihat_peraturan_aktif_saja(): void
    {
        TataTertib::factory()->create([
            'nama_peraturan' => 'Peraturan Aktif',
            'deskripsi' => 'Deskripsi peraturan aktif.',
            'status' => 'aktif',
        ]);

        TataTertib::factory()->create([
            'nama_peraturan' => 'Peraturan Arsip',
            'deskripsi' => 'Catatan arsip lama.',
            'status' => 'nonaktif',
        ]);

        $this->get(route('tata-tertib.index'))
            ->assertOk()
            ->assertSee(route('home').'#layanan', false)
            ->assertSee('Peraturan Aktif')
            ->assertSee('Deskripsi peraturan aktif.')
            ->assertDontSee('Peraturan Arsip')
            ->assertDontSee('Catatan arsip lama.');
    }

    public function test_tampilkan_empty_state_saat_belum_ada_peraturan_aktif(): void
    {
        TataTertib::factory()->create(['status' => 'nonaktif']);

        $this->get(route('tata-tertib.index'))
            ->assertOk()
            ->assertSee('Belum ada tata tertib yang dipublikasikan.');
    }
}
