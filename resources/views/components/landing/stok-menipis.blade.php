@php
    $rows = [
        [
            'name' => 'Minyak goreng 1 L',
            'category' => 'Sembako',
            'stock' => 2,
            'minStock' => 6,
            'unit' => 'botol',
            'status' => 'Stok Menipis',
            'badge' => 'bg-warning text-dark',
        ],
        [
            'name' => 'Kopi sachet',
            'category' => 'Minuman',
            'stock' => 0,
            'minStock' => 10,
            'unit' => 'sachet',
            'status' => 'Stok Habis',
            'badge' => 'bg-danger',
        ],
        [
            'name' => 'Telur 1 kg',
            'category' => 'Sembako',
            'stock' => 4,
            'minStock' => 5,
            'unit' => 'kg',
            'status' => 'Stok Menipis',
            'badge' => 'bg-warning text-dark',
        ],
    ];
@endphp

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-header bg-white border-bottom py-3 px-3 px-sm-4">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div>
                <div class="fw-bold text-dark">
                    <i class="bi bi-exclamation-triangle text-warning me-1" aria-hidden="true"></i> Peringatan Stok Menipis
                </div>
                <small class="text-muted">Barang dengan stok saat ini sama dengan atau di bawah batas minimum.</small>
            </div>

            <span class="badge bg-danger-subtle text-danger border border-danger-subtle">3 barang</span>
        </div>
    </div>

    <div class="card-body p-0">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 px-3 px-sm-4 py-3 border-bottom">
            <span class="small text-muted">
                <strong class="text-dark tnum">3</strong> barang perlu segera diisi
            </span>
            <span class="small text-muted">
                Stok habis
                <strong class="text-danger tnum ms-1">1 barang</strong>
            </span>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 table-preview">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3 ps-sm-4">Produk</th>
                        <th class="d-none d-sm-table-cell">Kategori</th>
                        <th class="text-center">Stok / Min</th>
                        <th class="text-end pe-3 pe-sm-4">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($rows as $row)
                        <tr>
                            <td class="ps-3 ps-sm-4">
                                <div class="fw-semibold text-dark">{{ $row['name'] }}</div>
                                <small class="text-muted">{{ $row['stock'] }} {{ $row['unit'] }} tersisa</small>
                            </td>
                            <td class="d-none d-sm-table-cell">
                                <span class="badge bg-light text-body-secondary border">{{ $row['category'] }}</span>
                            </td>
                            <td class="text-center text-nowrap">
                                <span class="fw-bold {{ $row['stock'] <= 0 ? 'text-danger' : 'text-dark' }} tnum">{{ $row['stock'] }}</span>
                                <span class="text-muted small">/ <span class="tnum">{{ $row['minStock'] }}</span> {{ $row['unit'] }}</span>
                            </td>
                            <td class="text-end pe-3 pe-sm-4 text-nowrap">
                                <span class="badge {{ $row['badge'] }}">{{ $row['status'] }}</span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="px-3 px-sm-4 py-3 border-top">
            <p class="text-muted mb-0" style="font-size: 0.75rem;">
                Contoh tampilan daftar peringatan. Produk otomatis masuk daftar saat stok menyentuh batas minimum.
            </p>
        </div>
    </div>
</div>
