{{-- TODO: samakan dengan docs/design/06-kelola-konten.png --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Konten — AR Lingo</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<nav class="navbar">
    <a href="{{ route('guru.home') }}" class="navbar-brand">AR<span>Lingo</span></a>
    <div class="navbar-nav">
        <a href="{{ route('guru.konten') }}" class="nav-link active">Konten</a>
        <a href="{{ route('guru.petunjuk') }}" class="nav-link">Petunjuk</a>
    </div>
</nav>
<div class="page-container">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;">
        <h1 class="page-title" style="margin-bottom:0;">Kelola Konten</h1>
        <a href="{{ route('guru.konten.tambah') }}" class="btn btn-primary btn-sm">+ Tambah Kosakata</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-error">{{ session('error') }}</div>
    @endif

    @if($kelas->mindTarget && !$kelas->mindTarget->compiled_at)
        <div class="alert alert-info">⏳ Marker sedang diproses... Halaman AR akan tersedia setelah selesai.</div>
    @endif

    <div class="card">
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Marker</th>
                        <th>Nama (ID)</th>
                        <th>Name (EN)</th>
                        <th>Kategori</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($vocabularies as $i => $vocab)
                    <tr>
                        <td>{{ $vocabularies->firstItem() + $i }}</td>
                        <td>
                            <img src="{{ asset('storage/' . $vocab->marker_path) }}" alt="marker"
                                 style="width:48px;height:48px;object-fit:cover;border-radius:6px;border:1px solid var(--border);">
                        </td>
                        <td>{{ $vocab->nama_id }}</td>
                        <td>{{ $vocab->nama_en }}</td>
                        <td><span class="badge badge-info">{{ $vocab->category->nama_kategori }}</span></td>
                        <td>
                            <a href="{{ route('guru.konten.edit', $vocab->id) }}" class="btn btn-outline btn-sm">Edit</a>
                            <form action="{{ route('guru.konten.destroy', $vocab->id) }}" method="POST"
                                  style="display:inline;"
                                  onsubmit="return confirm('Hapus kosakata {{ $vocab->nama_id }}? File terkait akan dihapus permanen.')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align:center;color:var(--text-light);padding:32px;">
                            Belum ada kosakata. <a href="{{ route('guru.konten.tambah') }}" style="color:var(--primary)">Tambah sekarang</a>.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
        {{ $vocabularies->links('vendor.pagination.simple') }}
    </div>
</div>
</body>
</html>
