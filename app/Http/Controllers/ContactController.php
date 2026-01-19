<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        return view('contact');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'subject' => 'required',
            'message' => 'required',
        ]);

        // Simpan atau proses data sesuai kebutuhan
        // Misalnya simpan ke database atau kirim email

        return redirect()->back()->with('success', 'Pesan Anda berhasil dikirim.');
    }
}
?>