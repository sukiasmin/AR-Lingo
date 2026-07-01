<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kosakata — Admin AR Lingo</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<nav class="navbar">
    <a href="{{ route('admin.home') }}" class="navbar-brand">AR<span>Lingo</span></a>
    <div class="navbar-nav">
        <a href="{{ route('admin.konten') }}" class="nav-link active">Konten</a>
        <a href="{{ route('admin.akun') }}" class="nav-link">Akun</a>
    </div>
</nav>
<div class="page-container" style="max-width:640px;">
    <a href="{{ route('admin.konten.show', $kelas->id) }}" style="color:var(--text-light);font-size:0.9rem;">← {{ $kelas->nama_kelas }}</a>
    <h1 class="page-title">Edit Kosakata</h1>

    <div class="card">
        <form action="{{ route('admin.konten.update', [$kelas->id, $vocabulary->id]) }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                <div class="form-group">
                    <label>Nama Indonesia *</label>
                    <input type="text" name="nama_id" class="form-control"
                           value="{{ old('nama_id', $vocabulary->nama_id) }}" required>
                    @error('nama_id') <div class="form-error">{{ $message }}</div> @enderror
                </div>
                <div class="form-group">
                    <label>Name English *</label>
                    <input type="text" name="nama_en" class="form-control"
                           value="{{ old('nama_en', $vocabulary->nama_en) }}" required>
                    @error('nama_en') <div class="form-error">{{ $message }}</div> @enderror
                </div>
            </div>
            <div class="form-group">
                <label>Kategori *</label>
                <select name="category_id" class="form-control" required>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ $vocabulary->category_id == $cat->id ? 'selected' : '' }}>
                            {{ $cat->nama_kategori }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label>Gambar Marker <small style="color:var(--text-light)">(kosongkan jika tidak diganti)</small></label>
                <p style="font-size:0.82rem;color:var(--text-light);margin-bottom:6px;">File saat ini: <code>{{ basename($vocabulary->marker_path) }}</code></p>
                <input type="file" name="marker" class="form-control" accept=".png,.jpg,.jpeg">
                @error('marker') <div class="form-error">{{ $message }}</div> @enderror
            </div>
            <div class="form-group">
                <label>Objek 3D <small style="color:var(--text-light)">(kosongkan jika tidak diganti)</small></label>
                <p style="font-size:0.82rem;color:var(--text-light);margin-bottom:6px;">File saat ini: <code>{{ basename($vocabulary->model_path) }}</code></p>
                <input type="file" name="model" class="form-control" accept=".glb,.gltf">
                @error('model') <div class="form-error">{{ $message }}</div> @enderror
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                <div class="form-group">
                    <label>Audio Indonesia</label>
                    <p style="font-size:0.82rem;color:var(--text-light);margin-bottom:6px;">{{ basename($vocabulary->audio_id_path) }}</p>
                    <input type="file" name="audio_id" class="form-control" accept=".mp3">
                </div>
                <div class="form-group">
                    <label>Audio English</label>
                    <p style="font-size:0.82rem;color:var(--text-light);margin-bottom:6px;">{{ basename($vocabulary->audio_en_path) }}</p>
                    <input type="file" name="audio_en" class="form-control" accept=".mp3">
                </div>
            </div>
            <div style="display:flex;gap:12px;margin-top:8px;">
                <button type="submit" class="btn btn-primary">Perbarui</button>
                <a href="{{ route('admin.konten.show', $kelas->id) }}" class="btn btn-outline">Batal</a>
            </div>
        </form>
    </div>
</div>
</body>
</html>
