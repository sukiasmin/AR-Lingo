<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda Guru — AR Lingo</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<div class="home-page">
    <div class="landing-logo sm">AR<span>Lingo</span></div>
    <p class="home-greeting">Role: Guru</p>
    @if($kelas && $kelas->mindTarget && $kelas->mindTarget->compiled_at)
        <p class="home-note">Marker diperbarui {{ $kelas->mindTarget->compiled_at->diffForHumans() }}</p>
    @endif

    <div class="home-menu">
        @if($kelas)
        <a href="{{ route('ar.show', $kelas->kode_kelas) }}" class="home-menu-btn">
            <span class="icon">📷</span>
            <div>
                <div>Masuk Mode AR</div>
                <div class="sub">Scan marker kosakata</div>
            </div>
        </a>
        @endif
        <a href="{{ route('guru.konten') }}" class="home-menu-btn">
            <span class="icon">📚</span>
            <div>
                <div>Kelola Konten</div>
                <div class="sub">Tambah, edit, hapus kosakata</div>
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
