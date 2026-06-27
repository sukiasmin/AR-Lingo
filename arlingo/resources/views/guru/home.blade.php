{{-- TODO: samakan dengan docs/design/05-homepage-guru.png --}}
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
    <div class="landing-logo" style="font-size:2rem;margin-bottom:8px;">AR<span>Lingo</span></div>
    <p class="home-greeting">Halo, {{ session('guru_name') }}! 👋</p>
    @if($kelas)
        <p class="home-kelas">Kelas: {{ $kelas->nama_kelas }} · Kode: <strong>{{ $kelas->kode_kelas }}</strong></p>
        @if($kelas->mindTarget && $kelas->mindTarget->compiled_at)
            <p style="color:rgba(255,255,255,0.6);font-size:0.85rem;margin-top:-32px;margin-bottom:32px;">
                Marker diperbarui {{ $kelas->mindTarget->compiled_at->diffForHumans() }}
            </p>
        @endif
    @endif

    <div class="home-menu">
        @if($kelas)
        <a href="{{ route('ar.show', $kelas->kode_kelas) }}" class="home-menu-btn">
            <span class="icon">📷</span>
            <div>
                <div>Masuk Mode AR</div>
                <div style="font-size:0.8rem;font-weight:400;color:var(--text-light)">Scan marker kosakata</div>
            </div>
        </a>
        @endif
        <a href="{{ route('guru.konten') }}" class="home-menu-btn">
            <span class="icon">📚</span>
            <div>
                <div>Kelola Konten</div>
                <div style="font-size:0.8rem;font-weight:400;color:var(--text-light)">Tambah, edit, hapus kosakata</div>
            </div>
        </a>
        <a href="{{ route('guru.petunjuk') }}" class="home-menu-btn">
            <span class="icon">❓</span>
            <div>
                <div>Petunjuk</div>
                <div style="font-size:0.8rem;font-weight:400;color:var(--text-light)">Cara penggunaan aplikasi</div>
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
