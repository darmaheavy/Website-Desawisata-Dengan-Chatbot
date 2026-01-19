@extends('layouts.app')

@section('title', 'Galeri Desa')

@section('content')
<section class="galeri-section py-5">
    <div class="container">
        <h2 class="text-center mb-5 section-title">Galeri Desa</h2>
        <div class="row g-4">
            @php
                $gallery = [
                    ['img' => 'images/galeri1.jpg', 'title' => 'Pemandangan Desa'],
                    ['img' => 'images/galeri2.jpg', 'title' => 'Kegiatan Masyarakat'],
                    ['img' => 'images/galeri3.png', 'title' => 'Budaya Lokal'],
                    ['img' => 'images/Pantai.png', 'title' => 'Pantai Indah'],
                    ['img' => 'images/pura.jpg', 'title' => 'Pura Desa'],
                    ['img' => 'images/wisataalam.jpeg', 'title' => 'Wisata Alam'],
                ];
            @endphp

            @foreach ($gallery as $index => $item)
                <div class="col-lg-6 col-md-6 col-12">
                    <a href="{{ url('/galeri/' . $index) }}" class="text-decoration-none">
                        <div class="card border-0 shadow-sm position-relative overflow-hidden gallery-card rounded-4">
                            <div class="gallery-img-wrapper position-relative">
                                <img src="{{ asset($item['img']) }}" alt="{{ $item['title'] }}" class="img-fluid w-100 gallery-img">
                                <div class="gallery-overlay position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center">
                                    <h5 class="text-white text-center px-3">{{ $item['title'] }}</h5>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>

<style>
.gallery-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    border-radius: 1rem;
}
.gallery-img-wrapper {
    overflow: hidden;
    border-radius: 1rem;
    position: relative;
}
.gallery-img {
    object-fit: cover;
    height: 220px;
    transition: transform 0.5s ease, filter 0.5s ease;
}
.gallery-overlay {
    background: rgba(0, 0, 0, 0.5);
    opacity: 0;
    transition: opacity 0.4s ease;
}
.gallery-card:hover .gallery-img {
    transform: scale(1.1);
    filter: brightness(1.2);
}
.gallery-card:hover .gallery-overlay {
    opacity: 1;
}
</style>
@endsection
