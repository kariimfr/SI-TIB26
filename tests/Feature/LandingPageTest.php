<?php

namespace Tests\Feature;

use Tests\TestCase;

class LandingPageTest extends TestCase
{
    public function test_landing_menampilkan_konten_utama_dan_cta(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Sistem Disiplin', false)
            ->assertSee('Tata Tertib Sekolah')
            ->assertSee('Membangun Lingkungan Sekolah yang Lebih Tertib')
            ->assertSee(route('pelanggaran.create'), false)
            ->assertSee('Laporkan Pelanggaran')
            ->assertSee(route('login'), false)
            ->assertSee('Masuk Sistem')
            ->assertSee('images/berita.jpg', false)
            ->assertSee('id="layanan"', false)
            ->assertSee('id="alur-pelaporan"', false)
            ->assertSee('id="tata-tertib"', false)
            ->assertSee('href="#layanan"', false)
            ->assertSee('href="#alur-pelaporan"', false)
            ->assertSee('href="#tata-tertib"', false)
            ->assertSee('Pelaporan Pelanggaran')
            ->assertSee('Verifikasi oleh Guru dan Kesiswaan')
            ->assertSee('Riwayat dan Pemantauan Pelanggaran')
            ->assertSee('Laporkan kejadian')
            ->assertSee('Guru/Kesiswaan melakukan verifikasi')
            ->assertSee('Hasil penanganan dan tindak lanjut dicatat', false)
            ->assertSee(route('tata-tertib.index'), false)
            ->assertSee('Lihat Daftar Peraturan')
            ->assertSee('Dikelola oleh pihak sekolah.');
    }
}
