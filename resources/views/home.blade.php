@extends('layouts.app')

@section('content')
<style>
    :root {
        --primary-color: #2c3e50;
        --secondary-color: #3498db;
        --accent-color: #e74c3c;
        --light-color: #ecf0f1;
        --dark-color: #2c3e50;
    }

    body {
        background-color: #f9f9f9;
        font-family: 'Poppins', sans-serif;
    }

    .hero-section {
        position: relative;
        height: 100vh;
        min-height: 600px;
        overflow: hidden;
    }

    .hero-bg {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-image: url('/images/pantai.png');
        background-size: cover;
        background-position: center;
        z-index: 1;
    }

    .hero-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        z-index: 2;
    }

    .hero-content {
        position: relative;
        z-index: 3;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: center;
        color: white;
    }

    .section-title {
        position: relative;
        margin-bottom: 2rem;
        font-weight: 700;
        color: var(--dark-color);
    }

    .section-title:after {
        content: '';
        position: absolute;
        bottom: -10px;
        left: 0;
        width: 60px;
        height: 3px;
        background: var(--secondary-color);
    }

    .card {
        border: none;
        border-radius: 10px;
        overflow: hidden;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        margin-bottom: 20px;
    }

    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
    }

    .card-img-top {
        height: 200px;
        object-fit: cover;
    }

    .btn-primary {
        background-color: var(--secondary-color);
        border-color: var(--secondary-color);
    }

    .btn-primary:hover {
        background-color: #2980b9;
        border-color: #2980b9;
    }

    .btn-outline-primary {
        color: var(--secondary-color);
        border-color: var(--secondary-color);
    }

    .btn-outline-primary:hover {
        background-color: var(--secondary-color);
        border-color: var(--secondary-color);
    }

    .chat-card {
        position: sticky;
        top: 20px;
        height: calc(100vh - 40px);
        display: flex;
        flex-direction: column;
    }

    .chat-header {
        background-color: var(--primary-color);
        color: white;
        padding: 15px;
        font-weight: 600;
    }

    .chat-body {
        flex-grow: 1;
        overflow-y: auto;
        padding: 15px;
        background-color: #f5f5f5;
    }

    .chat-message {
        margin-bottom: 15px;
        max-width: 80%;
    }

    .bot-message {
        align-self: flex-start;
        background-color: white;
        border-radius: 0 15px 15px 15px;
        padding: 10px 15px;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }

    .user-message {
        align-self: flex-end;
        background-color: var(--secondary-color);
        color: white;
        border-radius: 15px 0 15px 15px;
        padding: 10px 15px;
    }

    .chat-footer {
        padding: 15px;
        border-top: 1px solid #eee;
        background-color: white;
    }

    .feature-icon {
        font-size: 2.5rem;
        color: var(--secondary-color);
        margin-bottom: 1rem;
    }

    .feature-card {
        text-align: center;
        padding: 30px 20px;
        border-radius: 10px;
        transition: all 0.3s ease;
    }

    .feature-card:hover {
        background-color: white;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    }

    .contact-card {
        background-color: white;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
    }

    .contact-icon {
        font-size: 1.5rem;
        color: var(--secondary-color);
        margin-right: 10px;
    }

    .gallery-img {
        height: 200px;
        width: 100%;
        object-fit: cover;
        border-radius: 8px;
        transition: transform 0.3s ease;
        cursor: pointer;
    }

    .gallery-img:hover {
        transform: scale(1.03);
    }

    .floating-btn {
        position: fixed;
        bottom: 30px;
        right: 30px;
        width: 60px;
        height: 60px;
        border-radius: 50%;
        background-color: var(--secondary-color);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        z-index: 1000;
        transition: all 0.3s ease;
    }

    .floating-btn:hover {
        transform: translateY(-5px);
        background-color: #2980b9;
        color: white;
    }
</style>

<!-- Hero Section -->
<section class="hero-section">
    <div class="hero-bg"></div>
    <div class="hero-overlay"></div>
    <div class="container hero-content">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <h1 class="display-4 fw-bold mb-4">Selamat Datang di Desa Cemagi</h1>
                <p class="lead mb-5">Desa dengan keindahan alam, budaya yang kaya, dan masyarakat yang harmonis di jantung Bali</p>
                <div class="d-flex justify-content-center gap-3">
                    <a href="#berita" class="btn btn-primary btn-lg px-4">Berita Terkini</a>
                    <a href="#potensi" class="btn btn-outline-light btn-lg px-4">Jelajahi Desa</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Quick Features -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-map-marked-alt"></i>
                    </div>
                    <h4>Lokasi Strategis</h4>
                    <p>Terletak di Kecamatan Mengwi dengan akses mudah ke berbagai destinasi wisata Bali</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-umbrella-beach"></i>
                    </div>
                    <h4>Wisata Alam</h4>
                    <p>Pantai indah dengan sunset memukau dan pemandangan alam yang memesona</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-landmark"></i>
                    </div>
                    <h4>Budaya Kaya</h4>
                    <p>Ragam tradisi dan upacara adat yang tetap lestari hingga kini</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Main Content -->
<div class="container py-5">
    <div class="row">
        <!-- Left Column - Main Content -->
        <div class="col-lg-9">
            <!-- About Desa -->
            <section class="mb-5">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <h2 class="section-title">Tentang Desa Cemagi</h2>
                        <div class="row align-items-center">
                            <div class="col-md-6">
                                <img src="{{ asset('images/budaya.jpeg') }}" alt="Pemandangan Desa Cemagi" class="img-fluid rounded mb-3 mb-md-0">
                            </div>
                            <div class="col-md-6">
                                <p class="lead">Desa Cemagi terletak di Kecamatan Mengwi, Kabupaten Badung, Bali.</p>
                                <p>Dikenal dengan pemandangan alamnya yang indah, tradisi budaya yang kental, serta potensi wisata yang terus berkembang. Pemerintah Desa Cemagi berkomitmen untuk meningkatkan pelayanan publik dan transparansi informasi kepada masyarakat.</p>
                                
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Berita Terbaru -->
<section id="berita" class="mb-5">
    <h2 class="section-title">Berita Terbaru</h2>
    <div class="row">
        <!-- Berita 1 -->
        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <img src="{{ asset('images/gotongroyong.jpg') }}" class="card-img-top" alt="Gotong Royong">
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <small class="text-muted"><i class="far fa-calendar-alt me-1"></i> 15 Juni 2023</small>
                        <small class="text-primary"><i class="far fa-eye me-1"></i> 245</small>
                    </div>
                    <h5 class="card-title">Gotong Royong Membersihkan Pantai</h5>
                    <p class="card-text">Warga desa melakukan kegiatan bersih-bersih pantai Cemagi untuk menjaga kebersihan dan daya tarik wisata.</p>
                </div>
                <div class="card-footer bg-white border-0">
                    <a href="/berita/1" class="btn btn-outline-primary btn-sm">Baca Selengkapnya <i class="fas fa-arrow-right ms-1"></i></a>
                </div>
            </div>
        </div>

        <!-- Berita 2 -->
        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <img src="{{ asset('images/rapatdesa.jpeg') }}" class="card-img-top" alt="Rapat Desa">
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <small class="text-muted"><i class="far fa-calendar-alt me-1"></i> 10 Juni 2023</small>
                        <small class="text-primary"><i class="far fa-eye me-1"></i> 189</small>
                    </div>
                    <h5 class="card-title">Rapat Koordinasi Pembangunan Tahun 2025</h5>
                    <p class="card-text">Pemerintah desa mengadakan rapat bersama warga untuk membahas rencana pembangunan infrastruktur dan pelayanan publik.</p>
                </div>
                <div class="card-footer bg-white border-0">
                    <a href="/berita/2" class="btn btn-outline-primary btn-sm">Baca Selengkapnya <i class="fas fa-arrow-right ms-1"></i></a>
                </div>
            </div>
        </div>

        <!-- Berita 3 -->
        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <img src="{{ asset('images/pelatihanumkm.jpeg') }}" class="card-img-top" alt="Pelatihan UMKM">
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <small class="text-muted"><i class="far fa-calendar-alt me-1"></i> 5 Juni 2023</small>
                        <small class="text-primary"><i class="far fa-eye me-1"></i> 156</small>
                    </div>
                    <h5 class="card-title">Pelatihan Pemasaran Digital untuk UMKM Desa</h5>
                    <p class="card-text">Dinas Koperasi kabupaten memberikan pelatihan pemasaran online untuk membantu pengusaha kecil meningkatkan penjualan.</p>
                </div>
                <div class="card-footer bg-white border-0">
                    <a href="/berita/3" class="btn btn-outline-primary btn-sm">Baca Selengkapnya <i class="fas fa-arrow-right ms-1"></i></a>
                </div>
            </div>
        </div>

        <!-- Berita 4 -->
        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <img src="{{ asset('images/panenraya.jpg') }}" class="card-img-top" alt="Panen Raya">
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <small class="text-muted"><i class="far fa-calendar-alt me-1"></i> 1 Juni 2023</small>
                        <small class="text-primary"><i class="far fa-eye me-1"></i> 203</small>
                    </div>
                    <h5 class="card-title">Panen Raya Padi Desa Capai 7 Ton per Hektar</h5>
                    <p class="card-text">Petani desa merayakan hasil panen yang melimpah berkat penerapan teknologi pertanian modern dan cuaca yang mendukung.</p>
                </div>
                <div class="card-footer bg-white border-0">
                    <a href="/berita/4" class="btn btn-outline-primary btn-sm">Baca Selengkapnya <i class="fas fa-arrow-right ms-1"></i></a>
                </div>
            </div>
        </div>

        <!-- Berita 5 -->
        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <img src="{{ asset('images/posyandu.jpeg') }}" class="card-img-top" alt="Posyandu">
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <small class="text-muted"><i class="far fa-calendar-alt me-1"></i> 28 Mei 2023</small>
                        <small class="text-primary"><i class="far fa-eye me-1"></i> 132</small>
                    </div>
                    <h5 class="card-title">Posyandu Desa Raih Penghargaan Tingkat Provinsi</h5>
                    <p class="card-text">Posyandu Melati Desa Cemagi mendapatkan penghargaan sebagai posyandu teraktif dalam pelayanan kesehatan ibu dan anak.</p>
                </div>
                <div class="card-footer bg-white border-0">
                    <a href="/berita/5" class="btn btn-outline-primary btn-sm">Baca Selengkapnya <i class="fas fa-arrow-right ms-1"></i></a>
                </div>
            </div>
        </div>

        <!-- Berita 6 -->
        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <img src="{{ asset('images/kunjunganwisatawan.jpeg') }}" class="card-img-top" alt="Wisatawan">
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <small class="text-muted"><i class="far fa-calendar-alt me-1"></i> 20 Mei 2023</small>
                        <small class="text-primary"><i class="far fa-eye me-1"></i> 178</small>
                    </div>
                    <h5 class="card-title">Kunjungan Wisatawan Asing Meningkat 40% di Musim Ini</h5>
                    <p class="card-text">Desa Cemagi menjadi favorit wisatawan mancanegara yang menyukai wisata alam dan budaya lokal yang autentik.</p>
                </div>
                <div class="card-footer bg-white border-0">
                    <a href="/berita/6" class="btn btn-outline-primary btn-sm">Baca Selengkapnya <i class="fas fa-arrow-right ms-1"></i></a>
                </div>
            </div>
        </div>
    </div>

    <div class="text-center mt-4">
       
    
    
</section>

            <!-- Potensi Desa -->
            <section id="potensi" class="mb-5">
                <h2 class="section-title">Potensi Desa</h2>
                <div class="row">
                    <div class="col-md-4 mb-4">
                        <div class="card h-100">
                            <img src="{{ asset('images/wisataalam.jpeg') }}" class="card-img-top" alt="Wisata Alam">
                            <div class="card-body">
                                <h5 class="card-title">Wisata Alam</h5>
                                <p class="card-text">Pantai Cemagi, persawahan hijau, dan sunset view menjadi daya tarik utama wisata alam di desa ini.</p>
                                
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-4">
                        <div class="card h-100">
                            <img src="{{ asset('images/budayadesa.jpg') }}" class="card-img-top" alt="Budaya Desa">
                            <div class="card-body">
                                <h5 class="card-title">Budaya</h5>
                                <p class="card-text">Upacara adat, keberadaan pura, dan kesenian tradisional menjadikan desa ini kaya akan budaya.</p>
                                
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-4">
                        <div class="card h-100">
                            <img src="{{ asset('images/galeri1.jpg') }}" class="card-img-top" alt="Ekonomi Desa">
                            <div class="card-body">
                                <h5 class="card-title">Ekonomi</h5>
                                <p class="card-text">Desa Cemagi memiliki potensi ekonomi dari sektor pertanian, peternakan, dan UMKM lokal.</p>
                                
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Destinasi Wisata -->
            <!-- <section class="mb-5">
                <h2 class="section-title">Destinasi Wisata</h2>
                <div class="row">
                    <div class="col-md-4 mb-4">
                        <div class="card h-100">
                            <img src="{{ asset('') }}" class="card-img-top" alt="Pantai Cemagi">
                            <div class="card-body">
                                <h5 class="card-title">Pantai Cemagi</h5>
                                <p class="card-text">Pantai alami dengan ombak tenang, cocok untuk menikmati sunset dan aktivitas spiritual.</p>
                                <div class="d-flex justify-content-between align-items-center mt-3">
                                    <a href="https://maps.google.com?q=Pantai+Cemagi+Bali" target="_blank" class="btn btn-sm btn-outline-primary">📍 Lihat Lokasi</a>
                                    <small class="text-muted"><i class="fas fa-star text-warning"></i> 4.8</small>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-4">
                        <div class="card h-100">
                            <img src="{{ asset('images/budaya.jpeg') }}" class="card-img-top" alt="Tradisi Budaya">
                            <div class="card-body">
                                <h5 class="card-title">Tradisi Budaya</h5>
                                <p class="card-text">Desa ini melestarikan beragam upacara adat dan kesenian tradisional Bali.</p>
                                <div class="d-flex justify-content-between align-items-center mt-3">
                                    <a href="https://maps.google.com?q=Desa+Cemagi+Tradisi" target="_blank" class="btn btn-sm btn-outline-primary">📍 Lihat Lokasi</a>
                                    <small class="text-muted"><i class="fas fa-star text-warning"></i> 4.9</small>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-4">
                        <div class="card h-100">
                            <img src="{{ asset('images/pura.jpg') }}" class="card-img-top" alt="Pura di Tepi Laut">
                            <div class="card-body">
                                <h5 class="card-title">Pura di Tepi Laut</h5>
                                <p class="card-text">Pura unik yang berdiri megah di tepi laut menjadi ikon spiritual Desa Cemagi.</p>
                                <div class="d-flex justify-content-between align-items-center mt-3">
                                    <a href="https://maps.google.com?q=Pura+Segara+Cemagi+Bali" target="_blank" class="btn btn-sm btn-outline-primary">📍 Lihat Lokasi</a>
                                    <small class="text-muted"><i class="fas fa-star text-warning"></i> 4.7</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Galeri Desa -->
            <section class="mb-5">
                <h2 class="section-title">Galeri Desa</h2>
                <div class="row g-3">
                    <div class="col-md-4 col-6">
                        <img src="{{ asset('images/galeri1.jpg') }}" class="gallery-img" alt="Galeri 1">
                    </div>
                    <div class="col-md-4 col-6">
                        <img src="{{ asset('images/galeri2.jpg') }}" class="gallery-img" alt="Galeri 2">
                    </div>
                    <div class="col-md-4 col-6">
                        <img src="{{ asset('images/galeri3.png') }}" class="gallery-img" alt="Galeri 3">
                    </div>
                    <div class="col-md-4 col-6">
                        <img src="{{ asset('images/Pantai.png') }}" class="gallery-img" alt="Galeri 4">
                    </div>
                    <div class="col-md-4 col-6">
                        <img src="{{ asset('images/pura.jpg') }}" class="gallery-img" alt="Galeri 5">
                    </div>
                    <div class="col-md-4 col-6">
                        <img src="{{ asset('images/wisataalam.jpeg') }}" class="gallery-img" alt="Galeri 6">
                    </div>
                </div>
                <div class="text-center mt-4">
                    <a href="Galeri" class="btn btn-primary">Lihat Galeri Lengkap</a>
                </div>
            </section>

            <!-- Kontak -->
            <section class="mb-5">
                <div class="contact-card">
                    <h2 class="section-title">Hubungi Kami</h2>
                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <div class="d-flex align-items-start">
                                <div class="contact-icon">
                                    <i class="fas fa-map-marker-alt"></i>
                                </div>
                                <div>
                                    <h5>Alamat</h5>
                                    <p class="mb-0">Jl. Pantai Cemagi No.1, Mengwi, Badung, Bali</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-4">
                            <div class="d-flex align-items-start">
                                <div class="contact-icon">
                                    <i class="fas fa-envelope"></i>
                                </div>
                                <div>
                                    <h5>Email</h5>
                                    <p class="mb-0">info@desacemagi.com</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-4">
                            <div class="d-flex align-items-start">
                                <div class="contact-icon">
                                    <i class="fas fa-phone-alt"></i>
                                </div>
                                <div>
                                    <h5>Telepon</h5>
                                    <p class="mb-0">0361-123456</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-4">
                            <div class="d-flex align-items-start">
                                <div class="contact-icon">
                                    <i class="fas fa-clock"></i>
                                </div>
                                <div>
                                    <h5>Jam Operasional</h5>
                                    <p class="mb-0">Senin-Jumat: 08.00 - 16.00 WITA</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="mt-4">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3942.234567890123!2d115.12345678901234!3d-8.765432109876543!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zOMKwNDUnNTUuNiJTIDExNcKwMDcnMjQuNSJF!5e0!3m2!1sen!2sid!4v1234567890123!5m2!1sen!2sid" width="100%" height="300" style="border:0;" allowfullscreen="" loading="lazy" class="rounded"></iframe>
                    </div>
                </div>
            </section>
        </div>

        <!-- Right Column - Sidebar -->
        <div class="col-lg-3">
            <!-- Chat Bot -->
            <div class="card chat-card shadow-sm">
                <div class="chat-header">
                    <i class="fas fa-robot me-2"></i> Chat dengan Kami
                </div>
                <div class="chat-body">
                    <div class="chat-message bot-message">
                        <strong>Bot Desa Cemagi:</strong> Selamat datang! Ada yang bisa kami bantu?
                    </div>
                    <div class="chat-message user-message">
                        <strong>Anda:</strong> Saya ingin menuju nooju homestay
                    </div>
                    <div class="chat-message bot-message">
                        <strong>Bot Desa Cemagi:</strong> Nooju Homestay terletak di Jalan Pantai Cemagi No. 45. Dari kantor desa, Anda bisa berjalan ke arah pantai sekitar 500 meter.
                    </div>
                </div>
                <div class="chat-footer">
                    <div class="input-group">
                        <input type="text" class="form-control" placeholder="Ketik pesan...">
                        <button class="btn btn-primary" type="button"><i class="fas fa-paper-plane"></i></button>
                    </div>
                </div>
            </div>

            <!-- Quick Links -->
<div class="card mt-4 border-0 shadow-sm">
    <div class="card-header bg-primary text-white">
        <i class="fas fa-link me-2"></i> Kategori
    </div>
    <div class="list-group list-group-flush">
        <a  class="list-group-item list-group-item-action d-flex align-items-center">
            <i class="fas fa-newspaper text-primary me-2"></i> Berita Desa
        </a>
        <a  class="list-group-item list-group-item-action d-flex align-items-center">
            <i class="fas fa-calendar-alt text-primary me-2"></i> Kegiatan
        </a>
        <a  class="list-group-item list-group-item-action d-flex align-items-center">
            <i class="fas fa-bullhorn text-primary me-2"></i> Pengumuman
        </a>
        <a  class="list-group-item list-group-item-action d-flex align-items-center">
            <i class="fas fa-project-diagram text-primary me-2"></i> Program Desa
        </a>
        <a class="list-group-item list-group-item-action d-flex align-items-center">
            <i class="fas fa-umbrella-beach text-primary me-2"></i> Wisata
        </a>
    </div>
</div>


<!-- Floating Action Button -->
<a href="#" class="floating-btn">
    <i class="fas fa-comment-dots"></i>
</a>

<!-- Font Awesome for icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<!-- Initialize tooltips -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl)
        })
    });
</script>
@endsection