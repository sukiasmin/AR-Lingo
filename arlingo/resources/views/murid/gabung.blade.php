{{-- TODO: samakan dengan docs/design/02-login-murid.png --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gabung Kelas — AR Lingo</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<div class="auth-page">
    <div class="auth-card">
        <div class="auth-header">
            <h1>AR<span>Lingo</span></h1>
            <p>Masukkan Kode Kelas</p>
        </div>
        <div class="card">
            @if(session('error'))
                <div class="alert alert-error">{{ session('error') }}</div>
            @endif
            <form action="{{ route('murid.gabung.post') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="kode_kelas">Kode Kelas</label>
                    <input type="text" id="kode_kelas" name="kode_kelas" class="form-control"
                           value="{{ old('kode_kelas') }}"
                           placeholder="cth: DEMO01"
                           style="text-transform:uppercase;letter-spacing:4px;font-size:1.4rem;text-align:center;"
                           required autofocus>
                    @error('kode_kelas') <div class="form-error">{{ $message }}</div> @enderror
                </div>
                <button type="submit" class="btn btn-secondary btn-block">Gabung Kelas</button>
            </form>
        </div>
        <p style="text-align:center;margin-top:16px;">
            <a href="{{ route('landing') }}" style="color:rgba(255,255,255,0.8)">← Kembali</a>
        </p>
    </div>
</div>
</body>
</html>
