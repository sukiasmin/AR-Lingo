{{-- TODO: samakan dengan docs/design/04-homepage-murid.png --}}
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
    @if($kelas)
        <p class="home-kelas">{{ $kelas->nama_kelas }}</p>
    @endif

    <div class="home-menu">
        @if($kelas)
        <a href="{{ route('ar.show', $kelas->kode_kelas) }}" class="home-menu-btn">
            <span class="icon">📷</span>
            <div>
                <div>Mulai AR</div>
                <div style="font-size:0.8rem;font-weight:400;color:var(--text-light)">Scan marker untuk belajar</div>
            </div>
        </a>
        @endif
        <form action="{{ route('murid.keluar') }}" method="POST"
              onsubmit="return confirm('Keluar dari kelas?')">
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
