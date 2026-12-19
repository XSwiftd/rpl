<?php

namespace App\Http\Controllers;

use App\Models\DetailTransaksi;
use App\Models\MutasiStok;
use App\Models\Pelanggan;
use App\Models\Produk;
use App\Models\Transaksi;
use App\Models\Utang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TransaksiController extends Controller
{
    /**
     * Menampilkan daftar riwayat transaksi milik toko yang sedang login.
     */
    public function index(Request $request)
    {
        $idToko = Auth::user()->id_toko;
        $search = $request->input('search');
        $paymentMethod = $request->input('payment_method');
        $date = $request->input('date');

        $baseQuery = Transaksi::with(['pelanggan', 'utang'])
            ->withCount('detailTransaksi')
            ->milikToko($idToko)
            ->when($search, function ($query, $search) {
                $query->where(function ($subQuery) use ($search) {
                    $identitas = ltrim((string) $search, '#');
                    $subQuery->where('id_transaksi', 'like', "%{$identitas}%")
                        ->orWhereHas('pelanggan', function ($pelangganQuery) use ($search) {
                            $pelangganQuery->where('nama_pelanggan', 'like', "%{$search}%");
                        });
                });
            })
            ->when($paymentMethod, function ($query, $paymentMethod) {
                $query->where('metode_pembayaran', $paymentMethod);
            })
            ->when($date, function ($query, $date) {
                $query->whereDate('tanggal_transaksi', $date);
            });

        $totalTransactions = (clone $baseQuery)->count();
        $totalRevenue = (float) (clone $baseQuery)->sum('total_bayar');
        $totalDebtRevenue = (float) (clone $baseQuery)
            ->where('metode_pembayaran', 'Utang')
            ->sum('total_bayar');

        $transaksiList = $baseQuery
            ->orderByDesc('tanggal_transaksi')
            ->orderByDesc('id_transaksi')
            ->paginate(10)
            ->withQueryString();

        return view('transaksi.index', compact(
            'transaksiList',
            'search',
            'paymentMethod',
            'date',
            'totalTransactions',
            'totalRevenue',
            'totalDebtRevenue'
        ));
    }

    /**
     * Menampilkan halaman kasir / form pembuatan transaksi baru.
     */
    public function create()
    {
        $idToko = Auth::user()->id_toko;

        // Hanya tampilkan produk milik toko aktif yang stoknya masih tersedia (> 0)
        $produkList = Produk::milikToko($idToko)
            ->where('stok_saat_ini', '>', 0)
            ->orderBy('nama_produk', 'asc')
            ->get();

        $pelangganList = Pelanggan::milikToko($idToko)
            ->orderBy('nama_pelanggan', 'asc')
            ->get();

        return view('transaksi.create', compact('produkList', 'pelangganList'));
    }

    /**
     * Menyimpan transaksi penjualan (Tunai atau Utang) dalam satu database transaction.
     */
    public function store(Request $request)
    {
        $idToko = Auth::user()->id_toko;

        $validated = $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*.id_produk' => ['required', 'integer'],
            'items.*.jumlah' => ['required', 'integer', 'min:1'],
            'metode_pembayaran' => ['required', 'in:Tunai,Utang'],
            'uang_dibayar' => ['nullable', 'numeric', 'min:0'],
            'tipe_pelanggan' => ['nullable', 'in:lama,baru'],
            'id_pelanggan' => ['nullable', 'integer'],
            'nama_pelanggan_baru' => ['nullable', 'string', 'max:100'],
            'nomor_telepon_baru' => ['nullable', 'string', 'max:20'],
            'alamat_baru' => ['nullable', 'string'],
        ], [
            'items.required' => 'Keranjang transaksi tidak boleh kosong.',
            'items.min' => 'Minimal pilih 1 produk untuk ditransaksikan.',
            'items.*.id_produk.required' => 'Setiap baris keranjang wajib memilih produk.',
            'items.*.jumlah.required' => 'Jumlah barang wajib diisi.',
            'items.*.jumlah.min' => 'Jumlah barang minimal 1.',
            'metode_pembayaran.required' => 'Metode pembayaran wajib dipilih.',
            'metode_pembayaran.in' => 'Metode pembayaran harus Tunai atau Utang.',
        ]);

        // Gabungkan jumlah jika produk yang sama dipilih di lebih dari satu baris keranjang
        $itemTergabung = [];
        foreach ($validated['items'] as $row) {
            $idProduk = (int) $row['id_produk'];
            $jumlah = (int) $row['jumlah'];

            if (! isset($itemTergabung[$idProduk])) {
                $itemTergabung[$idProduk] = 0;
            }
            $itemTergabung[$idProduk] += $jumlah;
        }

        // Validasi khusus metode pembayaran Utang sebelum masuk transaksi database
        $metode = $validated['metode_pembayaran'];
        $tipePelanggan = $validated['tipe_pelanggan'] ?? 'lama';

        if ($metode === 'Utang') {
            if ($tipePelanggan === 'lama' && empty($validated['id_pelanggan'])) {
                return back()
                    ->withInput()
                    ->withErrors(['id_pelanggan' => 'Silakan pilih pelanggan terdaftar untuk transaksi utang.']);
            }

            if ($tipePelanggan === 'baru' && trim((string) ($validated['nama_pelanggan_baru'] ?? '')) === '') {
                return back()
                    ->withInput()
                    ->withErrors(['nama_pelanggan_baru' => 'Nama pelanggan baru wajib diisi untuk transaksi utang.']);
            }
        }

        try {
            $transaksiBaru = DB::transaction(function () use ($idToko, $validated, $itemTergabung, $metode, $tipePelanggan) {
                $daftarIdProduk = array_keys($itemTergabung);

                // Kunci baris produk (lockForUpdate) agar stok tidak bentrok saat transaksi bersamaan
                $produkMap = Produk::milikToko($idToko)
                    ->whereIn('id_produk', $daftarIdProduk)
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id_produk');

                // Pastikan semua produk valid dan milik toko aktif
                if ($produkMap->count() !== count($daftarIdProduk)) {
                    throw ValidationException::withMessages([
                        'items' => 'Terdapat produk yang tidak valid atau bukan milik toko Anda.',
                    ]);
                }

                $totalBayar = 0;
                $rincianSiapSimpan = [];

                // Hitung ulang subtotal & total di server berdasarkan harga asli database
                foreach ($itemTergabung as $idProduk => $jumlahBeli) {
                    $produk = $produkMap->get($idProduk);

                    if ($produk->stok_saat_ini < $jumlahBeli) {
                        throw ValidationException::withMessages([
                            'items' => "Stok produk \"{$produk->nama_produk}\" tidak mencukupi (tersedia: {$produk->stok_saat_ini} {$produk->satuan}, diminta: {$jumlahBeli} {$produk->satuan}).",
                        ]);
                    }

                    $hargaBeli = (float) $produk->harga_beli;
                    $hargaJual = (float) $produk->harga_jual;
                    $subtotal = $hargaJual * $jumlahBeli;
                    $totalBayar += $subtotal;

                    $rincianSiapSimpan[] = [
                        'produk' => $produk,
                        'jumlah' => $jumlahBeli,
                        'harga_beli_saat_ini' => $hargaBeli,
                        'harga_jual_saat_ini' => $hargaJual,
                        'subtotal' => $subtotal,
                    ];
                }

                $idPelanggan = null;
                $uangDibayar = null;
                $kembalian = null;

                if ($metode === 'Tunai') {
                    $uangDibayar = (float) ($validated['uang_dibayar'] ?? 0);

                    if ($uangDibayar < $totalBayar) {
                        throw ValidationException::withMessages([
                            'uang_dibayar' => 'Nominal uang yang dibayarkan kurang dari total pembayaran (Rp ' . number_format($totalBayar, 0, ',', '.') . ').',
                        ]);
                    }

                    $kembalian = $uangDibayar - $totalBayar;
                } else {
                    // Metode pembayaran Utang: tentukan atau buat data pelanggan
                    if ($tipePelanggan === 'baru') {
                        $pelanggan = Pelanggan::create([
                            'id_toko' => $idToko,
                            'nama_pelanggan' => trim($validated['nama_pelanggan_baru']),
                            'nomor_telepon' => $validated['nomor_telepon_baru'] ?? null,
                            'alamat' => $validated['alamat_baru'] ?? null,
                        ]);
                        $idPelanggan = $pelanggan->id_pelanggan;
                    } else {
                        $pelanggan = Pelanggan::milikToko($idToko)
                            ->where('id_pelanggan', $validated['id_pelanggan'])
                            ->first();

                        if (! $pelanggan) {
                            throw ValidationException::withMessages([
                                'id_pelanggan' => 'Pelanggan tidak ditemukan atau bukan milik toko Anda.',
                            ]);
                        }

                        $idPelanggan = $pelanggan->id_pelanggan;
                    }
                }

                // 1. Simpan header transaksi
                $transaksi = Transaksi::create([
                    'id_toko' => $idToko,
                    'id_pelanggan' => $idPelanggan,
                    'tanggal_transaksi' => now(),
                    'total_bayar' => $totalBayar,
                    'metode_pembayaran' => $metode,
                    'uang_dibayar' => $uangDibayar,
                    'kembalian' => $kembalian,
                ]);

                // 2. Simpan detail transaksi, kurangi stok produk, dan catat mutasi stok Keluar
                foreach ($rincianSiapSimpan as $item) {
                    /** @var \App\Models\Produk $produk */
                    $produk = $item['produk'];

                    DetailTransaksi::create([
                        'id_transaksi' => $transaksi->id_transaksi,
                        'id_produk' => $produk->id_produk,
                        'jumlah' => $item['jumlah'],
                        'harga_beli_saat_ini' => $item['harga_beli_saat_ini'],
                        'harga_jual_saat_ini' => $item['harga_jual_saat_ini'],
                        'subtotal' => $item['subtotal'],
                    ]);

                    $produk->decrement('stok_saat_ini', $item['jumlah']);

                    MutasiStok::create([
                        'id_produk' => $produk->id_produk,
                        'tanggal_mutasi' => now(),
                        'jenis_mutasi' => 'Keluar',
                        'jumlah_perubahan' => $item['jumlah'],
                        'keterangan' => 'Penjualan Transaksi #' . $transaksi->id_transaksi,
                    ]);
                }

                // 3. Jika pembayaran Utang, buat catatan pada tabel utang
                if ($metode === 'Utang') {
                    Utang::create([
                        'id_transaksi' => $transaksi->id_transaksi,
                        'id_pelanggan' => $idPelanggan,
                        'jumlah_utang' => $totalBayar,
                        'status_utang' => 'Belum Lunas',
                    ]);
                }

                return $transaksi;
            });

            return redirect()
                ->route('transaksi.show', $transaksiBaru->id_transaksi)
                ->with('success', 'Transaksi #' . $transaksiBaru->id_transaksi . ' berhasil disimpan.');
        } catch (ValidationException $e) {
            return back()
                ->withInput()
                ->withErrors($e->errors());
        } catch (\Throwable $e) {
            return back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat menyimpan transaksi. Seluruh perubahan telah dibatalkan.');
        }
    }

    /**
     * Menampilkan ringkasan & detail satu transaksi milik toko aktif.
     */
    public function show($transaksi)
    {
        $idToko = Auth::user()->id_toko;

        $transaksi = Transaksi::with(['pelanggan', 'utang', 'detailTransaksi.produk'])
            ->milikToko($idToko)
            ->findOrFail($transaksi);

        return view('transaksi.show', compact('transaksi'));
    }
}