@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="mb-3">{{ $berita->judul }}</h2>

    @if($berita->gambar)
        <img src="{{ asset('images/' . $berita->gambar) }}" class="img-fluid mb-4" alt="{{ $berita->judul }}">
    @else
        <img src="{{ asset('images/default.jpg') }}" class="img-fluid mb-4" alt="Default Image">
    @endif

    <p>{{ $berita->isi }}</p>

    <a href="{{ url('/') }}" class="btn btn-secondary mt-3">Kembali ke Beranda</a>
</div>
@endsection
