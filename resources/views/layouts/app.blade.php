<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - WarungKu</title>
    <!-- Bootstrap 5 CSS & Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f6f9;
            font-size: 0.95rem;
        }
        .sidebar-wrapper {
            width: 260px;
            min-height: 100vh;
            background-color: #145338;
            color: #ffffff;
        }
        .sidebar-brand {
            padding: 1.25rem 1.25rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.15);
        }
        .sidebar-heading {
            font-size: 0.72rem;
            text-transform: uppercase;
            letter-spacing: 0.08rem;
            color: rgba(255, 255, 255, 0.6);
            padding: 1rem 1.25rem 0.35rem;
            font-weight: 600;
        }
        .sidebar-nav .nav-link {
            color: rgba(255, 255, 255, 0.85);
            padding: 0.65rem 1.25rem;
            border-radius: 0.375rem;
            margin: 0.15rem 0.75rem;
            display: flex;
            align-items: center;
            gap: 0.65rem;
            transition: all 0.15s ease-in-out;
        }
        .sidebar-nav .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.12);
            color: #ffffff;
        }
        .sidebar-nav .nav-link.active {
            background-color: #198754;
            color: #ffffff;
            font-weight: 600;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.15);
        }
        .sidebar-nav .nav-link.disabled {
            color: rgba(255, 255, 255, 0.45);
            cursor: not-allowed;
        }
        .main-content-wrapper {
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        .top-navbar {
            background-color: #ffffff;
            border-bottom: 1px solid #dee2e6;
        }
        .table th {
            font-weight: 600;
            background-color: #f8f9fa;
            white-space: nowrap;
        }
    </style>
    @stack('styles')
</head>
<body>
    <div class="d-flex">
        <!-- Sidebar Desktop (Tampil pada layar >= lg) -->
        <aside class="sidebar-wrapper d-none d-lg-flex flex-column flex-shrink-0">
            <div class="sidebar-brand">
                <div class="fs-5 fw-bold text-white">
                    <i class="bi bi-shop me-2"></i>WarungKu
                </div>
                <small class="text-white-50 d-block mt-1">
                    {{ Auth::user()->nama_toko ?? 'Nama Toko Anda' }}
                </small>
            </div>

            <nav class="sidebar-nav nav flex-column mt-2">
                <div class="sidebar-heading">Menu Utama</div>

                <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                   href="{{ Route::has('dashboard') ? route('dashboard') : '#' }}">
                    <i class="bi bi-speedometer2"></i>
                    <span>Dashboard</span>
                </a>

                <a class="nav-link {{ request()->routeIs('kategori.*') ? 'active' : '' }}"
                   href="{{ Route::has('kategori.index') ? route('kategori.index') : '#' }}">
                    <i class="bi bi-tags"></i>
                    <span>Kategori</span>
                </a>

                <a class="nav-link {{ request()->routeIs('produk.*') ? 'active' : '' }}"
                   href="{{ Route::has('produk.index') ? route('produk.index') : '#' }}">
                    <i class="bi bi-box-seam"></i>
                    <span>Produk</span>
                </a>

                <a class="nav-link {{ request()->routeIs('transaksi.create') ? 'active' : '' }}"
                   href="{{ Route::has('transaksi.create') ? route('transaksi.create') : '#' }}">
                    <i class="bi bi-cart-plus"></i>
                    <span>Transaksi</span>
                </a>

                <a class="nav-link {{ request()->routeIs('transaksi.index') || request()->routeIs('transaksi.show') ? 'active' : '' }}"
                   href="{{ Route::has('transaksi.index') ? route('transaksi.index') : '#' }}">
                    <i class="bi bi-receipt"></i>
                    <span>Riwayat Transaksi</span>
                </a>

               <a class="nav-link d-flex justify-content-between align-items-center {{ request()->routeIs('stok-menipis.*') ? 'active' : '' }}"
                   href="{{ Route::has('stok-menipis.index') ? route('stok-menipis.index') : '#' }}">
                    <span class="d-flex align-items-center gap-2">
                        <i class="bi bi-exclamation-triangle"></i>
                        <span>Stok Menipis</span>
                    </span>
                    @if (($jumlahStokMenipisSidebar ?? 0) > 0)
                        <span class="badge rounded-pill bg-danger">{{ $jumlahStokMenipisSidebar }}</span>
                    @endif
                </a>

                <div class="sidebar-heading mt-2">Tahap Lanjutan</div>

                <span class="nav-link disabled">
                    <i class="bi bi-box-arrow-in-down"></i>
                    <span>Barang Masuk</span>
                </span>
                <span class="nav-link disabled">
                    <i class="bi bi-journal-text"></i>
                    <span>Utang Pelanggan</span>
                </span>
                <span class="nav-link disabled">
                    <i class="bi bi-bar-chart-line"></i>
                    <span>Laporan</span>
                </span>
                <span class="nav-link disabled">
                    <i class="bi bi-arrow-repeat"></i>
                    <span>Rekomendasi Restock</span>
                </span>
            </nav>
        </aside>

        <!-- Offcanvas Sidebar Mobile (Tampil saat tombol menu ditekan di HP/Tablet) -->
        <div class="offcanvas offcanvas-start text-white" tabindex="-1" id="mobileSidebar"
             style="background-color: #145338; width: 260px;">
            <div class="offcanvas-header border-bottom border-secondary">
                <div>
                    <h5 class="offcanvas-title fw-bold mb-0">
                        <i class="bi bi-shop me-2"></i>WarungKu
                    </h5>
                    <small class="text-white-50">{{ Auth::user()->nama_toko ?? 'Nama Toko Anda' }}</small>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
            </div>
            <div class="offcanvas-body p-0">
                <nav class="sidebar-nav nav flex-column mt-2">
                    <div class="sidebar-heading">Menu Utama</div>
                    <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                       href="{{ Route::has('dashboard') ? route('dashboard') : '#' }}">
                        <i class="bi bi-speedometer2"></i><span>Dashboard</span>
                    </a>
                    <a class="nav-link {{ request()->routeIs('kategori.*') ? 'active' : '' }}"
                       href="{{ Route::has('kategori.index') ? route('kategori.index') : '#' }}">
                        <i class="bi bi-tags"></i><span>Kategori</span>
                    </a>
                    <a class="nav-link {{ request()->routeIs('produk.*') ? 'active' : '' }}"
                       href="{{ Route::has('produk.index') ? route('produk.index') : '#' }}">
                        <i class="bi bi-box-seam"></i><span>Produk</span>
                    </a>
                    <a class="nav-link {{ request()->routeIs('transaksi.create') ? 'active' : '' }}"
                       href="{{ Route::has('transaksi.create') ? route('transaksi.create') : '#' }}">
                        <i class="bi bi-cart-plus"></i><span>Transaksi</span>
                    </a>
                    <a class="nav-link {{ request()->routeIs('transaksi.index') || request()->routeIs('transaksi.show') ? 'active' : '' }}"
                       href="{{ Route::has('transaksi.index') ? route('transaksi.index') : '#' }}">
                        <i class="bi bi-receipt"></i><span>Riwayat Transaksi</span>
                    </a>
                    <a class="nav-link {{ request()->routeIs('stok-menipis.*') ? 'active' : '' }}"
                       href="{{ Route::has('stok-menipis.index') ? route('stok-menipis.index') : '#' }}">
                        <i class="bi bi-exclamation-triangle"></i><span>Stok Menipis</span>
                    </a>
                </nav>
            </div>
        </div>

        <!-- Area Konten Utama -->
        <div class="main-content-wrapper">
            <!-- Top Navbar -->
            <header class="top-navbar px-3 px-md-4 py-2 d-flex align-items-center justify-content-between sticky-top shadow-sm">
                <div class="d-flex align-items-center gap-2">
                    <button class="btn btn-outline-success btn-sm d-lg-none" type="button"
                            data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar" aria-label="Buka Menu">
                        <i class="bi bi-list fs-5"></i>
                    </button>
                    <h5 class="mb-0 fw-semibold text-dark">@yield('page_title', 'Dashboard')</h5>
                </div>

                <div class="d-flex align-items-center gap-3">
                    <div class="text-end d-none sm-block d-sm-block">
                        <div class="fw-semibold small text-dark">
                            <i class="bi bi-person-circle text-success me-1"></i>
                            {{ Auth::user()->nama_pemilik ?? 'Pemilik Toko' }}
                        </div>
                        <div class="text-muted" style="font-size: 0.75rem;">
                            {{ Auth::user()->nama_toko ?? 'Mode Pratinjau' }}
                        </div>
                    </div>

                    @if (Route::has('logout'))
                        <form action="{{ route('logout') }}" method="POST" class="mb-0">
                            @csrf
                            <button type="submit" class="btn btn-outline-danger btn-sm"
                                    onclick="return confirm('Apakah Anda yakin ingin keluar dari aplikasi?')">
                                <i class="bi bi-box-arrow-right me-1"></i>Keluar
                            </button>
                        </form>
                    @endif
                </div>
            </header>

            <!-- Isi Halaman -->
            <main class="p-3 p-md-4 flex-grow-1">
                @include('components.alert')
                @yield('content')
            </main>

            <!-- Footer -->
            <footer class="bg-white border-top py-2 px-4 text-muted small d-flex justify-content-between">
                <span>&copy; {{ date('Y') }} <strong>WarungKu</strong></span>
                <span>Sistem Manajemen Persediaan &amp; Kasir</span>
            </footer>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>