<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda Murid — AR Lingo</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<div class="home-page">
    <div class="landing-logo" style="font-size:2rem;margin-bottom:8px;">AR<span>Lingo</span></div>
    <p class="home-greeting">Selamat datang! 🎉</p>
    <p class="home-kelas">Pilih kelas untuk mulai belajar</p>

    <div class="home-menu">
        @forelse($kelasList as $kelas)
        <a href="{{ route('ar.show', $kelas->kode_kelas) }}" class="home-menu-btn">
            <span class="icon">📷</span>
            <div>
                <div>Mulai AR</div>
                <div style="font-size:0.8rem;font-weight:400;color:var(--text-light)">Scan marker untuk belajar</div>
            </div>
        </a>
        @empty
        <p style="color:rgba(255,255,255,0.8);text-align:center;">Belum ada kelas yang tersedia.</p>
        @endforelse

        <a href="{{ route('landing') }}" class="home-menu-btn danger">
            <span class="icon">🚪</span>
            <span>Kembali</span>
        </a>
    </div>
</div>
</body>
</html>
