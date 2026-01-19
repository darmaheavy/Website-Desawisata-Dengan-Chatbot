@extends('layouts.app') {{-- Pastikan ini ada di paling atas --}}

@section('content')
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Desa Cemagi</title>
    <style>
        /* ... (CSS yang sudah ada untuk header, profile-section, gallery, table, footer, dll. di ProfilDesa) ... */
        header {
            background: linear-gradient(135deg, #1e5799 0%,#2989d8 50%,#207cca 100%);
            color: white;
            padding: 40px 0;
            text-align: center;
            margin-bottom: 30px;
            position: relative;
            overflow: hidden;
        }
        header::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('https://images.unsplash.com/photo-1500382017468-9049fed747ef?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80') center/cover;
            opacity: 0.3;
            z-index: 0;
        }
        .header-content {
            position: relative;
            z-index: 1;
        }
        h1 {
            margin: 0;
            font-size: 2.5em;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }
        .subtitle {
            font-style: italic;
            margin-top: 10px;
        }
        .profile-section {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 15px rgba(0,0,0,0.1);
            padding: 30px;
            margin-bottom: 30px;
        }
        .gallery {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin: 30px 0;
        }
        .gallery-item {
            position: relative;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 3px 10px rgba(0,0,0,0.2);
            transition: transform 0.3s ease;
        }
        .gallery-item:hover {
            transform: translateY(-5px);
        }
        .gallery-img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            display: block;
        }
        .gallery-caption {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: rgba(0,0,0,0.7);
            color: white;
            padding: 10px;
            text-align: center;
        }
        .hero-img {
            width: 100%;
            max-height: 400px;
            object-fit: cover;
            border-radius: 8px;
            margin-bottom: 25px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        table, th, td {
            border: 1px solid #ddd;
        }
        th, td {
            padding: 12px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
            font-weight: 600;
        }
        footer { /* Mungkin footer juga dipindahkan ke layouts/app.blade.php */
            text-align: center;
            padding: 30px;
            background: linear-gradient(135deg, #1e5799 0%,#2989d8 50%,#207cca 100%);
            color: white;
            margin-top: 50px;
        }
        .section-title {
            color: #2c3e50;
            border-bottom: 2px solid #2989d8;
            padding-bottom: 10px;
            margin-top: 30px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <header>
        <div class="header-content">
            <h1>Profil Desa Cemagi</h1>
            <div class="subtitle">Maju, Mandiri, dan Sejahtera</div>
        </div>
    </header>

    <div class="container">
        <section class="profile-section">
            <img src="{{ asset('images/budaya.jpeg') }}" 
                 alt="Pemandangan Desa Cemagi" 
                 class="hero-img">
            
            <h2 class="section-title">Desa Cemagi</h2>
            <p>Desa Cemagi adalah sebuah desa yang terletak di wilayah yang subur dengan pemandangan alam yang indah. Desa ini dikenal dengan keramahan warganya dan kekayaan budaya yang dimilikinya.</p>
            
            <h3 class="section-title">Informasi Umum</h3>
            <table>
                <tr>
                    <th>Nama Desa</th>
                    <td>Cemagi</td>
                </tr>
                <tr>
                    <th>Kecamatan</th>
                    <td>Mengwi</td>
                </tr>
                <tr>
                    <th>Kabupaten</th>
                    <td>Badung</td>
                </tr>
                <tr>
                    <th>Provinsi</th>
                    <td>Bali</td>
                </tr>
                <tr>
                    <th>Kode Pos</th>
                    <td>80351</td>
                </tr>
            </table>

            <h3 class="section-title">Galeri Desa</h3>
            <div class="gallery">
                <div class="gallery-item">
                    <img src="{{ asset('images/galeri3.png') }}" 
                         alt="Kegiatan Warga" 
                         class="gallery-img">
                    <div class="gallery-caption">Kegiatan Gotong Royong Warga</div>
                </div>
                <div class="gallery-item">
                    <img src="{{ asset('images/galeri1.jpg') }}" 
                         alt="Pura Desa" 
                         class="gallery-img">
                    <div class="gallery-caption">Pura Desa Cemagi</div>
                </div>
                <div class="gallery-item">
                    <img src="{{ asset('images/galeri2.jpg') }}" 
                         alt="Pertanian" 
                         class="gallery-img">
                    <div class="gallery-caption">Lahan Pertanian Subur</div>
                </div>
            </div>

            <h3 class="section-title">Sejarah Desa</h3>
            <p>Desa Cemagi memiliki sejarah panjang yang bermula dari zaman kerajaan. Nama "Cemagi" berasal dari kata "Cemara" dan "Agi" yang berarti pohon cemara yang tumbuh subur. Desa ini telah berkembang dari waktu ke waktu menjadi salah satu desa yang maju di wilayah Badung.</p>

            <h3 class="section-title">Visi dan Misi</h3>
            <h4>Visi:</h4>
            <p>"Mewujudkan Desa Cemagi yang Maju, Mandiri, dan Sejahtera Berlandaskan Budaya dan Kearifan Lokal"</p>
            
            <h4>Misi:</h4>
            <ol>
                <li>Meningkatkan kesejahteraan masyarakat melalui pengembangan ekonomi kreatif</li>
                <li>Melestarikan budaya dan adat istiadat desa</li>
                <li>Membangun infrastruktur yang mendukung pembangunan berkelanjutan</li>
                <li>Meningkatkan kualitas sumber daya manusia melalui pendidikan</li>
            </ol>
        </section>
    </div>
</body>
</html>
@endsection