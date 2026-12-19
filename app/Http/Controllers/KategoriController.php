<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class KategoriController extends Controller
{
    private function idTokoAktif(): int
    {
        return (int) Auth::user()->id_toko;
    }

    public function index(Request $request)
    {
        $idToko = $this->idTokoAktif();
        $search = $request->input('search');

        $kategoriList = Kategori::milikToko($idToko)
            ->withCount('produk')
            ->when($search, function ($query, $search) {
                $query->where('nama_kategori', 'like', "%{$search}%");
            })
            ->orderBy('nama_kategori')
            ->paginate(10)
            ->withQueryString();

        return view('kategori.index', compact('kategoriList', 'search'));
    }

    public function create()
    {
        return view('kategori.create');
    }

    public function store(Request $request)
    {
        $idToko = $this->idTokoAktif();

        $validated = $request->validate([
            'nama_kategori' => [
                'required',
                'string',
                'max:100',
                Rule::unique('kategori', 'nama_kategori')
                    ->where(fn ($query) => $query->where('id_toko', $idToko)),
            ],
        ], [
            'nama_kategori.required' => 'Nama kategori wajib diisi.',
            'nama_kategori.max' => 'Nama kategori maksimal 100 karakter.',
            'nama_kategori.unique' => 'Nama kategori sudah terdaftar di toko Anda.',
        ]);

        Kategori::create([
            'id_toko' => $idToko,
            'nama_kategori' => trim($validated['nama_kategori']),
        ]);

        return redirect()->route('kategori.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit(Kategori $kategori)
    {
        $idToko = $this->idTokoAktif();

        if ((int) $kategori->id_toko !== $idToko) {
            abort(403, 'Anda tidak memiliki akses ke kategori milik toko lain.');
        }

        return view('kategori.edit', compact('kategori'));
    }

    public function update(Request $request, Kategori $kategori)
    {
        $idToko = $this->idTokoAktif();

        if ((int) $kategori->id_toko !== $idToko) {
            abort(403, 'Anda tidak memiliki akses ke kategori milik toko lain.');
        }

        $validated = $request->validate([
            'nama_kategori' => [
                'required',
                'string',
                'max:100',
                Rule::unique('kategori', 'nama_kategori')
                    ->where(fn ($query) => $query->where('id_toko', $idToko))
                    ->ignore($kategori->id_kategori, 'id_kategori'),
            ],
        ], [
            'nama_kategori.required' => 'Nama kategori wajib diisi.',
            'nama_kategori.max' => 'Nama kategori maksimal 100 karakter.',
            'nama_kategori.unique' => 'Nama kategori sudah digunakan pada kategori lain di toko Anda.',
        ]);

        $kategori->update([
            'nama_kategori' => trim($validated['nama_kategori']),
        ]);

        return redirect()->route('kategori.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Kategori $kategori)
    {
        $idToko = $this->idTokoAktif();

        if ((int) $kategori->id_toko !== $idToko) {
            abort(403, 'Anda tidak memiliki akses ke kategori milik toko lain.');
        }

        // Ketentuan STR-002: Kategori yang masih digunakan oleh produk tidak boleh dihapus
        $jumlahProduk = $kategori->produk()->count();
        if ($jumlahProduk > 0) {
            return redirect()->route('kategori.index')
                ->with('error', "Kategori \"{$kategori->nama_kategori}\" tidak dapat dihapus karena masih digunakan oleh {$jumlahProduk} produk.");
        }

        $kategori->delete();

        return redirect()->route('kategori.index')
            ->with('success', 'Kategori berhasil dihapus.');
    }
}