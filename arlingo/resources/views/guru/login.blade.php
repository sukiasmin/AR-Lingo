{{-- TODO: samakan dengan docs/design/03-login-guru.png --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Guru — AR Lingo</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<div class="auth-page">
    <div class="auth-card">
        <div class="auth-header">
            <h1>AR<span>Lingo</span></h1>
            <p>Login sebagai Guru</p>
        </div>
        <div class="card">
            @if(session('error'))
                <div class="alert alert-error">{{ session('error') }}</div>
            @endif
            <form action="{{ route('guru.login.post') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" class="form-control"
                           value="{{ old('username') }}" placeholder="Masukkan username" required autofocus>
                    @error('username') <div class="form-error">{{ $message }}</div> @enderror
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" class="form-control"
                           placeholder="Masukkan password" required>
                    @error('password') <div class="form-error">{{ $message }}</div> @enderror
                    <label style="display:inline-flex;align-items:center;gap:6px;margin-top:8px;cursor:pointer;color:rgba(255,255,255,0.6);font-size:0.85rem;user-select:none;">
                        <input type="checkbox" id="showPassword" style="cursor:pointer;">
                        Tampilkan password
                    </label>
                </div>
                <button type="submit" class="btn btn-primary btn-block">Masuk</button>
            </form>
        </div>
        <p style="text-align:center;margin-top:16px;">
            <a href="{{ route('landing') }}" style="color:rgba(255,255,255,0.8)">← Kembali</a>
        </p>
    </div>
</div>
<script>
    document.getElementById('showPassword').addEventListener('change', function() {
        document.getElementById('password').type = this.checked ? 'text' : 'password';
    });
</script>
</body>
</html>
