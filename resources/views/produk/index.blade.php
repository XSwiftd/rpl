@extends('layouts.app')

@section('title', 'Manajemen Produk')
@section('page_title', 'Daftar Produk')

@section('content')
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
            <div>
                <h6 class="fw-bold mb-0">Data Produk Toko</h6>
                <small class="text-muted">Kelola harga, stok, batas stok minimum, dan lead time barang</small>
            </div>
            <a href="{{ route('produk.create') }}" class="btn btn-success btn-sm">
                <i class="bi bi-plus-lg me-1"></i>Tambah Produk
            </a>
        </div>

        <div class="card-body">
            <!-- Form Pencarian Produk Berdasarkan Nama -->
            <form action="{{ route('produk.index') }}" method="GET" class="row g-2 mb-3">
                <div class="col-12 col-sm-8 col-md-5">
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="bi bi-search"></i></span>
                        <input type="text"
                               name="cari"
                               class="form-control"
                               value="{{ $cari }}"
                               placeholder="Cari nama produk...">
                    </div>
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-primary btn-sm px-3 py-2">Cari</button>
                    @if ($cari !== '')
                        <a href="{{ route('produk.index') }}" class="btn btn-outline-secondary btn-sm px-3 py-2">Reset</a>
                    @endif
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th style="width: 55px;">No</th>
                            <th>Nama Produk</th>
                            <th>Kategori</th>
                            <th class="text-end">Harga Beli</th>
                            <th class="text-end">Harga Jual</th>
                            <th class="text-center">Stok</th>
                            <th class="text-center">Stok Min.</th>
                            <th class="text-center">Lead Time</th>
                            <th class="text-center" style="width: 210px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($produkList as $index => $produk)
                            @php($menipis = $produk->isStokMenipis())
                            <tr>
                                <td>{{ $produkList->firstItem() + $index }}</td>
                                <td>
                                    <div class="fw-semibold">{{ $produk->nama_produk }}</div>
                                    @if ($menipis)
                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle mt-1">
                                            Stok Menipis
                                        </span>
                                    @else
                                        <span class="badge bg-success-subtle text-success border border-success-subtle mt-1">
                                            Stok Aman
                                        </span>
                                    @endif
                                </td>
                                <td>{{ $produk->kategori->nama_kategori ?? '-' }}</td>
                                <td class="text-end">@rupiah($produk->harga_beli)</td>
                                <td class="text-end fw-semibold">@rupiah($produk->harga_jual)</td>
                                <td class="text-center {{ $menipis ? 'text-danger fw-bold' : '' }}">
                                    {{ $produk->stok_saat_ini }} {{ $produk->satuan }}
                                </td>
                                <td class="text-center">{{ $produk->stok_minimum }} {{ $produk->satuan }}</td>
                                <td class="text-center">{{ $produk->lead_time }} hari</td>
                                <td class="text-center">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('produk.show', $produk->id_produk) }}"
                                           class="btn btn-info btn-sm text-white">
                                            <i class="bi bi-eye"></i> Detail
                                        </a>
                                        <a href="{{ route('produk.edit', $produk->id_produk) }}"
                                           class="btn btn-warning btn-sm">
                                            <i class="bi bi-pencil-square"></i> Ubah
                                        </a>
                                        <form action="{{ route('produk.destroy', $produk->id_produk) }}"
                                              method="POST"
                                              class="d-inline"
                                              onsubmit="return confirm('Yakin ingin menghapus produk \'{{ $produk->nama_produk }}\'?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">
                                                <i class="bi bi-trash"></i> Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center text-muted py-4">
                                    @if ($cari !== '')
                                        Tidak ditemukan produk dengan nama "<strong>{{ $cari }}</strong>".
                                    @else
                                        Belum ada produk terdaftar. Klik <strong>Tambah Produk</strong> untuk menambahkan barang.
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $produkList->links() }}
            </div>
        </div>
    </div>
@endsection