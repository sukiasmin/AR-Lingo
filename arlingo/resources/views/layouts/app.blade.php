<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AR Lingo — @yield('title', 'Belajar Kosakata')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body>
    <nav class="navbar">
        <a href="{{ route('landing') }}" class="navbar-brand">AR<span>Lingo</span></a>
        <div class="navbar-nav">
            @yield('nav-links')
        </div>
    </nav>
    <main>
        @yield('content')
    </main>
    @stack('scripts')
</body>
</html>
