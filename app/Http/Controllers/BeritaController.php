<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Berita;
use App\Models\Kategori;

class BeritaController extends Controller
{
    public function index()
    {
        $beritas = Berita::with('kategori')->latest()->paginate(10);
        return view('berita.index', compact('beritas'));
    }

    public function all()
    {
        $beritas = Berita::with('kategori')->latest()->paginate(15);
        return view('berita.all', compact('beritas'));
    }

    public function show($id)
    {
        $berita = Berita::with('kategori')->findOrFail($id);
        return view('berita.show', compact('berita'));
    }
}