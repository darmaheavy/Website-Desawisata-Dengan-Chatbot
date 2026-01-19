<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ProfilDesa;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class ProfilDesaController extends Controller
{
    public function index()
    {
        $data = ProfilDesa::latest()->get();
        return view('admin.profil_desa.index', compact('data'));
    }

    public function create()
    {
        return view('admin.profil_desa.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string',
            'isi' => 'required|string',
            'foto' => 'nullable|image|max:2048',
        ]);

        $foto = null;
        if ($request->hasFile('foto')) {
            $foto = $request->file('foto')->store('profil-desa', 'public');
        }

        ProfilDesa::create([
            'judul' => $request->judul,
            'isi' => $request->isi,
            'foto' => $foto,
            'admin_id' => Auth::guard('admin')->id(), // jika pakai guard admin
        ]);

        return redirect()->route('admin.profil-desa.index')->with('success', 'Profil desa berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $profil = ProfilDesa::findOrFail($id);
        return view('admin.profil_desa.edit', compact('profil'));
    }

    public function update(Request $request, $id)
    {
        $profil = ProfilDesa::findOrFail($id);

        $request->validate([
            'judul' => 'required|string',
            'isi' => 'required|string',
            'foto' => 'nullable|image|max:2048',
        ]);

        $foto = $profil->foto;
        if ($request->hasFile('foto')) {
            if ($foto) Storage::disk('public')->delete($foto);
            $foto = $request->file('foto')->store('profil-desa', 'public');
        }

        $profil->update([
            'judul' => $request->judul,
            'isi' => $request->isi,
            'foto' => $foto,
        ]);

        return redirect()->route('admin.profil-desa.index')->with('success', 'Profil desa berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $profil = ProfilDesa::findOrFail($id);
        if ($profil->foto) Storage::disk('public')->delete($profil->foto);
        $profil->delete();

        return redirect()->route('admin.profil-desa.index')->with('success', 'Profil desa berhasil dihapus.');
    }
}
