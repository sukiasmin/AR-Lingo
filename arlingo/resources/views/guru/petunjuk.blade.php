{{-- TODO: samakan dengan docs/design/09-petunjuk.png --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Petunjuk — AR Lingo</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<nav class="navbar">
    <a href="{{ route('guru.home') }}" class="navbar-brand">AR<span>Lingo</span></a>
    <div class="navbar-nav">
        <a href="{{ route('guru.konten') }}" class="nav-link">Konten</a>
        <a href="{{ route('guru.petunjuk') }}" class="nav-link active">Petunjuk</a>
    </div>
</nav>
<div class="page-container">
    <h1 class="page-title">Petunjuk Penggunaan</h1>
    <div class="card">
        <h3 style="margin-bottom:16px;color:var(--primary)">Untuk Guru</h3>
        <ol class="petunjuk-list">
            <li><div>Login dengan username dan password yang diberikan admin.</div></li>
            <li><div>Buka menu <strong>Kelola Konten</strong> untuk menambahkan kosakata baru.</div></li>
            <li><div>Upload gambar marker (PNG/JPG), objek 3D (GLB), dan audio Indonesia &amp; Inggris untuk setiap kosakata.</div></li>
            <li><div>Setelah disimpan, sistem akan otomatis memproses marker. Tunggu beberapa saat.</div></li>
            <li><div>Bagikan <strong>Kode Kelas</strong> kepada murid agar mereka dapat bergabung.</div></li>
            <li><div>Gunakan menu <strong>Masuk Mode AR</strong> untuk mencoba pengalaman AR seperti murid.</div></li>
        </ol>

        <h3 style="margin:24px 0 16px;color:var(--primary)">Untuk Murid</h3>
        <ol class="petunjuk-list">
            <li><div>Masukkan Kode Kelas yang diberikan guru di halaman <strong>Gabung Kelas</strong>.</div></li>
            <li><div>Tekan tombol <strong>Mulai AR</strong> dari beranda.</div></li>
            <li><div>Izinkan akses kamera ketika diminta browser.</div></li>
            <li><div>Arahkan kamera ke gambar marker yang diberikan guru.</div></li>
            <li><div>Objek 3D akan muncul di atas marker beserta nama dalam dua bahasa.</div></li>
            <li><div>Tekan tombol <strong>Indonesia</strong> atau <strong>English</strong> untuk mendengar pelafalan.</div></li>
        </ol>

        <div class="alert alert-info" style="margin-top:24px;">
            <strong>Catatan:</strong> Mode AR membutuhkan kamera dan koneksi HTTPS. Gunakan browser Chrome/Firefox versi terbaru di smartphone.
        </div>
    </div>
    <div style="margin-top:16px;">
        <a href="{{ route('guru.home') }}" class="btn btn-outline">← Kembali ke Beranda</a>
    </div>
</div>
</body>
</html>
