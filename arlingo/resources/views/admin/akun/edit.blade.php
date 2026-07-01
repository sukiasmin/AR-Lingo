<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ganti Password — Admin AR Lingo</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<nav class="navbar">
    <a href="{{ route('admin.home') }}" class="navbar-brand">AR<span>Lingo</span></a>
    <div class="navbar-nav">
        <a href="{{ route('admin.konten') }}" class="nav-link">Konten</a>
        <a href="{{ route('admin.akun') }}" class="nav-link active">Akun</a>
    </div>
</nav>
<div class="page-container" style="max-width:480px;">
    <a href="{{ route('admin.akun') }}" style="color:var(--text-light);font-size:0.9rem;">← Kelola Akun</a>
    <h1 class="page-title">Ganti Password</h1>
    <p style="color:var(--text-light);margin-top:-16px;margin-bottom:24px;">Guru: <strong>{{ $guru->name }}</strong> ({{ $guru->username }})</p>

    <div class="card">
        <form action="{{ route('admin.akun.update', $guru->id) }}" method="POST">
            @csrf @method('PUT')
            <div class="form-group">
                <label>Password Baru *</label>
                <input type="password" name="password" class="form-control" placeholder="min. 6 karakter" required>
                @error('password') <div class="form-error">{{ $message }}</div> @enderror
            </div>
            <div class="form-group">
                <label>Konfirmasi Password *</label>
                <input type="password" name="password_confirmation" class="form-control" required>
            </div>
            <div style="display:flex;gap:12px;margin-top:8px;">
                <button type="submit" class="btn btn-primary">Simpan Password</button>
                <a href="{{ route('admin.akun') }}" class="btn btn-outline">Batal</a>
            </div>
        </form>
    </div>
</div>
</body>
</html>
