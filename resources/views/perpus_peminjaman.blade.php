<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Layanan Peminjaman & QA E-Perpustakaan</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f4f6f9;
            padding: 30px;
        }

        .container {
            max-width: 900px;
            margin: auto;
            background: white;
            padding: 28px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }

        h2 {
            color: #2c3e50;
            margin-top: 0;
            border-bottom: 2px solid #8e44ad;
            padding-bottom: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            font-size: 14px;
        }

        th,
        td {
            padding: 11px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #2c3e50;
            color: white;
        }

        .form-inline {
            display: flex;
            gap: 6px;
            align-items: center;
        }

        .input-qty {
            width: 65px;
            padding: 6px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        .btn {
            padding: 6px 12px;
            background: #27ae60;
            color: white;
            border: none;
            border-radius: 4px;
            font-size: 12px;
            cursor: pointer;
            text-decoration: none;
            font-weight: bold;
        }

        .btn-debug {
            background: #8e44ad;
        }
    </style>
</head>

<body>
    <div class="container">
        <h2>Sistem Peminjaman & Simulasi Error Handling E-Perpustakaan</h2>
        <p>Pilih koleksi buku di bawah ini untuk menguji transaksi normal, simulasi stok habis, atau inspeksi debug:</p>

        <table>
            <thead>
                <tr>
                    <th>Kode Buku</th>
                    <th>Judul Buku</th>
                    <th>Penulis</th>
                    <th>Sisa Stok</th>
                    <th>Simulasi Peminjaman</th>
                    <th>Inspeksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($bukus as $buku)
                <tr>
                    <td><b>{{ $buku->kode_buku }}</b></td>
                    <td>{{ $buku->judul_buku }}</td>
                    <td>{{ $buku->penulis }}</td>
                    <td>{{ $buku->stok }} eks</td>
                    <td>
                        <form method="POST" action="{{ url('/perpus/peminjaman/proses') }}" class="form-inline">
                            @csrf
                            <input type="hidden" name="kode_buku" value="{{ $buku->kode_buku }}">
                            <input type="number" name="jumlah_pinjam" value="1" class="input-qty" title="Masukkan 0 atau angka berlebih untuk uji try-catch">
                            <button type="submit" class="btn">Pinjam</button>
                        </form>
                    </td>
                    <td>
                        <a href="{{ url('/perpus/peminjaman/detail/' . $buku->kode_buku . '?debug=1') }}" class="btn btn-debug">Debug dd()</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6">Belum ada data buku di tabel <code>bukus</code>. Tambahkan terlebih dahulu melalui <code>/perpus/katalog-api</code>.</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <p style="margin-top: 20px; font-size: 14px;">
            <b>Uji Halaman Error 404 Kustom:</b>
            <a href="{{ url('/perpus/peminjaman/detail/BK-TIDAK-ADA-999') }}">Klik di sini untuk mengakses kode buku palsu (BK-TIDAK-ADA-999)</a>
        </p>
    </div>
</body>

</html>