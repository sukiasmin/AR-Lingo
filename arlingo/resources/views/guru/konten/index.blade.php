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
</nav>
<div class="page-container">
    <div class="page-header">
        <h1 class="page-title">Kelola Konten</h1>
        <div class="page-actions">
            <a href="{{ route('guru.home') }}" class="btn btn-outline btn-sm">Kembali</a>
            <a href="{{ route('ar.show', $kelas->kode_kelas) }}" class="btn btn-secondary btn-sm">Mulai AR</a>
            <a href="{{ route('guru.konten.tambah') }}" class="btn btn-primary btn-sm">+ Tambah Kosakata</a>
        </div>
    </div>

    <form method="GET" action="{{ route('guru.konten') }}" class="search-bar" id="searchForm">
        <input type="text" name="q" id="searchInput" class="form-control"
               placeholder="Ketik untuk mencari kosakata (Indonesia / English)..."
               value="{{ $q }}" aria-label="Cari kosakata" autocomplete="off">
    </form>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-error">{{ session('error') }}</div>
    @endif

    @if($kelas->mindTarget && !$kelas->mindTarget->compiled_at)
        <div class="alert alert-info">⏳ Marker sedang diproses... Halaman AR akan tersedia setelah selesai.</div>
    @endif

    <div class="card" id="vocabCard">
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Marker</th>
                        <th class="th-sort" data-sort="nama_id" title="Klik untuk mengurutkan">
                            Nama (ID)
                            @if($sort === 'nama_id')<span class="sort-ind">{{ $dir === 'desc' ? '▼' : '▲' }}</span>@endif
                        </th>
                        <th class="th-sort" data-sort="nama_en" title="Klik untuk mengurutkan">
                            Name (EN)
                            @if($sort === 'nama_en')<span class="sort-ind">{{ $dir === 'desc' ? '▼' : '▲' }}</span>@endif
                        </th>
                        <th class="th-kategori" id="thKategori" title="Klik untuk memfilter kategori">
                            Kategori{{ $kategori ? ': ' . optional($categories->firstWhere('id', (int) $kategori))->nama_kategori : '' }}
                            <span class="th-caret">▾</span>
                        </th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($vocabularies as $i => $vocab)
                    <tr>
                        <td>{{ $vocabularies->firstItem() + $i }}</td>
                        <td>
                            <img src="{{ asset('storage/' . $vocab->marker_path) }}" alt="marker" class="table-marker-img">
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
                        <td colspan="6" class="table-empty">
                            @if($q || $kategori)
                                Tidak ada kosakata yang cocok dengan filter saat ini.
                                <a href="{{ route('guru.konten') }}">Tampilkan semua</a>.
                            @else
                                Belum ada kosakata. <a href="{{ route('guru.konten.tambah') }}">Tambah sekarang</a>.
                            @endif
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
        {{ $vocabularies->links('vendor.pagination.simple') }}

        {{-- menu filter kategori (muncul saat header Kategori diklik) --}}
        <div class="th-menu" id="kategoriMenu">
            <button type="button" data-kategori="" class="{{ !$kategori ? 'active' : '' }}">Semua Kategori</button>
            @foreach($categories as $cat)
                <button type="button" data-kategori="{{ $cat->id }}"
                        class="{{ (int) $kategori === $cat->id ? 'active' : '' }}">
                    {{ $cat->nama_kategori }}
                </button>
            @endforeach
        </div>
    </div>
</div>

<script>
// Filter hidup: pencarian, sort abjad (klik header nama), dan filter kategori
// (klik header Kategori) — semuanya tanpa reload. Hasil diambil dari server
// (fetch), lalu isi kartu tabel diganti di tempat.
const searchForm  = document.getElementById('searchForm');
const searchInput = document.getElementById('searchInput');
const vocabCard   = document.getElementById('vocabCard');
let searchTimer, fetchAbort;

searchForm.addEventListener('submit', e => e.preventDefault());

async function loadResults(url) {
    if (fetchAbort) fetchAbort.abort();
    fetchAbort = new AbortController();
    try {
        const res  = await fetch(url, { signal: fetchAbort.signal });
        const html = await res.text();
        const doc  = new DOMParser().parseFromString(html, 'text/html');
        const fresh = doc.getElementById('vocabCard');
        if (fresh) vocabCard.innerHTML = fresh.innerHTML;
        history.replaceState(null, '', url); // biar filter tetap ada saat refresh
    } catch (err) {
        // request dibatalkan (aksi berikutnya) atau jaringan gagal — biarkan tampilan lama
    }
}

// ubah parameter URL lalu muat ulang hasil (halaman kembali ke 1)
function applyParams(mutate) {
    const url = new URL(window.location);
    mutate(url.searchParams);
    url.searchParams.delete('page');
    loadResults(url);
}

searchInput.addEventListener('input', () => {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(() => {
        const q = searchInput.value.trim();
        applyParams(p => q ? p.set('q', q) : p.delete('q'));
    }, 300);
});

// Klik header — pakai event delegation di kartu supaya tetap hidup
// setelah isi kartu diganti oleh loadResults().
vocabCard.addEventListener('click', e => {
    // sort abjad: klik pertama A-Z, klik lagi Z-A
    const sortTh = e.target.closest('.th-sort');
    if (sortTh) {
        const col = sortTh.dataset.sort;
        applyParams(p => {
            const toDesc = p.get('sort') === col && p.get('dir') !== 'desc';
            p.set('sort', col);
            p.set('dir', toDesc ? 'desc' : 'asc');
        });
        return;
    }

    // buka/tutup menu kategori tepat di bawah header-nya
    const katTh = e.target.closest('.th-kategori');
    if (katTh) {
        const menu = document.getElementById('kategoriMenu');
        const open = menu.classList.toggle('open');
        if (open) {
            const thRect   = katTh.getBoundingClientRect();
            const cardRect = vocabCard.getBoundingClientRect();
            menu.style.top  = (thRect.bottom - cardRect.top + 4) + 'px';
            menu.style.left = Math.max(8, thRect.left - cardRect.left) + 'px';
        }
        return;
    }

    // pilih kategori dari menu
    const katBtn = e.target.closest('#kategoriMenu button');
    if (katBtn) {
        const id = katBtn.dataset.kategori;
        applyParams(p => id ? p.set('kategori', id) : p.delete('kategori'));
    }
});

// klik di luar menu → tutup
document.addEventListener('click', e => {
    if (!e.target.closest('.th-kategori') && !e.target.closest('#kategoriMenu')) {
        const menu = document.getElementById('kategoriMenu');
        if (menu) menu.classList.remove('open');
    }
});
</script>
</body>
</html>
