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
</nav>
<div class="page-container narrow">
    <div class="page-header">
        <h1 class="page-title">Tambah Kosakata</h1>
        <a href="{{ route('guru.konten') }}" class="btn btn-outline btn-sm">Kembali</a>
    </div>

    @if(session('error'))
        <div class="alert alert-error">{{ session('error') }}</div>
    @endif

    <div class="card">
        <form action="{{ route('guru.konten.store') }}" method="POST" enctype="multipart/form-data" id="formTambah">
            @csrf
            <p class="required-note">Kolom bertanda * wajib diisi.</p>

            <div class="form-section">
                <h2 class="form-section-title">1. Informasi Kosakata</h2>
                <div class="form-grid">
                    <div class="form-group">
                        <label for="namaId">Nama Indonesia *</label>
                        <input type="text" id="namaId" name="nama_id" class="form-control"
                               value="{{ old('nama_id') }}" placeholder="cth: Apel" required>
                        @error('nama_id') <div class="form-error">{{ $message }}</div> @enderror
                    </div>
                    <div class="form-group">
                        <label for="namaEn">Name English *</label>
                        <input type="text" id="namaEn" name="nama_en" class="form-control"
                               value="{{ old('nama_en') }}" placeholder="e.g: Apple" required>
                        @error('nama_en') <div class="form-error">{{ $message }}</div> @enderror
                    </div>
                </div>
                <div class="form-group">
                    <label for="categoryId">Kategori *</label>
                    <select id="categoryId" name="category_id" class="form-control" required>
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                                {{ $cat->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id') <div class="form-error">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="form-section">
                <h2 class="form-section-title">2. Berkas AR</h2>
                <div class="form-group">
                    <label for="markerInput">Gambar Marker * <small>(PNG/JPG, maks 5MB)</small></label>
                    <input type="file" name="marker" id="markerInput" class="form-control" accept=".png,.jpg,.jpeg" required>
                    <img id="markerPreview" alt="Preview marker" class="marker-thumb" style="display:none;">
                    @error('marker') <div class="form-error">{{ $message }}</div> @enderror
                </div>
                <div class="form-group">
                    <label for="modelInput">Objek 3D * <small>(GLB/GLTF, maks 20MB)</small></label>
                    <input type="file" name="model" id="modelInput" class="form-control" accept=".glb,.gltf" required>
                    <div class="file-selected"></div>
                    @error('model') <div class="form-error">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="form-section">
                <h2 class="form-section-title">3. Audio Pelafalan <small>(opsional)</small></h2>
                <p class="field-hint">
                    Audio dibuat <strong>otomatis</strong> dari teks kosakata di atas. Kosongkan kolom
                    di bawah untuk memakai suara otomatis, atau unggah MP3 sendiri bila ingin memakai rekaman.
                </p>
                <div class="form-grid">
                    <div class="form-group">
                        <label for="audioIdInput">Audio Indonesia <small>(MP3, maks 5MB)</small></label>
                        <input type="file" name="audio_id" id="audioIdInput" class="form-control" accept=".mp3">
                        <div class="file-selected"></div>
                        @error('audio_id') <div class="form-error">{{ $message }}</div> @enderror
                    </div>
                    <div class="form-group">
                        <label for="audioEnInput">Audio English <small>(MP3, maks 5MB)</small></label>
                        <input type="file" name="audio_en" id="audioEnInput" class="form-control" accept=".mp3">
                        <div class="file-selected"></div>
                        @error('audio_en') <div class="form-error">{{ $message }}</div> @enderror
                    </div>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary" id="btnSubmit">Simpan Kosakata</button>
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

// Tampilkan nama berkas terpilih di bawah input objek 3D & audio.
['modelInput', 'audioIdInput', 'audioEnInput'].forEach(id => {
    const input = document.getElementById(id);
    input.addEventListener('change', () => {
        const info = input.parentElement.querySelector('.file-selected');
        const file = input.files[0];
        if (file) {
            const mb = (file.size / 1024 / 1024).toFixed(1);
            info.textContent = `✓ ${file.name} (${mb} MB)`;
            info.style.display = 'block';
        } else {
            info.style.display = 'none';
        }
    });
});

// Cegah klik ganda: proses simpan (upload + pembuatan audio) butuh waktu.
document.getElementById('formTambah').addEventListener('submit', function () {
    const btn = document.getElementById('btnSubmit');
    btn.disabled = true;
    btn.textContent = 'Menyimpan...';
});
</script>
</body>
</html>
