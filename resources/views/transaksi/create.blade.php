@extends('layouts.app')

@section('title', 'Transaksi Penjualan')
@section('page_title', 'Kasir / Transaksi Penjualan Baru')

@section('content')
    @if ($produkList->isEmpty())
        <div class="alert alert-warning shadow-sm">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            Belum ada produk dengan stok tersedia di toko Anda. Silakan tambahkan produk atau perbarui stok di menu
            <a href="{{ route('produk.index') }}" class="alert-link">Produk</a> terlebih dahulu.
        </div>
    @else
        <form action="{{ route('transaksi.store') }}" method="POST" id="formTransaksi">
            @csrf

            <div class="row g-4">
                <!-- Kolom Kiri: Keranjang Item Belanja -->
                <div class="col-12 col-lg-8">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="fw-bold mb-0">Keranjang Transaksi</h6>
                                <small class="text-muted">Pilih satu atau lebih produk beserta jumlah pembeliannya</small>
                            </div>
                            <button type="button" class="btn btn-success btn-sm" id="btnTambahBaris">
                                <i class="bi bi-plus-circle me-1"></i>Tambah Item
                            </button>
                        </div>

                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered align-middle mb-0" id="tabelKeranjang">
                                    <thead>
                                        <tr>
                                            <th style="min-width: 220px;">Produk</th>
                                            <th class="text-end" style="width: 135px;">Harga Satuan</th>
                                            <th style="width: 115px;">Jumlah</th>
                                            <th class="text-end" style="width: 145px;">Subtotal</th>
                                            <th class="text-center" style="width: 65px;">Hapus</th>
                                        </tr>
                                    </thead>
                                    <tbody id="keranjangBody">
                                        @php($oldItems = old('items', [['id_produk' => '', 'jumlah' => 1]]))
                                        @foreach ($oldItems as $idx => $item)
                                            <tr class="baris-item">
                                                <td>
                                                    <select name="items[{{ $idx }}][id_produk]"
                                                            class="form-select pilih-produk"
                                                            required>
                                                        <option value="" data-harga="0" data-stok="0" data-satuan="">
                                                            -- Pilih Produk --
                                                        </option>
                                                        @foreach ($produkList as $produk)
                                                            <option value="{{ $produk->id_produk }}"
                                                                    data-harga="{{ (float) $produk->harga_jual }}"
                                                                    data-stok="{{ (int) $produk->stok_saat_ini }}"
                                                                    data-satuan="{{ $produk->satuan }}"
                                                                    {{ (string) ($item['id_produk'] ?? '') === (string) $produk->id_produk ? 'selected' : '' }}>
                                                                {{ $produk->nama_produk }} (Stok: {{ $produk->stok_saat_ini }} {{ $produk->satuan }})
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    <small class="text-muted info-stok d-block mt-1"></small>
                                                </td>
                                                <td class="text-end fw-semibold teks-harga-satuan">Rp 0</td>
                                                <td>
                                                    <input type="number"
                                                           name="items[{{ $idx }}][jumlah]"
                                                           class="form-control input-jumlah"
                                                           min="1"
                                                           value="{{ $item['jumlah'] ?? 1 }}"
                                                           required>
                                                </td>
                                                <td class="text-end fw-bold text-success teks-subtotal">Rp 0</td>
                                                <td class="text-center">
                                                    <button type="button"
                                                            class="btn btn-outline-danger btn-sm btn-hapus-baris"
                                                            title="Hapus baris">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Kolom Kanan: Ringkasan & Pembayaran -->
                <div class="col-12 col-lg-4">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white py-3">
                            <h6 class="fw-bold mb-0">Ringkasan &amp; Pembayaran</h6>
                        </div>

                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center bg-light p-3 rounded-3 mb-3">
                                <span class="fw-semibold text-dark">Total Pembayaran</span>
                                <span class="fs-4 fw-bold text-success" id="teksTotalBayar">Rp 0</span>
                            </div>

                            <div class="mb-3">
                                <label for="metode_pembayaran" class="form-label fw-semibold">
                                    Metode Pembayaran <span class="text-danger">*</span>
                                </label>
                                @php($metodeDipilih = old('metode_pembayaran', 'Tunai'))
                                <select name="metode_pembayaran" id="metode_pembayaran" class="form-select" required>
                                    <option value="Tunai" {{ $metodeDipilih === 'Tunai' ? 'selected' : '' }}>Tunai</option>
                                    <option value="Utang" {{ $metodeDipilih === 'Utang' ? 'selected' : '' }}>Utang (Bon)</option>
                                </select>
                            </div>

                            <!-- Bagian Pembayaran Tunai -->
                            <div id="panelTunai">
                                <div class="mb-3">
                                    <label for="uang_dibayar" class="form-label fw-semibold">
                                        Nominal Uang Dibayarkan (Rp) <span class="text-danger">*</span>
                                    </label>
                                    <input type="number"
                                           step="0.01"
                                           min="0"
                                           name="uang_dibayar"
                                           id="uang_dibayar"
                                           class="form-control"
                                           value="{{ old('uang_dibayar', 0) }}"
                                           placeholder="Masukkan uang diterima">
                                </div>

                                <div class="d-flex justify-content-between align-items-center border-top pt-2 mb-3">
                                    <span class="text-muted fw-semibold">Kembalian</span>
                                    <span class="fs-5 fw-bold text-primary" id="teksKembalian">Rp 0</span>
                                </div>
                            </div>

                            <!-- Bagian Pembayaran Utang / Bon -->
                            <div id="panelUtai" class="d-none">
                                @php($tipePelanggan = old('tipe_pelanggan', 'lama'))
                                <div class="mb-3">
                                    <label class="form-label fw-semibold d-block">Data Pelanggan</label>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input tipe-pelanggan"
                                               type="radio"
                                               name="tipe_pelanggan"
                                               id="tipeLama"
                                               value="lama"
                                               {{ $tipePelanggan === 'lama' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="tipeLama">Pelanggan Terdaftar</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input tipe-pelanggan"
                                               type="radio"
                                               name="tipe_pelanggan"
                                               id="tipeBaru"
                                               value="baru"
                                               {{ $tipePelanggan === 'baru' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="tipeBaru">Pelanggan Baru</label>
                                    </div>
                                </div>

                                <div id="boxPelangganLama" class="mb-3">
                                    <label for="id_pelanggan" class="form-label fw-semibold">
                                        Pilih Pelanggan <span class="text-danger">*</span>
                                    </label>
                                    <select name="id_pelanggan" id="id_pelanggan" class="form-select">
                                        <option value="">-- Pilih Pelanggan --</option>
                                        @foreach ($pelangganList as $pelanggan)
                                            <option value="{{ $pelanggan->id_pelanggan }}"
                                                {{ (string) old('id_pelanggan') === (string) $pelanggan->id_pelanggan ? 'selected' : '' }}>
                                                {{ $pelanggan->nama_pelanggan }}
                                                @if ($pelanggan->nomor_telepon)
                                                    ({{ $pelanggan->nomor_telepon }})
                                                @endif
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div id="boxPelangganBaru" class="d-none border rounded-3 p-3 bg-light mb-3">
                                    <div class="mb-2">
                                        <label for="nama_pelanggan_baru" class="form-label fw-semibold small mb-1">
                                            Nama Pelanggan Baru <span class="text-danger">*</span>
                                        </label>
                                        <input type="text"
                                               name="nama_pelanggan_baru"
                                               id="nama_pelanggan_baru"
                                               class="form-control form-control-sm"
                                               value="{{ old('nama_pelanggan_baru') }}"
                                               placeholder="Contoh: Bu Siti">
                                    </div>
                                    <div class="mb-2">
                                        <label for="nomor_telepon_baru" class="form-label fw-semibold small mb-1">
                                            Nomor Telepon / HP
                                        </label>
                                        <input type="text"
                                               name="nomor_telepon_baru"
                                               id="nomor_telepon_baru"
                                               class="form-control form-control-sm"
                                               value="{{ old('nomor_telepon_baru') }}"
                                               placeholder="Opsional">
                                    </div>
                                    <div>
                                        <label for="alamat_baru" class="form-label fw-semibold small mb-1">
                                            Alamat
                                        </label>
                                        <textarea name="alamat_baru"
                                                  id="alamat_baru"
                                                  rows="2"
                                                  class="form-control form-control-sm"
                                                  placeholder="Opsional">{{ old('alamat_baru') }}</textarea>
                                    </div>
                                </div>

                                <div class="alert alert-info py-2 small mb-3">
                                    <i class="bi bi-info-circle me-1"></i>
                                    Transaksi utang akan tercatat dengan status <strong>Belum Lunas</strong>.
                                </div>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-success fw-semibold py-2">
                                    <i class="bi bi-check2-circle me-1"></i>Simpan Transaksi
                                </button>
                                <a href="{{ route('transaksi.index') }}" class="btn btn-outline-secondary btn-sm">
                                    Lihat Riwayat Transaksi
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    @endif
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const keranjangBody = document.getElementById('keranjangBody');
    const btnTambahBaris = document.getElementById('btnTambahBaris');
    const teksTotalBayar = document.getElementById('teksTotalBayar');
    const metodeSelect = document.getElementById('metode_pembayaran');
    const panelTunai = document.getElementById('panelTunai');
    const panelUtang = document.getElementById('panelUtai');
    const inputUangDibayar = document.getElementById('uang_dibayar');
    const teksKembalian = document.getElementById('teksKembalian');
    const boxPelangganLama = document.getElementById('boxPelangganLama');
    const boxPelangganBaru = document.getElementById('boxPelangganBaru');

    if (!keranjangBody) return;

    let nomorBaris = keranjangBody.querySelectorAll('.baris-item').length;

    function formatRupiah(angka) {
        const nilai = Number.isFinite(angka) ? angka : 0;
        return 'Rp ' + Math.round(nilai).toLocaleString('id-ID');
    }

    function hitungUlangSemua() {
        let total = 0;

        keranjangBody.querySelectorAll('.baris-item').forEach(function (baris) {
            const selectProduk = baris.querySelector('.pilih-produk');
            const inputJumlah = baris.querySelector('.input-jumlah');
            const teksHarga = baris.querySelector('.teks-harga-satuan');
            const teksSubtotal = baris.querySelector('.teks-subtotal');
            const infoStok = baris.querySelector('.info-stok');

            const opsi = selectProduk.options[selectProduk.selectedIndex];
            const harga = parseFloat(opsi ? opsi.getAttribute('data-harga') : 0) || 0;
            const stok = parseInt(opsi ? opsi.getAttribute('data-stok') : 0, 10) || 0;
            const satuan = opsi ? (opsi.getAttribute('data-satuan') || '') : '';
            const jumlah = Math.max(0, parseInt(inputJumlah.value, 10) || 0);

            if (opsi && opsi.value !== '') {
                inputJumlah.setAttribute('max', stok > 0 ? stok : 1);
                if (jumlah > stok) {
                    infoStok.className = 'text-danger fw-semibold info-stok d-block mt-1';
                    infoStok.textContent = 'Melebihi stok tersedia (' + stok + ' ' + satuan + ')';
                } else {
                    infoStok.className = 'text-muted info-stok d-block mt-1';
                    infoStok.textContent = 'Stok tersedia: ' + stok + ' ' + satuan;
                }
            } else {
                infoStok.textContent = '';
            }

            const subtotal = harga * jumlah;
            total += subtotal;

            teksHarga.textContent = formatRupiah(harga);
            teksSubtotal.textContent = formatRupiah(subtotal);
        });

        teksTotalBayar.textContent = formatRupiah(total);

        const uangBayar = parseFloat(inputUangDibayar ? inputUangDibayar.value : 0) || 0;
        const selisih = uangBayar - total;
        if (teksKembalian) {
            teksKembalian.textContent = formatRupiah(selisih > 0 ? selisih : 0);
            teksKembalian.className = selisih < 0 && uangBayar > 0
                ? 'fs-5 fw-bold text-danger'
                : 'fs-5 fw-bold text-primary';
        }
    }

    function sinkronkanMetodePembayaran() {
        if (!metodeSelect) return;

        if (metodeSelect.value === 'Utang') {
            panelTunai.classList.add('d-none');
            panelUtang.classList.remove('d-none');
        } else {
            panelTunai.classList.remove('d-none');
            panelUtang.classList.add('d-none');
        }
        sinkronkanTipePelanggan();
        hitungUlangSemua();
    }

    function sinkronkanTipePelanggan() {
        const radioBaru = document.getElementById('tipeBaru');
        if (!boxPelangganLama || !boxPelangganBaru || !radioBaru) return;

        if (radioBaru.checked) {
            boxPelangganLama.classList.add('d-none');
            boxPelangganBaru.classList.remove('d-none');
        } else {
            boxPelangganLama.classList.remove('d-none');
            boxPelangganBaru.classList.add('d-none');
        }
    }

    function tambahBarisBaru() {
        const barisPertama = keranjangBody.querySelector('.baris-item');
        if (!barisPertama) return;

        const klon = barisPertama.cloneNode(true);
        const idx = nomorBaris++;

        const selectProduk = klon.querySelector('.pilih-produk');
        const inputJumlah = klon.querySelector('.input-jumlah');
        const infoStok = klon.querySelector('.info-stok');

        selectProduk.name = 'items[' + idx + '][id_produk]';
        selectProduk.value = '';
        selectProduk.classList.remove('is-invalid');

        inputJumlah.name = 'items[' + idx + '][jumlah]';
        inputJumlah.value = 1;
        inputJumlah.removeAttribute('max');
        inputJumlah.classList.remove('is-invalid');

        if (infoStok) infoStok.textContent = '';

        keranjangBody.appendChild(klon);
        hitungUlangSemua();
    }

    btnTambahBaris.addEventListener('click', tambahBarisBaru);

    keranjangBody.addEventListener('change', function (e) {
        if (e.target.classList.contains('pilih-produk') || e.target.classList.contains('input-jumlah')) {
            hitungUlangSemua();
        }
    });

    keranjangBody.addEventListener('input', function (e) {
        if (e.target.classList.contains('input-jumlah')) {
            hitungUlangSemua();
        }
    });

    keranjangBody.addEventListener('click', function (e) {
        const tombolHapus = e.target.closest('.btn-hapus-baris');
        if (!tombolHapus) return;

        const semuaBaris = keranjangBody.querySelectorAll('.baris-item');
        if (semuaBaris.length <= 1) {
            alert('Minimal harus ada 1 baris item pada keranjang transaksi.');
            return;
        }

        tombolHapus.closest('.baris-item').remove();
        hitungUlangSemua();
    });

    if (metodeSelect) {
        metodeSelect.addEventListener('change', sinkronkanMetodePembayaran);
    }
    if (inputUangDibayar) {
        inputUangDibayar.addEventListener('input', hitungUlangSemua);
    }
    document.querySelectorAll('.tipe-pelanggan').forEach(function (radio) {
        radio.addEventListener('change', sinkronkanTipePelanggan);
    });

    sinkronkanMetodePembayaran();
});
</script>
@endpush