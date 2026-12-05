@extends('layouts.app')

@section('title', 'Manajemen Kategori')
@section('page_title', 'Kategori Produk')

@section('content')
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3 d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2">
            <div>
                <h6 class="fw-bold mb-0">Daftar Kategori Toko</h6>
                <small class="text-muted">Kelompokkan barang dagangan agar mudah dikelola</small>
            </div>
            <a href="{{ route('kategori.create') }}" class="btn btn-success btn-sm">
                <i class="bi bi-plus-lg me-1"></i>Tambah Kategori
            </a>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th style="width: 60px;">No</th>
                            <th>Nama Kategori</th>
                            <th style="width: 150px;">Jumlah Produk</th>
                            <th style="width: 180px;" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($kategoriList as $index => $item)
                            <tr>
                                <td>{{ $kategoriList->firstItem() + $index }}</td>
                                <td class="fw-semibold">{{ $item->nama_kategori }}</td>
                                <td>
                                    <span class="badge bg-secondary-subtle text-dark border">
                                        {{ $item->produk_count }} Produk
                                    </span>
                                </td>
                                <td class="text-center">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('kategori.edit', $item->id_kategori) }}"
                                           class="btn btn-warning btn-sm">
                                            <i class="bi bi-pencil-square"></i> Ubah
                                        </a>
                                        <form action="{{ route('kategori.destroy', $item->id_kategori) }}"
                                              method="POST"
                                              class="d-inline"
                                              onsubmit="return confirm('Yakin ingin menghapus kategori \'{{ $item->nama_kategori }}\'?')">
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
                                <td colspan="4" class="text-center text-muted py-4">
                                    Belum ada kategori terdaftar. Klik <strong>Tambah Kategori</strong> untuk memulai.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $kategoriList->links() }}
            </div>
        </div>
    </div>
@endsection