<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Laboratorium;

class LaboratoriumController extends Controller
{
    // 1. Menampilkan seluruh daftar lab dan menghitung total unit PC (/laboratorium)
    public function index()
    {
        $lab = Laboratorium::ambilSemuaLab();

        $total_pc = 0;
        foreach ($lab as $item) {
            $total_pc += $item['kapasitas_pc'];
        }

        return view('laboratorium.lab_index', [
            'judul_halaman' => 'Direktori & Inventaris Laboratorium Komputer',
            'data_lab'      => $lab,
            'total_pc'      => $total_pc
        ]);
    }

    // 2. Menampilkan detail satu lab berdasarkan kode (/laboratorium/detail/{kode})
    public function detail($kode)
    {
        $lab_pilihan = Laboratorium::cariKodeLab($kode);

        if (!$lab_pilihan) {
            abort(404, 'Data Laboratorium dengan kode tersebut tidak ditemukan.');
        }

        return view('laboratorium.lab_detail', [
            'lab' => $lab_pilihan
        ]);
    }

    // 3. Memfilter daftar lab berdasarkan status (/laboratorium/status/{status?})
    public function statusLab($status = 'Tersedia')
    {
        $lab = Laboratorium::filterBerdasarkanStatus($status);

        $total_pc = 0;
        foreach ($lab as $item) {
            $total_pc += $item['kapasitas_pc'];
        }

        return view('lab_index', [
            'judul_halaman' => 'Direktori Laboratorium (Status: ' . ucfirst($status) . ')',
            'data_lab'      => $lab,
            'total_pc'      => $total_pc
        ]);
    }
}
