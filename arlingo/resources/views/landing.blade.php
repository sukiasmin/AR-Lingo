{{-- TODO: samakan dengan docs/design/01-landing-page.png --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AR Lingo</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<div class="landing-page">
    <div class="landing-logo">AR<span>Lingo</span></div>
    <p class="landing-tagline">Belajar kosakata dua bahasa dengan Augmented Reality</p>

    <div class="landing-cards">
        <a href="{{ route('guru.login') }}" class="landing-card">
            <div class="landing-card-icon">👩‍🏫</div>
            <div class="landing-card-title">Guru</div>
            <div class="landing-card-desc">Kelola konten & kelas</div>
        </a>
        <a href="{{ route('murid.gabung') }}" class="landing-card">
            <div class="landing-card-icon">🎒</div>
            <div class="landing-card-title">Murid</div>
            <div class="landing-card-desc">Masuk dengan kode kelas</div>
        </a>
        <a href="{{ route('ar.guest') }}" class="landing-card">
            <div class="landing-card-icon">👀</div>
            <div class="landing-card-title">Tamu</div>
            <div class="landing-card-desc">Coba mode AR demo</div>
        </a>
    </div>
</div>
</body>
</html>
