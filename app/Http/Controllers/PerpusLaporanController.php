<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class PerpusLaporanController extends Controller
{
    // Mengambil data koleksi buku dari database berdasarkan filter status stok
    private function ambilDataBuku($status = 'Semua')
    {
        $query = Buku::orderBy('kode_buku', 'asc');

        if ($status === 'Tersedia') {
            $query->where('stok', '>', 0);
        } elseif ($status === 'Habis') {
            $query->where('stok', '<=', 0);
        }

        return $query->get();
    }

    // Menghitung ringkasan inventaris buku
    private function hitungRekap($bukus)
    {
        return [
            'total_judul'     => $bukus->count(),
            'total_eksemplar' => $bukus->sum('stok'),
            'jumlah_tersedia' => $bukus->where('stok', '>', 0)->count(),
            'jumlah_habis'    => $bukus->where('stok', '<=', 0)->count(),
        ];
    }

    // 1. Halaman Utama Laporan di Web (/perpus/laporan)
    public function index(Request $request)
    {
        $status = $request->query('status', 'Semua');
        $bukus  = $this->ambilDataBuku($status);
        $rekap  = $this->hitungRekap($bukus);

        return view('perpus_laporan_index', [
            'bukus'        => $bukus,
            'status_aktif' => $status,
            'rekap'        => $rekap,
        ]);
    }

    // 2. Export ke Format PDF menggunakan DomPDF (/perpus/laporan/pdf)
    public function exportPdf(Request $request)
    {
        $status = $request->query('status', 'Semua');
        $mode   = $request->query('mode', 'download');
        $bukus  = $this->ambilDataBuku($status);
        $rekap  = $this->hitungRekap($bukus);

        $pdf = Pdf::loadView('perpus_laporan_pdf', [
            'bukus'         => $bukus,
            'status_aktif'  => $status,
            'rekap'         => $rekap,
            'tanggal_cetak' => date('d F Y'),
        ])->setPaper('a4', 'portrait');

        $nama_file = 'Laporan-Katalog-Perpus-' . $status . '-' . date('Ymd') . '.pdf';

        if ($mode === 'stream') {
            return $pdf->stream($nama_file);
        }

        return $pdf->download($nama_file);
    }

    // 3. Export ke Format Excel / CSV UTF-8 BOM (/perpus/laporan/excel)
    public function exportExcel(Request $request)
    {
        $status = $request->query('status', 'Semua');
        $bukus  = $this->ambilDataBuku($status);
        $rekap  = $this->hitungRekap($bukus);

        $nama_file = 'Laporan-Katalog-Perpus-' . $status . '-' . date('Ymd') . '.csv';

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"$nama_file\"",
        ];

        return response()->streamDownload(function () use ($bukus, $rekap) {
            $handle = fopen('php://output', 'w');

            // UTF-8 BOM agar terbaca rapi di Microsoft Excel & Google Sheets
            fwrite($handle, "\xEF\xBB\xBF");

            // Baris Header Kolom
            fputcsv($handle, ['No', 'Kode Buku', 'Judul Buku', 'Penulis', 'Status Ketersediaan', 'Stok (Eksemplar)'], ';');

            // Baris Isi Data Buku
            $no = 1;
            foreach ($bukus as $buku) {
                $status_stok = $buku->stok > 0 ? 'Tersedia' : 'Stok Habis';
                fputcsv($handle, [
                    $no++,
                    $buku->kode_buku,
                    $buku->judul_buku,
                    $buku->penulis,
                    $status_stok,
                    $buku->stok,
                ], ';');
            }

            // Baris Kosong & Rekapitulasi Total di Bawah Tabel
            fputcsv($handle, [], ';');
            fputcsv($handle, ['', '', '', '', 'TOTAL JUDUL BUKU', $rekap['total_judul']], ';');
            fputcsv($handle, ['', '', '', '', 'JUDUL STOK TERSEDIA', $rekap['jumlah_tersedia']], ';');
            fputcsv($handle, ['', '', '', '', 'JUDUL STOK HABIS', $rekap['jumlah_habis']], ';');
            fputcsv($handle, ['', '', '', '', 'TOTAL SELURUH EKSEMPLAR', $rekap['total_eksemplar']], ';');

            fclose($handle);
        }, $nama_file, $headers);
    }
}
