<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class KategoriController extends Controller
{
    /**
     * Menampilkan daftar kategori
     */
    public function index()
    {
        $kategori = Kategori::withCount('berita')->paginate(10);
        return view('admin.kategori.index', compact('kategori'));
    }

    /**
     * Menampilkan form untuk membuat kategori baru
     */
    public function create()
    {
        return view('admin.kategori.create');
    }

    /**
     * Menyimpan kategori baru ke database
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required|max:255|unique:kategoris,nama_kategori',
            'deskripsi' => 'nullable'
        ]);

        $data = $request->all();
        $data['slug'] = Str::slug($request->nama_kategori);

        Kategori::create($data);

        return redirect()->route('admin.kategori.index')
            ->with('success', 'Kategori berhasil ditambahkan!');
    }

    /**
     * Menampilkan detail kategori
     */
    public function show(Kategori $kategori)
    {
        $kategori->load('berita');
        return view('admin.kategori.show', compact('kategori'));
    }

    /**
     * Menampilkan form untuk mengedit kategori
     */
    public function edit(Kategori $kategori)
    {
        return view('admin.kategori.edit', compact('kategori'));
    }

    /**
     * Menyimpan update kategori ke database
     */
    public function update(Request $request, Kategori $kategori)
    {
        $request->validate([
            'nama_kategori' => 'required|max:255|unique:kategoris,nama_kategori,'.$kategori->id,
            'deskripsi' => 'nullable'
        ]);

        $data = $request->all();
        $data['slug'] = Str::slug($request->nama_kategori);

        $kategori->update($data);

        return redirect()->route('admin.kategori.index')
            ->with('success', 'Kategori berhasil diperbarui!');
    }

    /**
     * Menghapus kategori dari database
     */
    public function destroy(Kategori $kategori)
    {
        // Cek apakah kategori memiliki berita
        if ($kategori->berita()->count() > 0) {
            return redirect()->route('admin.kategori.index')
                ->with('error', 'Kategori tidak dapat dihapus karena masih memiliki berita!');
        }
        
        $kategori->delete();

        return redirect()->route('admin.kategori.index')
            ->with('success', 'Kategori berhasil dihapus!');
    }
}