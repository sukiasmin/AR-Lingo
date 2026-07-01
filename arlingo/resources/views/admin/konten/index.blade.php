<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Konten — Admin AR Lingo</title>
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
    <h1 class="page-title">Kelola Konten</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Kelas</th>
                        <th>Kode</th>
                        <th>Guru</th>
                        <th>Jumlah Kosakata</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($kelasList as $i => $kelas)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ $kelas->nama_kelas }}</td>
                        <td><span class="badge badge-info">{{ $kelas->kode_kelas }}</span></td>
                        <td>{{ $kelas->user->name }}</td>
                        <td>{{ $kelas->vocabularies_count }}</td>
                        <td>
                            <a href="{{ route('admin.konten.show', $kelas->id) }}" class="btn btn-outline btn-sm">Kelola</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align:center;color:var(--text-light);padding:32px;">
                            Belum ada kelas.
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
