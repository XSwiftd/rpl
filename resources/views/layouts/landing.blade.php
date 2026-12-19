<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'WarungKu: produk, kasir, dan stok untuk warung kelontong')</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <meta name="description" content="Kelola produk dan kategori, catat transaksi penjualan tunai atau utang, dan pantau peringatan stok menipis. Data tiap toko tersimpan terpisah dan hanya bisa diakses akunnya.">
    <meta name="theme-color" content="#f8f9fa">

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="WarungKu">
    <meta property="og:title" content="WarungKu: produk, kasir, dan stok warung">
    <meta property="og:description" content="Kelola produk dan kategori, catat transaksi penjualan tunai atau utang, dan pantau peringatan stok menipis. Data tiap toko tersimpan terpisah dan hanya bisa diakses akunnya.">

    @vite(['resources/css/landing.css', 'resources/js/landing.js'])
</head>
<body>
    <a href="#isi" class="skip-link">Lewati ke isi halaman</a>

    @yield('content')
</body>
</html>
