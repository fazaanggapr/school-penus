<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, 
initial-scale=1.0">
    <title>Aplikasi Sekolah - @yield('title')</title>
</head>

<body>
    <header style="background-color: #f8f9fa; padding: 
15px; border-bottom: 1px solid #e7e7e7; text-align: 
center;">
        <h1><a href="/" style="text-decoration: none; 
color: #333;">Aplikasi Web Sekolah</a></h1>
        <nav style="margin-top: 10px;">
            <a href="/home" style="margin: 0 10px; text-decoration: none; color: blue;">BerKamu</a> |
            <a href="/about" style="margin: 0 10px; text-decoration: none; color: blue;">Tentang Kami</a> |
            <a href="/dashboard" style="margin: 0 10px; text-decoration: none; color: blue;">Dashboard</a> |
            <a href="/teachers" style="margin: 0 10px; text-decoration: none; color: blue;">Daftar Guru</a>
        </nav>
    </header>
    <main style="padding: 20px; min-height: 400px;">
        @yield('content') {{-- Ini adalah "lubang" untuk 
konten utama halaman --}}
    </main>
    <footer
        style="background-color: #f8f9fa; padding: 
10px; border-top: 1px solid #e7e7e7; text-align: center; 
margin-top: 20px;">
        <p>&copy; 2025 Aplikasi Sekolah. Hak Cipta
            Dilindungi.</p>
    </footer>
</body>

</html>
