<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MataKuliahController;
use App\Http\Controllers\LaboratoriumController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PerpusAuthController;
use App\Http\Controllers\NilaiAkademikController;
use App\Http\Controllers\PerpusPeminjamanController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PerpusLaporanController;
use App\Http\Controllers\ProfilController;

Route::get('/', function () {
    return view('beranda');
});

Route::get('/tentang', function () {
    return "Portal Akademik Versi 1.1";
});
Route::get('/kontak', function () {
    return view('kontak');
});

Route::get('/salam', function () {
    return "Selamat Pagi! Saya sedang belajar Framework Laravel.";
});

Route::get('/info-kampus', function () {
    return "<h1>Portal Akademik</h1><p>Selamat datang di sistem informasi terpadu.</p>";
});

Route::get('/mahasiswa/{nama}', function ($nama) {
    return "Halo, ini adalah halaman profil mahasiswa bernama: <b>" . $nama . "</b>";
});

Route::get('/nilai/{matkul}/{skor}', function ($matkul, $skor) {
    return "Mata Kuliah: <b>" . $matkul . "</b> <br> Nilai Akhir: <b>" . $skor . "</b>";
});

Route::get('/cek-nim/{nim}', function ($nim) {
    return "NIM Mahasiswa valid: " . $nim;
})->where('nim', '[0-9]+');

Route::get('/biodata', function () {
    return view('biodata', [
        'nim'      => '2410110099',
        'nama'     => 'Dimas Anggara',
        'prodi'    => 'Teknik Informatika',
        'semester' => 4
    ]);
});

Route::prefix('admin')->group(function () {
    Route::get('/dosen', function () {
        return "Halaman Manajemen Data Dosen (Panel Admin)";
    });

    Route::get('/jadwal', function () {
        return "Halaman Pengaturan Jadwal Kuliah (Panel Admin)";
    });
});

Route::fallback(function () {
    return "<h2 style='color:red', text-allign:center; margin-top:50px;'>
            Maaf, halaman yang Anda cari tidak ditemukan (404). <br>
            <a href='/'>Kembali ke Halaman Utama</a>
            </h2>";
});

Route::get('/katalog/{kategori?}', function ($kategori = 'Semua Kategori Barang') {
    return "Menampilkan daftar produk untuk kategori: <b>" . $kategori . "</b>";
});

Route::prefix('perpustakaan')->group(function () {

    Route::get('/', function () {
        return view('perpus/perpus_beranda', [
            'nama_perpus' => 'Perpustakaan Digital Universitas',
            'alamat'      => 'Gedung Rekrtorat Lantai 2'
        ]);
    });

    Route::get('/koleksi', function () {
        return view('perpus/perpus_koleksi');
    });

    Route::get('/{judul}', function ($judul) {

        $judul_rapi = str_replace('-', ' ', $judul);

        return "<h2>Detail Informasi Buku</h2>
        <p>Judul Buku yang Anda pilih: <b>" . $judul_rapi . "</b></p>
        <p>Status Ketersediaan: <span style='color:green; '>Tersedia di Rak A2</span></p>
        <a href='" . url('/perpustakaan/koleksi') . "'>&laquo; Kembali ke Koleksi Buku</a>";
    });
});

Route::prefix('klinik')->group(function () {

    Route::get('/', function () {
        return view('klinik/klinik_utama', [
            'nama_klinik'     => 'Klinik Kesehatan Pratama Kampus',
            'jam_operasional' => 'Senin - Jumat, 08.00 - 16.00 WIB',
            'kepala_klinik'   => 'dr. Ahmad Fauzi, M.Kes.'
        ]);
    });

    Route::get('/layanan', function () {
        return view('klinik/klinik_layanan');
    });

    Route::get('/poli/{nama_poli?}', function ($nama_poli = null) {
        if ($nama_poli) {
            $poli = "Poli " . str_replace('-', ' ', $nama_poli);
        } else {
            $poli = "Poli Umum (Default)";
        }

        return "<h2>Detail Jadwal & Layanan Poli</h2>
                <p>Anda sedang melihat jadwal dan layanan untuk: <b>" . $poli . "</b></p>
                <a href='" . url('/klinik/layanan') . "'>&laquo; Kembali ke Daftar Layanan</a>";
    });

    Route::get('/antrean/{nomor}', function ($nomor) {
        return "<h2>Kartu Antrean Pasien</h2>
                <p>Nomor Antrean Anda adalah: <b>" . $nomor . "</b>. Silakan menunggu panggilan di ruang tunggu.</p>
                <a href='" . url('/klinik') . "'>&laquo; Kembali ke Halaman Utama Klinik</a>";
    })->where('nomor', '[0-9]+');

    Route::get('/kontak', function () {
        return "<h2>Kontak Darurat Klinik Kampus</h2>
                <p>Nomor Telepon Ambulans Kampus: <b>(021) 555-0199 / 0812-3456-7890</b></p>
                <p>Alamat Email Klinik: <b>klinik@kampus.ac.id</b></p>
                <a href='" . url('/klinik') . "'>&laquo; Kembali ke Halaman Utama Klinik</a>";
    });
});

Route::prefix('matakuliah')->group(function () {
    Route::get('/', [MataKuliahController::class, 'index']);
    Route::get('/{kode}', [MataKuliahController::class, 'detail']);
});

Route::prefix('laboratorium')->group(function () {
    Route::get('/', [LaboratoriumController::class, 'index']);
    Route::get('/detail/{kode}', [LaboratoriumController::class, 'detail']);
    Route::get('/status/{status?}', [LaboratoriumController::class, 'statusLab']);
});

Route::get('/register', [AuthController::class, 'tampilRegister']);
Route::post('/register', [AuthController::class, 'prosesRegister']);

Route::get('/login', [AuthController::class, 'tampilLogin'])->name('login');
Route::post('/login', [AuthController::class, 'prosesLogin']);

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [AuthController::class, 'dashboard']);
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/panel-admin', function () {
        return "<h1>Panel Ruang Server Admin</h1><p>Halo Admin! Kamu memiliki hak akses penuh di halaman ini.</p><a href='/dashboard'>Kembali ke Dashboard</a>";
    })->middleware('role:admin');

    Route::get('/krs-mahasiswa', function () {
        return "<h1>Halaman Pengisian KRS Mahasiswa</h1><p>Silakan pilih mata kuliah sesuai peminatan kamu semester ini.</p><a href='/dashboard'>Kembali ke Dashboard</a>";
    })->middleware('role:mahasiswa');
});

Route::prefix('perpus')->group(function () {
    // Registrasi & Login
    Route::get('/register', [PerpusAuthController::class, 'register']);
    Route::post('/register', [PerpusAuthController::class, 'simpanRegister']);

    Route::get('/login', [PerpusAuthController::class, 'login'])->name('login');
    Route::post('/login', [PerpusAuthController::class, 'cekLogin']);

    // Halaman Terproteksi Login (auth)
    Route::middleware('auth')->group(function () {
        Route::get('/dashboard', [PerpusAuthController::class, 'dashboard']);
        Route::post('/logout', [PerpusAuthController::class, 'logout']);

        // Khusus Role Pustakawan
        Route::get('/kelola-buku', function () {
            return "<h1>Halaman Kelola Koleksi Buku</h1><p>Halo Pustakawan! Kamu dapat menambah, mengubah, dan menghapus katalog buku di sini.</p><a href='/perpus/dashboard'>Kembali ke Dashboard</a>";
        })->middleware('role:pustakawan');

        // Khusus Role Anggota
        Route::get('/pinjam-buku', function () {
            return "<h1>Halaman Peminjaman Buku</h1><p>Halo Anggota! Silakan pilih buku yang ingin kamu pinjam semester ini.</p><a href='/perpus/dashboard'>Kembali ke Dashboard</a>";
        })->middleware('role:anggota');
    });
});

Route::get('/client-mahasiswa', function () {
    return view('client_mahasiswa');
});

Route::get('/perpus/katalog-api', function () {
    return view('perpus_katalog_api');
});

Route::prefix('uji-nilai')->group(function () {
    Route::get('/', [NilaiAkademikController::class, 'index']);
    Route::get('/hitung/{nim}', [NilaiAkademikController::class, 'hitungIp']);
});

Route::prefix('perpus/peminjaman')->group(function () {
    Route::get('/', [PerpusPeminjamanController::class, 'index']);
    Route::get('/detail/{kode_buku}', [PerpusPeminjamanController::class, 'detail']);
    Route::post('/proses', [PerpusPeminjamanController::class, 'prosesPinjam']);
});

Route::prefix('laporan')->group(function () {
    Route::get('/', [LaporanController::class, 'index']);
    Route::get('/pdf', [LaporanController::class, 'exportPdf']);
    Route::get('/excel', [LaporanController::class, 'exportExcel']);
});

Route::prefix('perpus/laporan')->group(function () {
    Route::get('/', [PerpusLaporanController::class, 'index']);
    Route::get('/pdf', [PerpusLaporanController::class, 'exportPdf']);
    Route::get('/excel', [PerpusLaporanController::class, 'exportExcel']);
});

Route::get('/profil', [ProfilController::class, 'index']);
