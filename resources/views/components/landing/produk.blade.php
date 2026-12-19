@php
    $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');

    $produk = [
        ['nama' => 'Beras 5 kg', 'kategori' => 'Sembako', 'hargaJual' => 72000, 'stok' => 8, 'stokMin' => 3, 'satuan' => 'sak', 'menipis' => false],
        ['nama' => 'Minyak goreng 1 L', 'kategori' => 'Sembako', 'hargaJual' => 18000, 'stok' => 2, 'stokMin' => 6, 'satuan' => 'botol', 'menipis' => true],
        ['nama' => 'Kopi sachet', 'kategori' => 'Minuman', 'hargaJual' => 2500, 'stok' => 24, 'stokMin' => 10, 'satuan' => 'sachet', 'menipis' => false],
        ['nama' => 'Gula pasir 1 kg', 'kategori' => 'Sembako', 'hargaJual' => 16000, 'stok' => 12, 'stokMin' => 5, 'satuan' => 'kg', 'menipis' => false],
    ];
@endphp

<div class="row g-3 mb-3">
    <div class="col-4">
        <div class="mini-card">
            <small class="text-body-secondary d-block">Total produk</small>
            <div class="fw-bold text-dark tnum">48</div>
        </div>
    </div>
    <div class="col-4">
        <div class="mini-card">
            <small class="text-body-secondary d-block">Kategori</small>
            <div class="fw-bold text-dark tnum">6</div>
        </div>
    </div>
    <div class="col-4">
        <div class="mini-card">
            <small class="text-body-secondary d-block">Stok menipis</small>
            <div class="fw-bold text-danger tnum">3</div>
        </div>
    </div>
</div>

<div class="mini-card">
    <div class="fw-bold text-dark mb-2">Daftar Produk &amp; Kategori</div>
    @foreach ($produk as $p)
        <div class="d-flex justify-content-between align-items-center py-2 border-top gap-2">
            <div>
                <div class="fw-semibold text-dark">{{ $p['nama'] }}</div>
                <small class="text-body-secondary">{{ $p['kategori'] }} · Stok {{ $p['stok'] }} {{ $p['satuan'] }} (min {{ $p['stokMin'] }})</small>
            </div>
            <div class="text-end">
                <div class="fw-bold tnum text-nowrap">{{ $rp($p['hargaJual']) }}</div>
                @if ($p['menipis'])
                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle">Stok Menipis</span>
                @else
                    <span class="badge bg-success-subtle text-success border border-success-subtle">Stok Aman</span>
                @endif
            </div>
        </div>
    @endforeach
</div>
