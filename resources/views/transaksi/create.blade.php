@extends('layouts.app')

@section('title', 'Transaksi Baru')
@section('page-title', 'Kasir — Transaksi Penjualan Baru')

@section('content')
    <div class="mb-3">
        <a href="{{ route('transaksi.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Riwayat Transaksi
        </a>
    </div>

    @if ($produkList->isEmpty())
        <div class="alert alert-warning border-0 shadow-sm rounded-4 mb-4">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                <div>
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    <strong>Belum ada produk tersedia.</strong> Tambahkan produk dan isi stok terlebih dahulu sebelum melakukan transaksi kasir.
                </div>
                <a href="{{ route('produk.index') }}" class="btn btn-sm btn-warning fw-semibold">
                    <i class="bi bi-box-seam me-1"></i> Kelola Produk
                </a>
            </div>
        </div>
    @endif

    @php
        // Error untuk field yang sudah punya pesan langsung di bawah input tidak perlu diulang di ringkasan atas.
        $inlineErrorKeys = ['uang_dibayar', 'id_pelanggan', 'nama_pelanggan_baru'];
        $summaryErrors = collect($errors->getBag('default')->messages())
            ->except($inlineErrorKeys)
            ->flatten()
            ->all();
    @endphp

    @if (count($summaryErrors) > 0)
        <div class="alert alert-danger border-0 shadow-sm rounded-4 mb-4">
            <div class="fw-semibold mb-1"><i class="bi bi-exclamation-circle-fill me-1"></i> Periksa kembali input transaksi Anda:</div>
            <ul class="mb-0 small">
                @foreach ($summaryErrors as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @php
        $oldItems = old('items', [
            ['id_produk' => '', 'jumlah' => 1],
        ]);
        $initialMethod = old('metode_pembayaran', 'Tunai');
        $tipePelanggan = old('tipe_pelanggan', 'lama');
    @endphp

    <form method="POST" action="{{ route('transaksi.store') }}" id="posForm" novalidate>
        @csrf

        <div class="row g-4">
            {{-- Kolom Kiri: Keranjang Belanja Multi-Item --}}
            <div class="col-12 col-lg-8">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-header bg-white border-bottom py-3 px-4 d-flex justify-content-between align-items-center">
                        <div>
                            <h2 class="h6 fw-bold text-dark mb-0">Daftar Barang Dibeli</h2>
                            <small class="text-muted">Pilih produk dan jumlah pembelian; stok akan otomatis berkurang saat disimpan.</small>
                        </div>
                        <button type="button" class="btn btn-outline-primary btn-sm fw-semibold" id="addItemBtn" {{ $produkList->isEmpty() ? 'disabled' : '' }}>
                            <i class="bi bi-plus-lg me-1"></i> Tambah Barang
                        </button>
                    </div>

                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table align-middle mb-0" id="itemsTable">
                                <thead class="table-light">
                                    <tr>
                                        <th class="ps-4" style="width: 42%;">Produk</th>
                                        <th class="text-end" style="width: 18%;">Harga Jual</th>
                                        <th class="text-center" style="width: 17%;">Jumlah</th>
                                        <th class="text-end" style="width: 18%;">Subtotal</th>
                                        <th class="text-center pe-3" style="width: 5%;"></th>
                                    </tr>
                                </thead>
                                <tbody id="itemsBody">
                                    @foreach ($oldItems as $rowIndex => $oldItem)
                                        <tr class="item-row">
                                            <td class="ps-4">
                                                <select
                                                    class="form-select form-select-sm product-select @error("items.{$rowIndex}.id_produk") is-invalid @enderror"
                                                    name="items[{{ $rowIndex }}][id_produk]"
                                                    required
                                                >
                                                    <option value="">-- Pilih Produk --</option>
                                                    @foreach ($produkList as $produk)
                                                        <option
                                                            value="{{ $produk->id_produk }}"
                                                            data-price="{{ (float) $produk->harga_jual }}"
                                                            data-stock="{{ (int) $produk->stok_saat_ini }}"
                                                            data-unit="{{ $produk->satuan }}"
                                                            {{ (string) ($oldItem['id_produk'] ?? '') === (string) $produk->id_produk ? 'selected' : '' }}
                                                        >
                                                            {{ $produk->nama_produk }} (Stok: {{ $produk->stok_saat_ini }} {{ $produk->satuan }})
                                                        </option>
                                                    @endforeach
                                                </select>
                                                <small class="text-muted stock-hint d-block mt-1"></small>
                                            </td>
                                            <td class="text-end small text-muted unit-price-display">Rp 0</td>
                                            <td>
                                                <div class="input-group input-group-sm">
                                                    <input
                                                        type="number"
                                                        class="form-control text-center qty-input @error("items.{$rowIndex}.jumlah") is-invalid @enderror"
                                                        name="items[{{ $rowIndex }}][jumlah]"
                                                        value="{{ $oldItem['jumlah'] ?? 1 }}"
                                                        min="1"
                                                        step="1"
                                                        required
                                                    >
                                                    <span class="input-group-text unit-label">pcs</span>
                                                </div>
                                            </td>
                                            <td class="text-end fw-semibold text-dark subtotal-display">Rp 0</td>
                                            <td class="text-center pe-3">
                                                <button type="button" class="btn btn-outline-danger btn-sm remove-row-btn" title="Hapus Baris">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="card-footer bg-light border-top py-3 px-4 d-flex justify-content-between align-items-center">
                        <span class="text-muted small">Total Item: <strong id="totalItemsCount">0</strong> jenis</span>
                        <div class="text-end">
                            <small class="text-muted d-block">TOTAL BELANJA</small>
                            <span class="fs-4 fw-bold text-primary" id="grandTotalTop">Rp 0</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Kolom Kanan: Ringkasan Pembayaran & Identitas Pelanggan --}}
            <div class="col-12 col-lg-4">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-header bg-white border-bottom py-3 px-4">
                        <h2 class="h6 fw-bold text-dark mb-0">Pembayaran &amp; Pelanggan</h2>
                    </div>

                    <div class="card-body p-4">
                        <div class="bg-primary-subtle border border-primary-subtle rounded-4 p-3 text-center mb-4">
                            <small class="text-primary fw-semibold d-block">TOTAL TAGIHAN</small>
                            <div class="fs-2 fw-bold text-primary" id="grandTotalCard">Rp 0</div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold small d-block">Metode Pembayaran <span class="text-danger">*</span></label>
                            <div class="btn-group w-100" role="group">
                                <input
                                    type="radio"
                                    class="btn-check"
                                    name="metode_pembayaran"
                                    id="methodCash"
                                    value="Tunai"
                                    {{ $initialMethod === 'Tunai' ? 'checked' : '' }}
                                >
                                <label class="btn btn-outline-success fw-semibold" for="methodCash">
                                    <i class="bi bi-cash-coin me-1"></i> Tunai
                                </label>

                                <input
                                    type="radio"
                                    class="btn-check"
                                    name="metode_pembayaran"
                                    id="methodDebt"
                                    value="Utang"
                                    {{ $initialMethod === 'Utang' ? 'checked' : '' }}
                                >
                                <label class="btn btn-outline-warning text-dark fw-semibold" for="methodDebt">
                                    <i class="bi bi-journal-text me-1"></i> Utang / Kasbon
                                </label>
                            </div>
                        </div>

                        {{-- Bagian Pembayaran Tunai --}}
                        <div id="cashPaymentSection" class="{{ $initialMethod === 'Tunai' ? '' : 'd-none' }}">
                            <div class="mb-2">
                                <label for="uang_dibayar" class="form-label fw-semibold small">Uang Diterima (Tunai) <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input
                                        type="number"
                                        class="form-control fw-bold @error('uang_dibayar') is-invalid @enderror"
                                        id="uang_dibayar"
                                        name="uang_dibayar"
                                        value="{{ old('uang_dibayar', 0) }}"
                                        min="0"
                                        step="any"
                                        placeholder="0"
                                    >
                                    @error('uang_dibayar')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="d-flex flex-wrap gap-1 mb-3">
                                <button type="button" class="btn btn-outline-secondary btn-sm quick-cash-btn" data-mode="exact">Uang Pas</button>
                                <button type="button" class="btn btn-outline-secondary btn-sm quick-cash-btn" data-amount="10000">10rb</button>
                                <button type="button" class="btn btn-outline-secondary btn-sm quick-cash-btn" data-amount="20000">20rb</button>
                                <button type="button" class="btn btn-outline-secondary btn-sm quick-cash-btn" data-amount="50000">50rb</button>
                                <button type="button" class="btn btn-outline-secondary btn-sm quick-cash-btn" data-amount="100000">100rb</button>
                            </div>

                            <div class="bg-light border rounded-3 p-3 mb-3 d-flex justify-content-between align-items-center">
                                <span class="small fw-semibold text-muted">Kembalian</span>
                                <span class="fs-5 fw-bold text-success" id="changeDisplay">Rp 0</span>
                            </div>
                        </div>

                        {{-- Peringatan Otomatis Saat Kasbon Dipilih --}}
                        <div id="debtNoticeSection" class="alert alert-warning border-0 small rounded-3 mb-3 {{ $initialMethod === 'Utang' ? '' : 'd-none' }}">
                            <i class="bi bi-info-circle-fill me-1"></i>
                            Transaksi ini akan tercatat sebagai <strong>Utang / Kasbon</strong> dan otomatis masuk daftar utang pelanggan.
                        </div>

                        {{-- Data Pelanggan untuk Transaksi Utang --}}
                        <div id="pelangganSection" class="{{ $initialMethod === 'Utang' ? '' : 'd-none' }}">
                            <div class="mb-3">
                                <label class="form-label fw-semibold small d-block">Data Pelanggan <span class="text-danger">*</span></label>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input tipe-pelanggan"
                                           type="radio"
                                           name="tipe_pelanggan"
                                           id="tipeLama"
                                           value="lama"
                                           {{ $tipePelanggan === 'lama' ? 'checked' : '' }}>
                                    <label class="form-check-label small" for="tipeLama">Pelanggan Terdaftar</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input tipe-pelanggan"
                                           type="radio"
                                           name="tipe_pelanggan"
                                           id="tipeBaru"
                                           value="baru"
                                           {{ $tipePelanggan === 'baru' ? 'checked' : '' }}>
                                    <label class="form-check-label small" for="tipeBaru">Pelanggan Baru</label>
                                </div>
                            </div>

                            <div id="boxPelangganLama" class="mb-3 {{ $tipePelanggan === 'baru' ? 'd-none' : '' }}">
                                <label for="id_pelanggan" class="form-label fw-semibold small">Pilih Pelanggan</label>
                                <select name="id_pelanggan" id="id_pelanggan" class="form-select form-select-sm @error('id_pelanggan') is-invalid @enderror">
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
                                @error('id_pelanggan')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <div id="boxPelangganBaru" class="border rounded-3 p-3 bg-light mb-3 {{ $tipePelanggan === 'baru' ? '' : 'd-none' }}">
                                <div class="mb-2">
                                    <label for="nama_pelanggan_baru" class="form-label fw-semibold small mb-1">
                                        Nama Pelanggan Baru <span class="text-danger">*</span>
                                    </label>
                                    <input type="text"
                                           name="nama_pelanggan_baru"
                                           id="nama_pelanggan_baru"
                                           class="form-control form-control-sm @error('nama_pelanggan_baru') is-invalid @enderror"
                                           value="{{ old('nama_pelanggan_baru') }}"
                                           placeholder="Contoh: Bu Siti">
                                    @error('nama_pelanggan_baru')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="mb-2">
                                    <label for="nomor_telepon_baru" class="form-label fw-semibold small mb-1">Nomor Telepon / HP</label>
                                    <input type="text"
                                           name="nomor_telepon_baru"
                                           id="nomor_telepon_baru"
                                           class="form-control form-control-sm"
                                           value="{{ old('nomor_telepon_baru') }}"
                                           placeholder="Opsional">
                                </div>
                                <div>
                                    <label for="alamat_baru" class="form-label fw-semibold small mb-1">Alamat</label>
                                    <textarea name="alamat_baru"
                                              id="alamat_baru"
                                              rows="2"
                                              class="form-control form-control-sm"
                                              placeholder="Opsional">{{ old('alamat_baru') }}</textarea>
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 py-2 fw-bold" {{ $produkList->isEmpty() ? 'disabled' : '' }}>
                            <i class="bi bi-check2-circle me-1"></i> Proses &amp; Simpan Transaksi
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>

    {{-- Template Baris Item Baru untuk JavaScript --}}
    <template id="itemRowTemplate">
        <tr class="item-row">
            <td class="ps-4">
                <select class="form-select form-select-sm product-select" name="items[__INDEX__][id_produk]" required>
                    <option value="">-- Pilih Produk --</option>
                    @foreach ($produkList as $produk)
                        <option
                            value="{{ $produk->id_produk }}"
                            data-price="{{ (float) $produk->harga_jual }}"
                            data-stock="{{ (int) $produk->stok_saat_ini }}"
                            data-unit="{{ $produk->satuan }}"
                        >
                            {{ $produk->nama_produk }} (Stok: {{ $produk->stok_saat_ini }} {{ $produk->satuan }})
                        </option>
                    @endforeach
                </select>
                <small class="text-muted stock-hint d-block mt-1"></small>
            </td>
            <td class="text-end small text-muted unit-price-display">Rp 0</td>
            <td>
                <div class="input-group input-group-sm">
                    <input
                        type="number"
                        class="form-control text-center qty-input"
                        name="items[__INDEX__][jumlah]"
                        value="1"
                        min="1"
                        step="1"
                        required
                    >
                    <span class="input-group-text unit-label">pcs</span>
                </div>
            </td>
            <td class="text-end fw-semibold text-dark subtotal-display">Rp 0</td>
            <td class="text-center pe-3">
                <button type="button" class="btn btn-outline-danger btn-sm remove-row-btn" title="Hapus Baris">
                    <i class="bi bi-trash"></i>
                </button>
            </td>
        </tr>
    </template>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const itemsBody = document.getElementById('itemsBody');
        const addItemBtn = document.getElementById('addItemBtn');
        const rowTemplate = document.getElementById('itemRowTemplate').innerHTML;

        const grandTotalTop = document.getElementById('grandTotalTop');
        const grandTotalCard = document.getElementById('grandTotalCard');
        const totalItemsCount = document.getElementById('totalItemsCount');

        const methodCash = document.getElementById('methodCash');
        const methodDebt = document.getElementById('methodDebt');
        const cashPaymentSection = document.getElementById('cashPaymentSection');
        const debtNoticeSection = document.getElementById('debtNoticeSection');
        const pelangganSection = document.getElementById('pelangganSection');
        const uangDibayarInput = document.getElementById('uang_dibayar');
        const changeDisplay = document.getElementById('changeDisplay');
        const boxPelangganLama = document.getElementById('boxPelangganLama');
        const boxPelangganBaru = document.getElementById('boxPelangganBaru');

        let rowCounter = itemsBody.querySelectorAll('.item-row').length;
        let currentGrandTotal = 0;

        function formatRupiah(amount) {
            return 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.round(amount || 0));
        }

        function recalculateAll() {
            const rows = itemsBody.querySelectorAll('.item-row');
            let grandTotal = 0;
            let activeItemTypes = 0;

            rows.forEach(function (row) {
                const select = row.querySelector('.product-select');
                const qtyInput = row.querySelector('.qty-input');
                const unitPriceDisplay = row.querySelector('.unit-price-display');
                const subtotalDisplay = row.querySelector('.subtotal-display');
                const unitLabel = row.querySelector('.unit-label');
                const stockHint = row.querySelector('.stock-hint');

                const option = select.options[select.selectedIndex];
                if (!option || !option.value) {
                    unitPriceDisplay.textContent = 'Rp 0';
                    subtotalDisplay.textContent = 'Rp 0';
                    unitLabel.textContent = 'pcs';
                    stockHint.textContent = '';
                    return;
                }

                activeItemTypes++;
                const price = parseFloat(option.dataset.price) || 0;
                const stock = parseInt(option.dataset.stock, 10) || 0;
                const unit = option.dataset.unit || 'pcs';
                const qty = parseInt(qtyInput.value, 10) || 0;
                const subtotal = price * qty;

                unitLabel.textContent = unit;
                unitPriceDisplay.textContent = formatRupiah(price);
                subtotalDisplay.textContent = formatRupiah(subtotal);

                if (qty > stock) {
                    stockHint.className = 'text-danger fw-semibold stock-hint d-block mt-1';
                    stockHint.textContent = 'Melebihi stok tersedia (' + stock + ' ' + unit + ')!';
                } else {
                    stockHint.className = 'text-muted stock-hint d-block mt-1';
                    stockHint.textContent = 'Sisa stok: ' + stock + ' ' + unit;
                }

                grandTotal += subtotal;
            });

            currentGrandTotal = grandTotal;
            totalItemsCount.textContent = activeItemTypes;
            grandTotalTop.textContent = formatRupiah(grandTotal);
            grandTotalCard.textContent = formatRupiah(grandTotal);

            updateChange();
            updateRemoveButtons();
        }

        function updateChange() {
            const paid = parseFloat(uangDibayarInput.value) || 0;
            const diff = paid - currentGrandTotal;

            if (paid === 0 && currentGrandTotal === 0) {
                changeDisplay.textContent = 'Rp 0';
                changeDisplay.className = 'fs-5 fw-bold text-success';
                return;
            }

            if (diff < 0) {
                changeDisplay.textContent = 'Kurang ' + formatRupiah(Math.abs(diff));
                changeDisplay.className = 'fs-6 fw-bold text-danger';
            } else {
                changeDisplay.textContent = formatRupiah(diff);
                changeDisplay.className = 'fs-5 fw-bold text-success';
            }
        }

        function updateRemoveButtons() {
            const buttons = itemsBody.querySelectorAll('.remove-row-btn');
            buttons.forEach(function (btn) {
                btn.disabled = buttons.length <= 1;
            });
        }

        function togglePaymentMethod() {
            const debtSelected = methodDebt && methodDebt.checked;

            cashPaymentSection.classList.toggle('d-none', debtSelected);
            debtNoticeSection.classList.toggle('d-none', !debtSelected);
            if (pelangganSection) {
                pelangganSection.classList.toggle('d-none', !debtSelected);
            }

            updateChange();
        }

        function toggleTipePelanggan() {
            const radioBaru = document.getElementById('tipeBaru');
            if (!boxPelangganLama || !boxPelangganBaru || !radioBaru) return;

            boxPelangganLama.classList.toggle('d-none', radioBaru.checked);
            boxPelangganBaru.classList.toggle('d-none', !radioBaru.checked);
        }

        if (addItemBtn) {
            addItemBtn.addEventListener('click', function () {
                const html = rowTemplate.replace(/__INDEX__/g, rowCounter++);
                itemsBody.insertAdjacentHTML('beforeend', html);
                recalculateAll();
            });
        }

        itemsBody.addEventListener('change', function (e) {
            if (e.target.classList.contains('product-select')) {
                recalculateAll();
            }
        });

        itemsBody.addEventListener('input', function (e) {
            if (e.target.classList.contains('qty-input')) {
                recalculateAll();
            }
        });

        itemsBody.addEventListener('click', function (e) {
            const removeBtn = e.target.closest('.remove-row-btn');
            if (removeBtn && !removeBtn.disabled) {
                removeBtn.closest('.item-row').remove();
                recalculateAll();
            }
        });

        if (uangDibayarInput) {
            uangDibayarInput.addEventListener('input', updateChange);
        }

        document.querySelectorAll('.quick-cash-btn').forEach(function (btn) {
            btn.addEventListener('click', function () {
                if (btn.dataset.mode === 'exact') {
                    uangDibayarInput.value = Math.round(currentGrandTotal);
                } else {
                    uangDibayarInput.value = btn.dataset.amount;
                }
                updateChange();
            });
        });

        if (methodCash) methodCash.addEventListener('change', togglePaymentMethod);
        if (methodDebt) methodDebt.addEventListener('change', togglePaymentMethod);

        document.querySelectorAll('.tipe-pelanggan').forEach(function (radio) {
            radio.addEventListener('change', toggleTipePelanggan);
        });

        togglePaymentMethod();
        toggleTipePelanggan();
        recalculateAll();
    });
</script>
@endpush
