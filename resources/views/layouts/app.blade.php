<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Es Krim Ceria</title>
    {{-- Memuat CSS kustom dari resources/css/app.css melalui Vite --}}
    @vite('resources/css/app.css')
</head>
<body>
    <nav class="navbar">
        <a href="/" class="logo">Es Krim Ceria</a>
        <div class="nav-links">
            <a href="/menu">Menu</a>
            <a href="/cart">Keranjang</a>
            {{-- Mengubah tautan "/admin" ke halaman utama agar tidak terjadi error --}}
            <a href="/admin/login" class="admin-login-button">Login Admin</a>
        </div>
    </nav>

    <main class="container">
        @yield('content')
    </main>

    {{-- Memuat JavaScript dari resources/js/app.js melalui Vite --}}
    @vite('resources/js/app.js')
</body>
</html>
