<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\MutasiStok;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ProdukController extends Controller
{
    private function idTokoAktif(): int
    {
        return (int) Auth::user()->id_toko;
    }

    private function pastikanMilikToko(Produk $produk, int $idToko): void
    {
        if ((int) $produk->id_toko !== $idToko) {
            abort(403, 'Anda tidak memiliki akses ke produk milik toko lain.');
        }
    }

    public function index(Request $request)
    {
        $idToko = $this->idTokoAktif();
        $search = trim((string) $request->input('search', $request->input('cari', '')));
        $categoryId = $request->input('category_id');

        $produkList = Produk::milikToko($idToko)
            ->with('kategori')
            ->when($search !== '', function ($query) use ($search) {
                $query->where('nama_produk', 'like', '%' . $search . '%');
            })
            ->when($categoryId, function ($query, $categoryId) {
                $query->where('id_kategori', $categoryId);
            })
            ->orderBy('nama_produk')
            ->paginate(10)
            ->withQueryString();

        $categories = Kategori::milikToko($idToko)
            ->orderBy('nama_kategori')
            ->get();

        return view('produk.index', compact('produkList', 'categories', 'search', 'categoryId'));
    }

    public function create()
    {
        $idToko = $this->idTokoAktif();
        $kategoriList = Kategori::milikToko($idToko)
            ->orderBy('nama_kategori')
            ->get();

        if ($kategoriList->isEmpty()) {
            return redirect()->route('kategori.create')
                ->with('warning', 'Tambahkan minimal satu kategori terlebih dahulu sebelum menambahkan produk.');
        }

        return view('produk.create', compact('kategoriList'));
    }

    public function store(Request $request)
    {
        $idToko = $this->idTokoAktif();

        $validated = $request->validate([
            'id_kategori' => [
                'required',
                'integer',
                Rule::exists('kategori', 'id_kategori')->where(function ($query) use ($idToko) {
                    $query->where('id_toko', $idToko);
                }),
            ],
            'nama_produk' => ['required', 'string', 'max:150'],
            'harga_beli' => ['required', 'numeric', 'min:0', 'max:9999999999999'],
            'harga_jual' => ['required', 'numeric', 'min:0', 'max:9999999999999'],
            'stok_saat_ini' => ['required', 'integer', 'min:0'],
            'stok_minimum' => ['required', 'integer', 'min:0'],
            'satuan' => ['required', 'string', 'max:30'],
            'lead_time' => ['required', 'integer', 'min:1'],
        ], [
            'id_kategori.required' => 'Kategori produk wajib dipilih.',
            'id_kategori.exists' => 'Kategori tidak valid atau bukan milik toko Anda.',
            'nama_produk.required' => 'Nama produk wajib diisi.',
            'harga_beli.required' => 'Harga beli wajib diisi.',
            'harga_beli.min' => 'Harga beli tidak boleh kurang dari 0.',
            'harga_jual.required' => 'Harga jual wajib diisi.',
            'harga_jual.min' => 'Harga jual tidak boleh kurang dari 0.',
            'stok_saat_ini.required' => 'Stok saat ini wajib diisi.',
            'stok_saat_ini.min' => 'Stok saat ini tidak boleh negatif.',
            'stok_minimum.required' => 'Stok minimum wajib diisi.',
            'stok_minimum.min' => 'Stok minimum tidak boleh negatif.',
            'satuan.required' => 'Satuan produk wajib diisi.',
            'lead_time.required' => 'Lead time wajib diisi.',
            'lead_time.min' => 'Lead time minimal 1 hari.',
        ]);

        DB::transaction(function () use ($validated, $idToko) {
            $produk = Produk::create([
                'id_toko' => $idToko,
                'id_kategori' => (int) $validated['id_kategori'],
                'nama_produk' => trim($validated['nama_produk']),
                'harga_beli' => $validated['harga_beli'],
                'harga_jual' => $validated['harga_jual'],
                'stok_saat_ini' => (int) $validated['stok_saat_ini'],
                'stok_minimum' => (int) $validated['stok_minimum'],
                'satuan' => trim($validated['satuan']),
                'lead_time' => (int) $validated['lead_time'],
            ]);

            // Jika produk dibuat langsung dengan stok awal > 0, catat mutasi stok awal
            if ($produk->stok_saat_ini > 0) {
                MutasiStok::create([
                    'id_produk' => $produk->id_produk,
                    'tanggal_mutasi' => now(),
                    'jenis_mutasi' => 'Masuk',
                    'jumlah_perubahan' => $produk->stok_saat_ini,
                    'keterangan' => 'Stok awal saat pembuatan produk',
                ]);
            }
        });

        return redirect()->route('produk.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    public function show(Produk $produk)
    {
        $idToko = $this->idTokoAktif();
        $this->pastikanMilikToko($produk, $idToko);

        $produk->load([
            'kategori',
            'mutasiStok' => fn ($q) => $q->orderByDesc('tanggal_mutasi'),
        ]);

        return view('produk.show', compact('produk'));
    }

    public function edit(Produk $produk)
    {
        $idToko = $this->idTokoAktif();
        $this->pastikanMilikToko($produk, $idToko);

        $kategoriList = Kategori::milikToko($idToko)
            ->orderBy('nama_kategori')
            ->get();

        return view('produk.edit', compact('produk', 'kategoriList'));
    }

    public function update(Request $request, Produk $produk)
    {
        $idToko = $this->idTokoAktif();
        $this->pastikanMilikToko($produk, $idToko);

        $validated = $request->validate([
            'id_kategori' => [
                'required',
                'integer',
                Rule::exists('kategori', 'id_kategori')->where(function ($query) use ($idToko) {
                    $query->where('id_toko', $idToko);
                }),
            ],
            'nama_produk' => ['required', 'string', 'max:150'],
            'harga_beli' => ['required', 'numeric', 'min:0', 'max:9999999999999'],
            'harga_jual' => ['required', 'numeric', 'min:0', 'max:9999999999999'],
            'stok_saat_ini' => ['required', 'integer', 'min:0'],
            'stok_minimum' => ['required', 'integer', 'min:0'],
            'satuan' => ['required', 'string', 'max:30'],
            'lead_time' => ['required', 'integer', 'min:1'],
        ], [
            'id_kategori.required' => 'Kategori produk wajib dipilih.',
            'id_kategori.exists' => 'Kategori tidak valid atau bukan milik toko Anda.',
            'nama_produk.required' => 'Nama produk wajib diisi.',
            'harga_beli.required' => 'Harga beli wajib diisi.',
            'harga_beli.min' => 'Harga beli tidak boleh kurang dari 0.',
            'harga_jual.required' => 'Harga jual wajib diisi.',
            'harga_jual.min' => 'Harga jual tidak boleh kurang dari 0.',
            'stok_saat_ini.required' => 'Stok saat ini wajib diisi.',
            'stok_saat_ini.min' => 'Stok saat ini tidak boleh negatif.',
            'stok_minimum.required' => 'Stok minimum wajib diisi.',
            'stok_minimum.min' => 'Stok minimum tidak boleh negatif.',
            'satuan.required' => 'Satuan produk wajib diisi.',
            'lead_time.required' => 'Lead time wajib diisi.',
            'lead_time.min' => 'Lead time minimal 1 hari.',
        ]);

        $stokLama = (int) $produk->stok_saat_ini;
        $stokBaru = (int) $validated['stok_saat_ini'];

        DB::transaction(function () use ($produk, $validated, $stokLama, $stokBaru) {
            $produk->update([
                'id_kategori' => (int) $validated['id_kategori'],
                'nama_produk' => trim($validated['nama_produk']),
                'harga_beli' => $validated['harga_beli'],
                'harga_jual' => $validated['harga_jual'],
                'stok_saat_ini' => $stokBaru,
                'stok_minimum' => (int) $validated['stok_minimum'],
                'satuan' => trim($validated['satuan']),
                'lead_time' => (int) $validated['lead_time'],
            ]);

            // Jika stok diubah langsung melalui form edit produk, catat sebagai Penyesuaian
            if ($stokBaru !== $stokLama) {
                $selisih = $stokBaru - $stokLama;
                MutasiStok::create([
                    'id_produk' => $produk->id_produk,
                    'tanggal_mutasi' => now(),
                    'jenis_mutasi' => 'Penyesuaian',
                    'jumlah_perubahan' => abs($selisih),
                    'keterangan' => $selisih > 0
                        ? "Penyesuaian stok tambah (+{$selisih}) dari form edit produk"
                        : "Penyesuaian stok kurang ({$selisih}) dari form edit produk",
                ]);
            }
        });

        return redirect()->route('produk.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Produk $produk)
    {
        $idToko = $this->idTokoAktif();
        $this->pastikanMilikToko($produk, $idToko);

        // Ketentuan STR-002: Produk yang masih memiliki riwayat transaksi atau mutasi stok tidak boleh dihapus
        $jumlahTransaksi = $produk->detailTransaksi()->count();
        $jumlahMutasi = $produk->mutasiStok()->count();

        if ($jumlahTransaksi > 0 || $jumlahMutasi > 0) {
            return redirect()->route('produk.index')
                ->with('error', "Produk \"{$produk->nama_produk}\" tidak dapat dihapus karena sudah memiliki riwayat transaksi ({$jumlahTransaksi}) atau mutasi stok ({$jumlahMutasi}).");
        }

        $produk->delete();

        return redirect()->route('produk.index')
            ->with('success', 'Produk berhasil dihapus.');
    }
}