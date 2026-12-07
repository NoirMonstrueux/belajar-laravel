<?php

namespace Tests\Feature;

use App\Models\Buku;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PerpusMandiriTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_utama_peminjaman_perpus_dapat_diakses(): void
    {
        $response = $this->get('/perpus/peminjaman');
        $response->assertStatus(200);
        $response->assertSee('Sistem Peminjaman & Simulasi Error Handling E-Perpustakaan', false);
    }

    public function test_peminjaman_buku_stok_tersedia_berhasil(): void
    {
        $buku = Buku::create([
            'kode_buku'  => 'BK-TEST-NORMAL',
            'judul_buku' => 'Rekayasa Perangkat Lunak',
            'penulis'    => 'Septa, S.Kom., M.Kom.',
            'stok'       => 5,
        ]);

        $response = $this->post('/perpus/peminjaman/proses', [
            'kode_buku'     => 'BK-TEST-NORMAL',
            'jumlah_pinjam' => 2,
        ]);

        $response->assertStatus(200);
        $response->assertSee('Peminjaman Berhasil Diproses!');
        $response->assertSee('3 eksemplar');
    }

    public function test_error_handling_saat_stok_buku_habis_atau_input_nol(): void
    {
        $buku = Buku::create([
            'kode_buku'  => 'BK-TEST-HABIS',
            'judul_buku' => 'Sistem Operasi Lanjut',
            'penulis'    => 'Budi Santoso',
            'stok'       => 0,
        ]);

        $response = $this->post('/perpus/peminjaman/proses', [
            'kode_buku'     => 'BK-TEST-HABIS',
            'jumlah_pinjam' => 1,
        ]);

        $response->assertStatus(200);
        $response->assertSee('sedang habis (0 eksemplar)');
    }

    public function test_kode_buku_tidak_terdaftar_menampilkan_error_404(): void
    {
        $response = $this->get('/perpus/peminjaman/detail/BK-PALSU-99999');
        $response->assertStatus(404);
    }
}
