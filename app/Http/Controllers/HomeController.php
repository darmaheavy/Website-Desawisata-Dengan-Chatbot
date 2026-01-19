<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Data dummy berita untuk halaman beranda
        $berita = [
            [
                'id' => 1,
                'judul' => 'Gotong Royong Membersihkan Pantai Cemagi',
                'gambar' => asset('images/berita1.jpg'),
            ],
            [
                'id' => 2,
                'judul' => 'Rapat Koordinasi Pembangunan Desa Tahun 2025',
                'gambar' => asset('images/berita2.jpg'),
            ],
        ];

        return view('home', compact('berita'));
    }
}
