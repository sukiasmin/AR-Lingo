<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Guru — Admin AR Lingo</title>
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
<div class="page-container" style="max-width:560px;">
    <a href="{{ route('admin.akun') }}" style="color:var(--text-light);font-size:0.9rem;">← Kelola Akun</a>
    <h1 class="page-title">Tambah Akun Guru</h1>

    <div class="card">
        <form action="{{ route('admin.akun.store') }}" method="POST">
            @csrf
            <p style="font-weight:600;margin-bottom:16px;color:var(--text-light);font-size:0.85rem;text-transform:uppercase;letter-spacing:0.05em;">Akun Guru</p>
            <div class="form-group">
                <label>Nama Lengkap *</label>
                <input type="text" name="name" class="form-control" value="{{ old('name') }}" placeholder="cth: Budi Santoso" required>
                @error('name') <div class="form-error">{{ $message }}</div> @enderror
            </div>
            <div class="form-group">
                <label>Username *</label>
                <input type="text" name="username" class="form-control" value="{{ old('username') }}" placeholder="cth: budi123" required>
                @error('username') <div class="form-error">{{ $message }}</div> @enderror
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                <div class="form-group">
                    <label>Password *</label>
                    <input type="password" name="password" class="form-control" placeholder="min. 6 karakter" required>
                    @error('password') <div class="form-error">{{ $message }}</div> @enderror
                </div>
                <div class="form-group">
                    <label>Konfirmasi Password *</label>
                    <input type="password" name="password_confirmation" class="form-control" required>
                </div>
            </div>

            <p style="font-weight:600;margin:20px 0 16px;color:var(--text-light);font-size:0.85rem;text-transform:uppercase;letter-spacing:0.05em;">Kelas</p>
            <div class="form-group">
                <label>Nama Kelas *</label>
                <input type="text" name="nama_kelas" class="form-control" value="{{ old('nama_kelas') }}" placeholder="cth: Kelas 5A" required>
                @error('nama_kelas') <div class="form-error">{{ $message }}</div> @enderror
            </div>
            <div class="form-group">
                <label>Kode Kelas * <small style="color:var(--text-light)">(unik, akan diubah ke huruf kapital)</small></label>
                <input type="text" name="kode_kelas" class="form-control" value="{{ old('kode_kelas') }}" placeholder="cth: KELAS5A" required>
                @error('kode_kelas') <div class="form-error">{{ $message }}</div> @enderror
            </div>

            <div style="display:flex;gap:12px;margin-top:8px;">
                <button type="submit" class="btn btn-primary">Buat Akun</button>
                <a href="{{ route('admin.akun') }}" class="btn btn-outline">Batal</a>
            </div>
        </form>
    </div>
</div>
</body>
</html>
