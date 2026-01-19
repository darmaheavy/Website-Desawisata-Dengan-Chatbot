@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="row">
        <div class="col-md-8">
            <h4><strong>Selamat Datang di Website Resmi Desa Cemagi</strong></h4>
            <p>Desa Cemagi adalah salah satu desa yang terletak di Kecamatan Mengwi, Kabupaten Badung, Provinsi Bali. Desa ini memiliki keindahan alam yang memukau dengan pantai yang indah dan sawah yang hijau membentang...</p>
            <h5 class="mt-4">Berita Terbaru</h5>
            <div class="row">
                @foreach($berita as $b)
                <div class="col-md-6">
                    <div class="card mb-3">
                        <img src="{{ asset('images/' . $b['gambar']) }}" class="card-img-top" alt="{{ $b['judul'] }}">
                        <div class="card-body">
                            <h6 class="card-title"><strong>{{ $b['judul'] }}</strong></h6>
                            <p class="card-text">{{ Str::limit($b['isi'], 120) }}</p>
                            <a href="#" class="btn btn-primary btn-sm">Baca Selengkapnya</a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-md-4">
            <div class="card mb-3">
                <div class="card-header"><strong>Kategori</strong></div>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item">Berita Desa</li>
                    <li class="list-group-item">Kegiatan</li>
                    <li class="list-group-item">Pengumuman</li>
                    <li class="list-group-item">Program Desa</li>
                    <li class="list-group-item">Wisata</li>
                </ul>
            </div>
            <div class="card">
                <div class="card-header"><strong>Chat dengan Kami</strong></div>
                <div class="card-body">
                    <iframe src="https://chatbot.dialogflow.com" width="100%" height="250" frameborder="0"></iframe>
                    <!-- Ganti URL di atas dengan embed ChatBot kamu -->
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
