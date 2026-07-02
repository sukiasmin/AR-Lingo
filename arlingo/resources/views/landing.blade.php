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
        <a href="{{ route('murid.home') }}" class="landing-card">
            <div class="landing-card-icon">🎒</div>
            <div class="landing-card-title">Murid</div>
            <div class="landing-card-desc">Mulai belajar</div>
        </a>
    </div>
</div>
</body>
</html>
