<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $kelas->nama_kelas }} — Admin AR Lingo</title>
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
<div class="page-container">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;">
        <div>
            <a href="{{ route('admin.konten') }}" style="color:var(--text-light);font-size:0.9rem;">← Semua Kelas</a>
            <h1 class="page-title" style="margin-bottom:0;">{{ $kelas->nama_kelas }}</h1>
            <p style="color:var(--text-light);margin:0;font-size:0.9rem;">
                Kode: <strong>{{ $kelas->kode_kelas }}</strong> · Guru: {{ $kelas->user->name }}
            </p>
        </div>
        <div style="display:flex;gap:8px;">
            <a href="{{ route('ar.show', $kelas->kode_kelas) }}" class="btn btn-outline btn-sm">📷 Mode AR</a>
            <a href="{{ route('admin.konten.tambah', $kelas->id) }}" class="btn btn-primary btn-sm">+ Tambah Kosakata</a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-error">{{ session('error') }}</div>
    @endif

    @if($kelas->mindTarget && !$kelas->mindTarget->compiled_at)
        <div class="alert alert-info">⏳ Marker sedang diproses...</div>
    @endif

    <div class="card">
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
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
                        <td>{{ $vocab->nama_id }}</td>
                        <td>{{ $vocab->nama_en }}</td>
                        <td><span class="badge badge-info">{{ $vocab->category->nama_kategori }}</span></td>
                        <td>
                            <a href="{{ route('admin.konten.edit', [$kelas->id, $vocab->id]) }}" class="btn btn-outline btn-sm">Edit</a>
                            <form action="{{ route('admin.konten.destroy', [$kelas->id, $vocab->id]) }}" method="POST"
                                  style="display:inline;"
                                  onsubmit="return confirm('Hapus kosakata {{ $vocab->nama_id }}?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align:center;color:var(--text-light);padding:32px;">
                            Belum ada kosakata. <a href="{{ route('admin.konten.tambah', $kelas->id) }}" style="color:var(--primary)">Tambah sekarang</a>.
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
