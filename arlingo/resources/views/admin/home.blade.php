<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda Admin — AR Lingo</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<div class="home-page">
    <div class="landing-logo" style="font-size:2rem;margin-bottom:8px;">AR<span>Lingo</span></div>
    <p class="home-greeting">Halo, {{ session('guru_name') }}! 👋</p>
    <p style="color:rgba(255,255,255,0.6);font-size:0.85rem;margin-top:-32px;margin-bottom:32px;">
        {{ $totalGuru }} guru · {{ $totalKelas }} kelas
    </p>

    <div class="home-menu">
        <a href="{{ route('admin.konten') }}" class="home-menu-btn">
            <span class="icon">📚</span>
            <div>
                <div>Kelola Konten</div>
                <div style="font-size:0.8rem;font-weight:400;color:var(--text-light)">Kelola kosakata semua kelas</div>
            </div>
        </a>
        <a href="{{ route('admin.akun') }}" class="home-menu-btn">
            <span class="icon">👤</span>
            <div>
                <div>Kelola Akun</div>
                <div style="font-size:0.8rem;font-weight:400;color:var(--text-light)">Buat, hapus, dan ubah password guru</div>
            </div>
        </a>
        <form action="{{ route('guru.logout') }}" method="POST">
            @csrf
            <button type="submit" class="home-menu-btn danger">
                <span class="icon">🚪</span>
                <span>Keluar</span>
            </button>
        </form>
    </div>
</div>
</body>
</html>
