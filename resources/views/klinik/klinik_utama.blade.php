<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Halaman Utama Klinik</title>
</head>

<body style="font-family: sans-serif; padding: 20px;">
    <nav style="background: #2c3e50; padding: 12px; border-radius: 5px;">
        <a href="{{ url('/klinik') }}" style="color: white; margin-right: 15px; text-decoration: none;">Beranda Klinik</a>
        <a href="{{ url('/klinik/layanan') }}" style="color: white; margin-right: 15px; text-decoration: none;">Daftar Layanan</a>
        <a href="{{ url('/klinik/kontak') }}" style="color: white; text-decoration: none;">Kontak Darurat</a>
    </nav>

    <h1>Selamat Datang di {{ $nama_klinik }}</h1>
    <p><b>Jam Operasional:</b> {{ $jam_operasional }}</p>
    <p><b>Kepala Klinik:</b> {{ $kepala_klinik }}</p>
    <p>Silakan pilih menu <b>Daftar Layanan</b> di atas untuk melihat informasi poli yang tersedia.</p>
</body>

</html>