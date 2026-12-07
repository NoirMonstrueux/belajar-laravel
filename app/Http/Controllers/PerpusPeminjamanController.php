<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PerpusPeminjamanController extends Controller
{
    public function index()
    {
        $bukus = Buku::orderBy('id', 'asc')->get();

        return view('perpus_peminjaman', [
            'bukus' => $bukus
        ]);
    }

    public function detail(Request $request, string $kode_buku)
    {
        $buku = Buku::where('kode_buku', $kode_buku)->first();

        if (!$buku) {
            Log::warning("Percobaan akses kode buku tidak terdaftar: {$kode_buku}");
            abort(404, "Buku dengan kode {$kode_buku} tidak ditemukan di katalog E-Perpustakaan.");
        }

        // Fitur Debugging dd() via parameter ?debug=1
        if ($request->query('debug') == '1') {
            dd([
                'INFO_DEBUG' => 'Inspeksi detail entitas Buku dari database',
                'kode_buku'  => $kode_buku,
                'data_buku'  => $buku->toArray()
            ]);
        }

        return view('perpus_peminjaman_hasil', [
            'buku'          => $buku,
            'jumlah_pinjam' => 0,
            'sisa_stok'     => $buku->stok,
            'pesan_error'   => null,
            'mode_detail'   => true
        ]);
    }

    public function prosesPinjam(Request $request)
    {
        $kode_buku     = $request->input('kode_buku');
        $jumlah_pinjam = (int) $request->input('jumlah_pinjam');

        $buku = Buku::where('kode_buku', $kode_buku)->first();

        if (!$buku) {
            Log::warning("Gagal pinjam: Kode buku {$kode_buku} tidak terdaftar.");
            abort(404, "Buku dengan kode {$kode_buku} tidak ditemukan di katalog E-Perpustakaan.");
        }

        // Fitur Debugging dd() saat simulasi form
        if ($request->has('debug_mode')) {
            dd([
                'INFO_DEBUG'    => 'Memeriksa payload peminjaman sebelum diproses',
                'input_request' => $request->all(),
                'stok_saat_ini' => $buku->stok
            ]);
        }

        try {
            if ($jumlah_pinjam <= 0) {
                throw new \Exception("Jumlah buku yang dipinjam tidak boleh bernilai nol atau negatif.");
            }

            if ($buku->stok <= 0) {
                throw new \Exception("Stok buku '{$buku->judul_buku}' sedang habis (0 eksemplar). Tidak dapat dipinjam.");
            }

            if ($jumlah_pinjam > $buku->stok) {
                throw new \Exception("Jumlah peminjaman ({$jumlah_pinjam} eks) melebihi sisa stok tersedia ({$buku->stok} eks).");
            }

            $sisa_stok = $buku->stok - $jumlah_pinjam;
            $buku->update(['stok' => $sisa_stok]);

            Log::info("Peminjaman berhasil: {$buku->kode_buku} sebanyak {$jumlah_pinjam} eksemplar.", [
                'sisa_stok' => $sisa_stok
            ]);

            return view('perpus_peminjaman_hasil', [
                'buku'          => $buku,
                'jumlah_pinjam' => $jumlah_pinjam,
                'sisa_stok'     => $sisa_stok,
                'pesan_error'   => null,
                'mode_detail'   => false
            ]);
        } catch (\Throwable $e) {
            Log::error("Error Peminjaman Buku ({$kode_buku}): " . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);

            return view('perpus_peminjaman_hasil', [
                'buku'          => $buku,
                'jumlah_pinjam' => $jumlah_pinjam,
                'sisa_stok'     => $buku->stok,
                'pesan_error'   => $e->getMessage(),
                'mode_detail'   => false
            ]);
        }
    }
}
