<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — WarungKu</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        @media (min-width: 992px) {
            .sidebar-wrapper {
                width: 260px;
                height: 100vh;
                position: fixed;
                top: 0;
                left: 0;
                z-index: 1030;
                overflow-y: auto;
            }
            .sidebar-wrapper .offcanvas-body {
                flex-grow: 1 !important;
            }
            .main-wrapper {
                margin-left: 260px;
            }
        }
        .sidebar-nav .nav-link {
            color: #495057;
            border-radius: 0.5rem;
            padding: 0.5rem 0.85rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 0.65rem;
            transition: all 0.15s ease-in-out;
        }
        .sidebar-nav .nav-link:hover {
            background-color: #f1f5f9;
            color: #0d6efd;
        }
        .sidebar-nav .nav-link.active {
            background-color: #0d6efd;
            color: #ffffff;
        }
        .sidebar-nav .nav-link.disabled-link {
            color: #adb5bd;
            cursor: not-allowed;
        }
    </style>
</head>
<body class="bg-light">

    {{-- Navbar Khusus Layar Ponsel / Tablet --}}
    <nav class="navbar navbar-light bg-white border-bottom d-lg-none sticky-top px-3">
        <div class="d-flex align-items-center gap-2">
            <button class="btn btn-outline-secondary btn-sm" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebarMenu" aria-controls="sidebarMenu">
                <i class="bi bi-list fs-5"></i>
            </button>
            <img src="{{ asset('images/warungku-logo.png') }}" alt="WarungKu" class="app-logo">
        </div>
        <span class="badge bg-primary-subtle text-primary border border-primary-subtle text-truncate" style="max-width: 160px;">
            {{ auth()->user()->nama_toko ?? 'WarungKu' }}
        </span>
    </nav>

    {{-- Sidebar Navigasi Utama (Desktop & Offcanvas Mobile) --}}
    <aside class="offcanvas-lg offcanvas-start bg-white border-end sidebar-wrapper d-flex flex-column" tabindex="-1" id="sidebarMenu" aria-labelledby="sidebarMenuLabel">
        <div class="offcanvas-header border-bottom d-lg-none">
            <h5 class="offcanvas-title" id="sidebarMenuLabel">
                <img src="{{ asset('images/warungku-logo.png') }}" alt="WarungKu" class="app-logo">
            </h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" data-bs-target="#sidebarMenu" aria-label="Tutup"></button>
        </div>

        {{-- Identitas Aplikasi & Nama Toko Aktif --}}
        <div class="p-3 border-bottom d-none d-lg-block">
            <div class="mb-2">
                <img src="{{ asset('images/warungku-logo.png') }}" alt="WarungKu" class="app-logo-lg">
                <small class="text-muted d-block mt-1" style="font-size: 0.75rem;">Sistem Kasir &amp; Stok</small>
            </div>
            <div class="bg-light rounded-3 p-2 border mt-2">
                <small class="text-muted d-block" style="font-size: 0.7rem;">TOKO AKTIF</small>
                <div class="fw-semibold text-dark small text-truncate" title="{{ auth()->user()->nama_toko ?? 'WarungKu' }}">
                    {{ auth()->user()->nama_toko ?? 'WarungKu' }}
                </div>
            </div>
        </div>

        {{-- Daftar Menu Utama --}}
        <div class="offcanvas-body flex-column justify-content-between p-3">
            <ul class="nav flex-column gap-1 sidebar-nav">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                        <i class="bi bi-speedometer2"></i>
                        <span>Dashboard</span>
                    </a>
                </li>

                <li class="nav-item mt-2">
                    <small class="text-uppercase text-muted fw-bold px-2" style="font-size: 0.7rem;">Master &amp; Persediaan</small>
                </li>
                <li class="nav-item">
                    @php $hasProducts = Route::has('produk.index'); @endphp
                    <a class="nav-link {{ request()->routeIs('produk.*') ? 'active' : ($hasProducts ? '' : 'disabled-link') }}"
                       href="{{ $hasProducts ? route('produk.index') : '#' }}">
                        <i class="bi bi-box-seam"></i>
                        <span>Produk</span>
                    </a>
                </li>
                <li class="nav-item">
                    @php $hasCategories = Route::has('kategori.index'); @endphp
                    <a class="nav-link {{ request()->routeIs('kategori.*') ? 'active' : ($hasCategories ? '' : 'disabled-link') }}"
                       href="{{ $hasCategories ? route('kategori.index') : '#' }}">
                        <i class="bi bi-tags"></i>
                        <span>Kategori</span>
                    </a>
                </li>
                <li class="nav-item">
                    @php $hasLowStock = Route::has('stok-menipis.index'); @endphp
                    <a class="nav-link {{ request()->routeIs('stok-menipis.*') ? 'active' : ($hasLowStock ? '' : 'disabled-link') }}"
                       href="{{ $hasLowStock ? route('stok-menipis.index') : '#' }}">
                        <i class="bi bi-exclamation-triangle"></i>
                        <span>Stok Menipis</span>
                        @if (($jumlahStokMenipisSidebar ?? 0) > 0)
                            <span class="badge rounded-pill {{ request()->routeIs('stok-menipis.*') ? 'bg-white text-danger' : 'bg-danger' }} ms-auto">
                                {{ $jumlahStokMenipisSidebar }}
                            </span>
                        @endif
                    </a>
                </li>

                <li class="nav-item mt-2">
                    <small class="text-uppercase text-muted fw-bold px-2" style="font-size: 0.7rem;">Operasional</small>
                </li>
                <li class="nav-item">
                    @php $hasTransactionCreate = Route::has('transaksi.create'); @endphp
                    <a class="nav-link {{ request()->routeIs('transaksi.create') ? 'active' : ($hasTransactionCreate ? '' : 'disabled-link') }}"
                       href="{{ $hasTransactionCreate ? route('transaksi.create') : '#' }}">
                        <i class="bi bi-cart-check"></i>
                        <span>Transaksi</span>
                    </a>
                </li>
                <li class="nav-item">
                    @php $hasTransactions = Route::has('transaksi.index'); @endphp
                    <a class="nav-link {{ request()->routeIs('transaksi.index') || request()->routeIs('transaksi.show') ? 'active' : ($hasTransactions ? '' : 'disabled-link') }}"
                       href="{{ $hasTransactions ? route('transaksi.index') : '#' }}">
                        <i class="bi bi-receipt"></i>
                        <span>Riwayat Transaksi</span>
                    </a>
                </li>
            </ul>

            {{-- Info Pengguna & Tombol Logout --}}
            <div class="border-top pt-3 mt-3">
                <div class="d-flex align-items-center gap-2 mb-2 px-1">
                    <div class="bg-secondary-subtle text-secondary rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 34px; height: 34px;">
                        <i class="bi bi-person-fill"></i>
                    </div>
                    <div class="overflow-hidden">
                        <div class="fw-semibold text-dark small text-truncate">{{ auth()->user()->nama_pemilik ?? 'Pemilik Toko' }}</div>
                        <div class="text-muted" style="font-size: 0.75rem;">{{ '@' . (auth()->user()->username ?? '') }}</div>
                    </div>
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger btn-sm w-100 d-flex align-items-center justify-content-center gap-2">
                        <i class="bi bi-box-arrow-left"></i>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    {{-- Area Konten Utama --}}
    <div class="main-wrapper min-vh-100 d-flex flex-column">
        <header class="bg-white border-bottom px-4 py-3 d-none d-lg-flex align-items-center justify-content-between">
            <h1 class="h5 fw-bold text-dark mb-0">@yield('page-title', 'Dashboard')</h1>
            <span class="text-muted small">
                <i class="bi bi-calendar3 me-1"></i> {{ now()->translatedFormat('d F Y') }}
            </span>
        </header>

        <main class="p-3 p-md-4 flex-grow-1">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif

            @if (session('warning'))
                <div class="alert alert-warning alert-dismissible fade show shadow-sm" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('warning') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif

            @yield('content')
        </main>

        <footer class="bg-white border-top px-4 py-3 text-center text-md-start">
            <small class="text-muted">&copy; {{ date('Y') }} WarungKu &bull; Manajemen Persediaan &amp; Kasir Warung</small>
        </footer>
    </div>

    @stack('scripts')
</body>
</html>
