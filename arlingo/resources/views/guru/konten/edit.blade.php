<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kosakata — AR Lingo</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<nav class="navbar">
    <a href="{{ route('guru.home') }}" class="navbar-brand">AR<span>Lingo</span></a>
    <div class="navbar-nav">
        <a href="{{ route('guru.konten') }}" class="nav-link active">Konten</a>
    </div>
</nav>
<div class="page-container narrow">
    <h1 class="page-title">Edit Kosakata</h1>

    @if(session('error'))
        <div class="alert alert-error">{{ session('error') }}</div>
    @endif

    <div class="card">
        <form action="{{ route('guru.konten.update', $vocabulary->id) }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div class="form-grid">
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
                @error('category_id') <div class="form-error">{{ $message }}</div> @enderror
            </div>
            <div class="form-group">
                <label>Gambar Marker <small style="color:var(--text-light)">(kosongkan jika tidak diganti)</small></label>
                <div style="margin-bottom:8px;">
                    <img id="markerPreview" src="{{ asset('storage/' . $vocabulary->marker_path) }}"
                         alt="Marker saat ini" class="marker-thumb">
                </div>
                <input type="file" name="marker" id="markerInput" class="form-control" accept=".png,.jpg,.jpeg">
                @error('marker') <div class="form-error">{{ $message }}</div> @enderror
            </div>
            <div class="form-group">
                <label>Objek 3D <small style="color:var(--text-light)">(kosongkan jika tidak diganti)</small></label>
                <p class="field-file-name">
                    File saat ini: <code>{{ basename($vocabulary->model_path) }}</code>
                </p>
                <input type="file" name="model" class="form-control" accept=".glb,.gltf">
                @error('model') <div class="form-error">{{ $message }}</div> @enderror
            </div>
            <p class="field-hint">
                🔊 Bila nama diubah, audio pelafalan dibuat ulang <strong>otomatis</strong>. Unggah MP3
                hanya jika ingin mengganti dengan rekaman sendiri.
            </p>
            <div class="form-grid">
                <div class="form-group">
                    <label>Audio Indonesia <small style="color:var(--text-light)">(opsional)</small></label>
                    <p class="field-file-name">{{ basename($vocabulary->audio_id_path) }}</p>
                    <input type="file" name="audio_id" class="form-control" accept=".mp3">
                    @error('audio_id') <div class="form-error">{{ $message }}</div> @enderror
                </div>
                <div class="form-group">
                    <label>Audio English <small style="color:var(--text-light)">(opsional)</small></label>
                    <p class="field-file-name">{{ basename($vocabulary->audio_en_path) }}</p>
                    <input type="file" name="audio_en" class="form-control" accept=".mp3">
                    @error('audio_en') <div class="form-error">{{ $message }}</div> @enderror
                </div>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Perbarui</button>
                <a href="{{ route('guru.konten') }}" class="btn btn-outline">Batal</a>
            </div>
        </form>
    </div>
</div>

<script>
// Ganti preview ke gambar baru saat file dipilih; kembali ke marker lama bila dibatalkan.
const markerInput = document.getElementById('markerInput');
const markerPreview = document.getElementById('markerPreview');
if (markerInput && markerPreview) {
    const originalSrc = markerPreview.src;
    markerInput.addEventListener('change', function (e) {
        const file = e.target.files[0];
        markerPreview.src = file ? URL.createObjectURL(file) : originalSrc;
    });
}
</script>
</body>
</html>
