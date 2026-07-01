<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Akun — Admin AR Lingo</title>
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
<div class="page-container">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;">
        <h1 class="page-title" style="margin-bottom:0;">Kelola Akun Guru</h1>
        <a href="{{ route('admin.akun.tambah') }}" class="btn btn-primary btn-sm">+ Tambah Guru</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Username</th>
                        <th>Kelas</th>
                        <th>Kode Kelas</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($gurus as $i => $guru)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ $guru->name }}</td>
                        <td><code>{{ $guru->username }}</code></td>
                        <td>{{ $guru->kelas?->nama_kelas ?? '-' }}</td>
                        <td>{{ $guru->kelas?->kode_kelas ?? '-' }}</td>
                        <td>
                            <a href="{{ route('admin.akun.edit', $guru->id) }}" class="btn btn-outline btn-sm">Ganti Password</a>
                            <form action="{{ route('admin.akun.destroy', $guru->id) }}" method="POST"
                                  style="display:inline;"
                                  onsubmit="return confirm('Hapus akun {{ $guru->name }}? Kelas dan semua kontennya akan ikut terhapus.')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align:center;color:var(--text-light);padding:32px;">
                            Belum ada akun guru. <a href="{{ route('admin.akun.tambah') }}" style="color:var(--primary)">Tambah sekarang</a>.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>
