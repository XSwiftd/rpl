@extends('layouts.app')

@section('title', 'Daftar Produk')
@section('page-title', 'Manajemen Produk')

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h2 class="h5 fw-bold text-dark mb-1">Daftar Produk Warung</h2>
            <p class="text-muted small mb-0">Kelola informasi barang dagangan, harga jual, harga beli, dan batas stok minimum.</p>
        </div>
        <div>
            <a href="{{ route('produk.create') }}" class="btn btn-primary fw-semibold">
                <i class="bi bi-plus-lg me-1"></i> Tambah Produk
            </a>
        </div>
    </div>

    {{-- Form Pencarian dan Filter Kategori --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-3">
            <form method="GET" action="{{ route('produk.index') }}" class="row g-2 align-items-end">
                <div class="col-12 col-md-5">
                    <label for="search" class="form-label small fw-semibold text-muted mb-1">Cari Nama Produk</label>
                    <input
                        type="text"
                        class="form-control"
                        id="search"
                        name="search"
                        value="{{ $search }}"
                        placeholder="Ketik nama barang (contoh: Beras, Mie Instan)..."
                    >
                </div>

                <div class="col-12 col-md-4">
                    <label for="category_id" class="form-label small fw-semibold text-muted mb-1">Filter Kategori</label>
                    <select class="form-select" id="category_id" name="category_id">
                        <option value="">Semua Kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id_kategori }}" {{ (string) $categoryId === (string) $category->id_kategori ? 'selected' : '' }}>
                                {{ $category->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-grow-1">
                        <i class="bi bi-search me-1"></i> Cari
                    </button>
                    @if ($search || $categoryId)
                        <a href="{{ route('produk.index') }}" class="btn btn-outline-secondary" title="Reset Filter">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    {{-- Tabel Daftar Produk --}}
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4" style="width: 5%;">No</th>
                            <th>Nama Produk</th>
                            <th>Kategori</th>
                            <th class="text-end">Harga Beli</th>
                            <th class="text-end">Harga Jual</th>
                            <th class="text-center">Stok</th>
                            <th class="text-center">Status</th>
                            <th class="text-end pe-4" style="width: 18%;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($produkList as $index => $produk)
                            @php
                                $isLowStock = $produk->isStokMenipis();
                            @endphp
                            <tr>
                                <td class="ps-4 text-muted small">{{ $produkList->firstItem() + $index }}</td>
                                <td>
                                    <div class="fw-semibold text-dark">{{ $produk->nama_produk }}</div>
                                    <small class="text-muted">Satuan: {{ $produk->satuan }}</small>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border">{{ $produk->kategori->nama_kategori ?? '-' }}</span>
                                </td>
                                <td class="text-end text-muted">
                                    Rp {{ number_format($produk->harga_beli, 0, ',', '.') }}
                                </td>
                                <td class="text-end fw-semibold text-dark">
                                    Rp {{ number_format($produk->harga_jual, 0, ',', '.') }}
                                </td>
                                <td class="text-center">
                                    <span class="fw-bold {{ $isLowStock ? 'text-danger' : 'text-dark' }}">
                                        {{ $produk->stok_saat_ini }}
                                    </span>
                                    <small class="text-muted d-block" style="font-size: 0.72rem;">
                                        Min: {{ $produk->stok_minimum }}
                                    </small>
                                </td>
                                <td class="text-center">
                                    @if ($produk->stok_saat_ini <= 0)
                                        <span class="badge bg-danger">Habis</span>
                                    @elseif ($isLowStock)
                                        <span class="badge bg-warning text-dark">Menipis</span>
                                    @else
                                        <span class="badge bg-success-subtle text-success border border-success-subtle">Aman</span>
                                    @endif
                                </td>
                                <td class="text-end pe-4">
                                    <div class="btn-group btn-group-sm" role="group">
                                        <a href="{{ route('produk.show', $produk->id_produk) }}" class="btn btn-outline-info" title="Lihat Detail">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('produk.edit', $produk->id_produk) }}" class="btn btn-outline-warning" title="Ubah Produk">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('produk.destroy', $produk->id_produk) }}" method="POST" class="d-inline"
                                              onsubmit="return confirm('Yakin ingin menghapus produk {{ addslashes($produk->nama_produk) }}?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger rounded-end" title="Hapus Produk">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5 text-muted">
                                    <i class="bi bi-box-seam fs-1 d-block mb-2 text-secondary"></i>
                                    @if ($search || $categoryId)
                                        <div class="fw-semibold">Produk tidak ditemukan</div>
                                        <small>Coba gunakan kata kunci pencarian atau pilihan kategori lain.</small>
                                    @else
                                        <div class="fw-semibold">Belum ada produk tercatat</div>
                                        <small>Klik tombol <strong>Tambah Produk</strong> untuk mulai mengisi daftar barang warung.</small>
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if ($produkList->hasPages())
            <div class="card-footer bg-white border-top py-3 px-4">
                {{ $produkList->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
@endsection
