@extends('layouts.landing')

@section('title', 'WarungKu: produk, kasir, dan stok untuk warung kelontong')

@section('content')
@php
    $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');

    $nav = ['#fitur' => 'Fitur', '#demo' => 'Contoh', '#cara-pakai' => 'Cara pakai', '#perbandingan' => 'Dulu & sekarang', '#tanya' => 'Tanya'];

    $problems = [
        'Telur masih cukup untuk besok?' => 'Baru sadar stok tinggal sedikit setelah pelanggan mau membeli.',
        'Harga jual barang ini berapa?' => 'Daftar harga dan stok tercampur di catatan lama, susah dicek ulang.',
        'Tadi pelanggan bayar tunai atau utang?' => 'Transaksi harian dicatat manual, kadang lupa menuliskan metode bayarnya.',
        'Barang ini masuk kategori apa?' => 'Produk makin banyak, tapi belum dikelompokkan sehingga sulit dicari.',
    ];

    $features = [
        ['bi-cart-check', 'primary', 'Kasir praktis', 'Pilih barang, masukkan jumlah, lalu bayar tunai atau utang. Stok tidak cukup? Transaksi otomatis ditolak, dan kembalian tunai dihitung otomatis.'],
        ['bi-box-seam', 'success', 'Produk & kategori rapi', 'Kelompokkan barang per kategori. Simpan nama produk, harga beli, harga jual, satuan, stok saat ini, dan batas stok minimum.'],
        ['bi-exclamation-triangle', 'warning', 'Peringatan stok menipis', 'Barang yang stoknya sudah menyentuh atau di bawah batas minimum langsung masuk daftar stok menipis. Barang dengan stok habis ditandai merah.'],
        ['bi-shield-check', 'secondary', 'Akun & akses toko', 'Daftarkan toko, lalu masuk dengan username dan password. Setiap toko punya ruang data sendiri yang hanya bisa diakses melalui akunnya.'],
    ];

    $tabs = [
        'kasir' => ['Kasir', 'bi-cart-check', 'Pilih barang, tentukan cara bayarnya', 'Mau bayar tunai atau utang, semuanya bisa dicatat langsung.', ['Jumlah melebihi stok otomatis ditolak', 'Stok berkurang setelah transaksi disimpan', 'Transaksi utang tercatat sebagai bon belum lunas']],
        'produk' => ['Produk', 'bi-box-seam', 'Produk dan kategori tersimpan rapi', 'Atur barang dagangan lengkap dengan harga dan batas stok minimumnya.', ['Kelompokkan produk ke dalam kategori', 'Simpan harga beli, harga jual, dan satuan', 'Tentukan batas stok minimum per barang']],
        'menipis' => ['Menipis', 'bi-exclamation-triangle', 'Tahu barang yang perlu segera diisi', 'Barang yang stoknya mulai menipis langsung masuk daftar peringatan.', ['Stok menyentuh batas minimum langsung terdeteksi', 'Barang dengan stok habis ditandai merah', 'Daftar bisa dicari berdasarkan nama produk']],
    ];

    $items = [['Beras 5 kg', 'Sisa 8 sak', 72000, 2, 'sak'], ['Telur 1 kg', 'Sisa 6 kg', 28000, 2, 'kg'], ['Indomie goreng', 'Sisa 35 bungkus', 3500, 5, 'bungkus']];
    $total = collect($items)->sum(fn ($i) => $i[2] * $i[3]);

    $steps = [
        ['bi-person-plus', 'Buat akun toko', 'Isi nama pemilik, nama toko, username, dan password untuk mulai menggunakan WarungKu.'],
        ['bi-basket', 'Masukkan barang dagangan', 'Catat nama barang, kategori, harga beli, harga jual, stok, dan batas stok minimum.'],
        ['bi-receipt', 'Mulai catat penjualan', 'Pilih barang, masukkan jumlah, lalu pilih tunai atau utang. Stok otomatis berkurang dan peringatan stok menipis langsung aktif.'],
    ];

    $compare = [
        ['bi-shield-check', 'Akun & akses toko', 'Buku catatan toko berpindah tangan dan gampang tercecer.', 'Daftar dan masuk dengan akun toko sendiri. Data tiap toko terpisah dan hanya bisa diakses pemiliknya.'],
        ['bi-tags', 'Produk & kategori', 'Harga dan stok dihafal atau ditulis terpisah di kertas.', 'Semua produk tersimpan per kategori lengkap dengan harga dan batas stok minimum.'],
        ['bi-cart-check', 'Transaksi penjualan', 'Total belanja dihitung manual dan metode bayar sering lupa dicatat.', 'Pilih barang dan jumlah, total langsung terhitung. Tunai atau utang, stok berkurang otomatis.'],
        ['bi-exclamation-triangle', 'Stok menipis', 'Baru sadar barang habis setelah pelanggan mencarinya.', 'Barang yang menyentuh batas minimum langsung masuk daftar peringatan stok menipis.'],
    ];

    $faqs = [
        ['Harus instal aplikasi dulu?', 'Tidak perlu. Buka WarungKu lewat browser di HP atau komputer, lalu login dengan username.'],
        ['Apakah transaksi bisa dibayar utang?', 'Bisa. Saat mencatat transaksi, pilih metode Utang (Bon), lalu pilih pelanggan terdaftar atau isi data pelanggan baru. Bon tercatat dengan status Belum Lunas.'],
        ['Bagaimana cara mengelompokkan produk?', 'Buat kategori lebih dulu, lalu pilih kategori tersebut saat menambah atau mengubah produk.'],
        ['Stok bisa minus?', 'Tidak bisa. Transaksi dengan jumlah melebihi stok akan otomatis ditolak.'],
        ['Data warung bisa dilihat toko lain?', 'Tidak. Setiap toko punya data sendiri yang hanya bisa diakses melalui akunnya.'],
        ['Kapan barang masuk daftar stok menipis?', 'Saat stok saat ini sama dengan atau lebih kecil dari batas stok minimum yang diatur pada produk.'],
        ['Sudah mendukung QRIS dan cetak struk?', 'Belum. Saat ini pembayaran hanya tersedia melalui tunai dan utang.'],
        ['WarungKu cocok untuk usaha apa?', 'Cocok untuk warung kelontong dan toko sembako yang dikelola satu pemilik. Fitur banyak cabang dan akun kasir terpisah belum tersedia.'],
    ];
@endphp

<header class="sticky-top">
    <div class="container">
        <div class="d-flex align-items-center justify-content-between gap-3 py-2 py-sm-3">
            <a href="{{ route('home') }}" class="d-flex align-items-center text-decoration-none" aria-label="WarungKu, kembali ke atas">
                <img src="{{ asset('images/warungku-logo.png') }}" alt="WarungKu" class="brand-logo">
            </a>
            <nav class="d-none d-lg-flex align-items-center gap-4" aria-label="Bagian halaman">
                @foreach ($nav as $href => $label)
                    <a href="{{ $href }}" class="nav-link-landing">{{ $label }}</a>
                @endforeach
            </nav>
            <div class="d-flex align-items-center gap-3">
                <a href="{{ route('login') }}" class="d-none d-sm-inline text-decoration-none fw-semibold text-body-secondary">Masuk</a>
                <a href="{{ route('register') }}" class="btn btn-primary fw-semibold px-3">Daftar</a>
            </div>
        </div>
    </div>
</header>

<main id="isi">
    {{-- Hero --}}
    <div class="hero-wrap">
        <section class="container pt-5 pb-5">
            <div class="row g-4 g-lg-5 align-items-center py-lg-4">
                <div class="col-lg-6">
                    <h1 class="hero-title fw-bold text-dark">
                        Temani setiap langkah <span class="text-primary">mengelola</span> warungmu.
                    </h1>
                    <p class="fs-5 text-body-secondary mt-4 mb-0" style="max-width: 34rem;">
                        Catat penjualan, kelola produk, dan pantau stok menipis dengan lebih mudah. Semua dalam satu tempat.
                    </p>
                    <div class="d-flex flex-column flex-sm-row align-items-sm-center gap-3 mt-4">
                        <a href="{{ route('register') }}" class="btn btn-primary btn-lg px-4 fw-semibold">
                            Daftarkan toko saya <i class="bi bi-arrow-right ms-1" aria-hidden="true"></i>
                        </a>
                        <a href="#demo" class="btn btn-outline-secondary btn-lg px-4 fw-semibold bg-white">
                            <i class="bi bi-play-circle me-1" aria-hidden="true"></i> Lihat contoh
                        </a>
                    </div>
                    <div class="trust-strip">
                        @foreach (['Buka lewat browser', 'Bisa dari HP atau komputer', 'Data tiap toko terpisah'] as $t)
                            <span><i class="bi bi-check-circle-fill" aria-hidden="true"></i> {{ $t }}</span>
                        @endforeach
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="hero-visual">
                        <x-landing.ringkasan />
                    </div>
                </div>
            </div>
        </section>

        <div class="hero-wave" aria-hidden="true">
            <svg viewBox="0 0 1440 120" preserveAspectRatio="none" focusable="false">
                <path class="wave-front" d="M0,52 C170,86 340,104 540,100 C760,96 940,54 1130,42 C1260,34 1360,42 1440,56 L1440,120 L0,120 Z" />
            </svg>
        </div>
    </div>

    {{-- Masalah --}}
    <section class="py-5">
        <div class="container py-lg-4">
            <div class="row g-4 g-lg-5 align-items-center">
                <div class="col-lg-5">
                    <h2 class="section-title fw-bold text-dark">Setiap hari jualan, tapi urusan hitung-hitungan masih bikin repot?</h2>
                    <p class="text-body-secondary mt-3 mb-4" style="max-width: 26rem;">
                        Buku catatan mungkin sudah penuh, tapi beberapa hal tetap saja sering terlupa. Mulai dari stok barang, daftar harga produk, sampai transaksi penjualan hari ini.
                    </p>
                    <a href="#fitur" class="fw-semibold text-decoration-none">Lihat fitur-fiturnya <i class="bi bi-arrow-down-short"></i></a>
                </div>
                <div class="col-lg-7">
                    <div class="paper">
                        <div class="paper-title"><i class="bi bi-pencil me-2" aria-hidden="true"></i>Yang sering jadi pertanyaan saat warung tutup:</div>
                        <ol class="paper-list">
                            @foreach ($problems as $q => $a)
                                <li><strong>{{ $q }}</strong><span>{{ $a }}</span></li>
                            @endforeach
                        </ol>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Fitur --}}
    <section id="fitur" class="scroll-target bg-white border-top border-bottom">
        <div class="container py-5">
            <div class="text-center mx-auto" style="max-width: 40rem;">
                <h2 class="section-title fw-bold text-dark">Selesai jualan, catatannya sudah siap.</h2>
                <p class="text-body-secondary mt-3">Catat transaksi sekali, stok otomatis berkurang, produk tersimpan per kategori, dan barang yang mulai menipis langsung terlihat.</p>
            </div>
            <div class="row g-3 g-lg-4 mt-3">
                @foreach ($features as [$ikon, $tone, $judul, $isi])
                    <div class="col-md-6 col-lg-3">
                        <div class="bento-card h-100">
                            <span class="tone tone-{{ $tone }}"><i class="bi {{ $ikon }}" aria-hidden="true"></i></span>
                            <h3 class="fs-5 fw-bold text-dark mt-3">{{ $judul }}</h3>
                            <p class="text-body-secondary mb-0">{{ $isi }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Demo --}}
    <section id="demo" class="scroll-target py-5">
        <div class="container py-lg-4">
            <div class="text-center mx-auto mb-4" style="max-width: 40rem;">
                <h2 class="section-title fw-bold text-dark">Lihat bagaimana WarungKu membantu mengurus warung</h2>
            </div>

            <div x-data="produk">
                <div class="d-flex justify-content-center">
                    <div class="tab-pill" role="tablist" aria-label="Bagian fitur">
                        @foreach ($tabs as $key => $t)
                            <button type="button" id="tab-{{ $key }}" role="tab" aria-controls="panel-{{ $key }}"
                                :aria-selected="tab === '{{ $key }}'" :class="tab === '{{ $key }}' ? 'active' : ''"
                                @click="choose('{{ $key }}')">
                                <i class="bi {{ $t[1] }} me-1" aria-hidden="true"></i> {{ $t[0] }}
                            </button>
                        @endforeach
                    </div>
                </div>

                @foreach ($tabs as $key => $t)
                    <div id="panel-{{ $key }}" role="tabpanel" aria-labelledby="tab-{{ $key }}"
                        x-show="tab === '{{ $key }}'" @if (! $loop->first) x-cloak @endif class="mt-4">
                        <div class="row g-4 g-lg-5 align-items-center">
                            <div class="col-lg-4">
                                <h3 class="fs-3 fw-bold text-dark">{{ $t[2] }}</h3>
                                <p class="text-body-secondary mt-2">{{ $t[3] }}</p>
                                <ul class="check-list mt-3">
                                    @foreach ($t[4] as $p)
                                        <li><i class="bi bi-check2-circle" aria-hidden="true"></i><span>{{ $p }}</span></li>
                                    @endforeach
                                </ul>
                                <a href="{{ route('register') }}" class="btn btn-primary fw-semibold mt-4">Coba untuk tokomu</a>
                            </div>

                            <div class="col-lg-8">
                                <div class="window">
                                    <div class="window-bar">
                                        <span></span><span></span><span></span>
                                        <div class="window-url"><i class="bi bi-lock-fill me-1"></i> warungku/{{ $key }}</div>
                                    </div>
                                    <div class="window-body">
                                        @if ($key === 'kasir')
                                            <div class="row g-3">
                                                <div class="col-md-7">
                                                    <div class="mini-card h-100">
                                                        <div class="fw-bold text-dark mb-2">Daftar Barang Dibeli</div>
                                                        @foreach ($items as [$nama, $stok, $harga, $qty, $satuan])
                                                            <div class="d-flex justify-content-between align-items-center py-2 border-top">
                                                                <div>
                                                                    <div class="fw-semibold text-dark">{{ $nama }}</div>
                                                                    <small class="text-body-secondary">{{ $stok }} · {{ $qty }} {{ $satuan }} × {{ $rp($harga) }}</small>
                                                                </div>
                                                                <span class="fw-semibold tnum text-nowrap">{{ $rp($harga * $qty) }}</span>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                                <div class="col-md-5">
                                                    <div class="mini-card h-100">
                                                        <div class="total-box">
                                                            <small>Total tagihan</small>
                                                            <div class="tnum">{{ $rp($total) }}</div>
                                                        </div>
                                                        <div class="d-flex gap-2 mt-3">
                                                            <span class="btn btn-outline-success active flex-fill btn-sm fw-semibold"><i class="bi bi-cash-coin me-1"></i> Tunai</span>
                                                            <span class="btn btn-outline-warning text-dark flex-fill btn-sm fw-semibold"><i class="bi bi-journal-text me-1"></i> Utang</span>
                                                        </div>
                                                        <div class="d-flex justify-content-between mt-3 small"><span class="text-body-secondary">Diterima</span><span class="fw-semibold tnum">{{ $rp(250000) }}</span></div>
                                                        <div class="d-flex justify-content-between small"><span class="text-body-secondary">Kembalian</span><span class="fw-bold text-success tnum">{{ $rp(250000 - $total) }}</span></div>
                                                        <span class="btn btn-primary w-100 fw-semibold mt-3"><i class="bi bi-check2-circle me-1"></i> Simpan Transaksi</span>
                                                    </div>
                                                </div>
                                            </div>
                                        @elseif ($key === 'produk')
                                            <x-landing.produk />
                                        @else
                                            <x-landing.stok-menipis />
                                        @endif
                                    </div>
                                </div>
                                <p class="text-body-secondary small mt-2 mb-0 text-center">Angka dan nama di atas contoh, bukan data asli.</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Cara pakai --}}
    <section id="cara-pakai" class="scroll-target bg-white border-top border-bottom">
        <div class="container py-5">
            <div class="text-center mx-auto" style="max-width: 40rem;">
                <h2 class="section-title fw-bold text-dark">Mulai dari tiga langkah sederhana</h2>
                <p class="text-body-secondary mt-3">Nggak perlu langsung memasukkan semua barang. Mulai saja dari barang yang paling sering dibeli pelanggan, sisanya bisa ditambahkan nanti.</p>
            </div>
            <div class="timeline mt-4">
                @foreach ($steps as $i => [$ikon, $judul, $isi])
                    <div class="timeline-step">
                        <div class="timeline-dot"><i class="bi {{ $ikon }}" aria-hidden="true"></i><span>{{ $i + 1 }}</span></div>
                        <h3 class="fs-5 fw-bold text-dark mt-3">{{ $judul }}</h3>
                        <p class="text-body-secondary mb-0">{{ $isi }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Dulu & sekarang --}}
    <section id="perbandingan" class="scroll-target py-5">
        <div class="container py-lg-4">
            <div class="text-center mx-auto" style="max-width: 40rem;">
                <h2 class="section-title fw-bold text-dark">Catatan warung lebih mudah dicek, kapan saja</h2>
                <p class="text-body-secondary mt-3">Nggak perlu lagi buka buku atau menghitung ulang. Semua catatan bisa dilihat langsung dari HP.</p>
            </div>
            <div class="row g-3 g-lg-4 mt-3">
                @foreach ($compare as [$ikon, $label, $dulu, $kini])
                    <div class="col-md-6">
                        <div class="ba-card h-100">
                            <div class="ba-label"><i class="bi {{ $ikon }} me-2" aria-hidden="true"></i>{{ $label }}</div>
                            <div class="ba-before"><span>Dulu</span>{{ $dulu }}</div>
                            <div class="ba-after"><span>Sekarang</span>{{ $kini }}</div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Tanya --}}
    <section id="tanya" class="scroll-target bg-white border-top border-bottom">
        <div class="container py-5">
            <div class="row g-4 g-lg-5">
                <div class="col-lg-4">
                    <div class="faq-heading">
                        <h2 class="section-title fw-bold text-dark">Masih ada yang ingin ditanyakan?</h2>
                        <p class="text-body-secondary mt-3 mb-0">Beberapa hal yang mungkin ingin kamu tahu sebelum mulai menggunakan WarungKu.</p>
                    </div>
                </div>
                <div class="col-lg-8">
                    <div class="faq">
                        @foreach ($faqs as [$tanya, $jawab])
                            <details>
                                <summary class="d-flex align-items-start justify-content-between gap-4">
                                    <span class="faq-question fw-semibold text-dark">{{ $tanya }}</span>
                                    <span class="faq-plus text-body-secondary fs-5 lh-1" aria-hidden="true"><i class="bi bi-plus-lg"></i></span>
                                </summary>
                                <p class="text-body-secondary mt-2 mb-0">{{ $jawab }}</p>
                            </details>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Penutup --}}
    <section class="py-5">
        <div class="container py-lg-3">
            <div class="cta-card">
                <div class="row align-items-center g-4">
                    <div class="col-lg-7">
                        <h2 class="section-title fw-bold">Yuk, mulai kelola warung lebih mudah</h2>
                        <p class="mt-3 mb-0 opacity-75" style="max-width: 34rem;">
                            Masukkan barang dagangan, isi harga dan stoknya. Setelah itu, WarungKu siap membantu mencatat penjualanmu.
                        </p>
                    </div>
                    <div class="col-lg-5">
                        <div class="d-flex flex-column gap-3 align-items-lg-end">
                            <a href="{{ route('register') }}" class="btn btn-light btn-lg px-4 fw-semibold text-primary">Daftarkan toko saya <i class="bi bi-arrow-right ms-1"></i></a>
                            <a href="{{ route('login') }}" class="text-white fw-semibold text-decoration-underline">Saya sudah punya akun</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<footer class="bg-white border-top">
    <div class="container py-4">
        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
            <div class="d-flex align-items-center gap-3">
                <img src="{{ asset('images/warungku-logo.png') }}" alt="WarungKu" class="brand-logo brand-logo-sm">
                <span class="text-body-secondary small">Teman praktis untuk mengelola warung sehari-hari.</span>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-4 small">
                @foreach ($nav as $href => $label)
                    <a href="{{ $href }}" class="text-body-secondary text-decoration-none">{{ $label }}</a>
                @endforeach
                <span class="text-body-secondary tnum">&copy; {{ now()->year }}</span>
            </div>
        </div>
    </div>
</footer>
@endsection
