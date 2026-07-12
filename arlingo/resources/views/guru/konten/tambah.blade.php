<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Kosakata — AR Lingo</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<nav class="navbar">
    <a href="{{ route('guru.home') }}" class="navbar-brand">AR<span>Lingo</span></a>
    <div class="navbar-nav">
        <a href="{{ route('guru.konten') }}" class="nav-link active">Konten</a>
    </div>
</nav>
<div class="page-container" style="max-width:640px;">
    <h1 class="page-title">Tambah Kosakata</h1>

    @if(session('error'))
        <div class="alert alert-error">{{ session('error') }}</div>
    @endif

    <div class="card">
        <form action="{{ route('guru.konten.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                <div class="form-group">
                    <label>Nama Indonesia *</label>
                    <input type="text" name="nama_id" class="form-control" value="{{ old('nama_id') }}" placeholder="cth: Apel" required>
                    @error('nama_id') <div class="form-error">{{ $message }}</div> @enderror
                </div>
                <div class="form-group">
                    <label>Name English *</label>
                    <input type="text" name="nama_en" class="form-control" value="{{ old('nama_en') }}" placeholder="e.g: Apple" required>
                    @error('nama_en') <div class="form-error">{{ $message }}</div> @enderror
                </div>
            </div>
            <div class="form-group">
                <label>Kategori *</label>
                <select name="category_id" class="form-control" required>
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->nama_kategori }}
                        </option>
                    @endforeach
                </select>
                @error('category_id') <div class="form-error">{{ $message }}</div> @enderror
            </div>
            <div class="form-group">
                <label>Gambar Marker * <small style="color:var(--text-light)">(PNG/JPG, maks 5MB)</small></label>
                <input type="file" name="marker" id="markerInput" class="form-control" accept=".png,.jpg,.jpeg" required>
                <img id="markerPreview" alt="Preview marker" style="display:none;max-width:140px;margin-top:8px;border-radius:8px;border:1px solid var(--border);">
                @error('marker') <div class="form-error">{{ $message }}</div> @enderror
            </div>
            <div class="form-group">
                <label>Objek 3D * <small style="color:var(--text-light)">(GLB/GLTF, maks 20MB)</small></label>
                <input type="file" name="model" class="form-control" accept=".glb,.gltf" required>
                @error('model') <div class="form-error">{{ $message }}</div> @enderror
            </div>
            <p style="font-size:0.85rem;color:var(--text-light);margin:4px 0 8px;">
                🔊 Audio pelafalan dibuat <strong>otomatis</strong> dari teks di atas. Kosongkan kolom
                di bawah untuk memakai suara otomatis, atau unggah MP3 sendiri bila ingin memakai rekaman.
            </p>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                <div class="form-group">
                    <label>Audio Indonesia <small style="color:var(--text-light)">(opsional — MP3, maks 5MB)</small></label>
                    <input type="file" name="audio_id" class="form-control" accept=".mp3">
                    @error('audio_id') <div class="form-error">{{ $message }}</div> @enderror
                </div>
                <div class="form-group">
                    <label>Audio English <small style="color:var(--text-light)">(opsional — MP3, maks 5MB)</small></label>
                    <input type="file" name="audio_en" class="form-control" accept=".mp3">
                    @error('audio_en') <div class="form-error">{{ $message }}</div> @enderror
                </div>
            </div>
            <div style="display:flex;gap:12px;margin-top:8px;">
                <button type="submit" class="btn btn-primary">Simpan Kosakata</button>
                <a href="{{ route('guru.konten') }}" class="btn btn-outline">Batal</a>
            </div>
        </form>
    </div>
</div>

<script>
// Preview gambar marker sebelum di-upload.
document.getElementById('markerInput').addEventListener('change', function (e) {
    const file = e.target.files[0];
    const img  = document.getElementById('markerPreview');
    if (file) { img.src = URL.createObjectURL(file); img.style.display = 'block'; }
    else { img.style.display = 'none'; }
});
</script>
</body>
</html>
