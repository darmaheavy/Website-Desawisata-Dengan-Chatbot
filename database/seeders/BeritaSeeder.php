<?php

namespace Database\Seeders;

use App\Models\Berita;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BeritaSeeder extends Seeder
{
    public function run(): void
    {
        // Clear existing data
        DB::table('beritas')->truncate();

        // Seed new data
        Berita::create([
            'judul' => 'Gotong Royong Membersihkan Pantai',
            'gambar' => 'gotongroyong.jpg',
            'isi' => 'Warga desa melakukan kegiatan bersih-bersih pantai Cemagi untuk menjaga kebersihan dan daya tarik wisata. Kegiatan ini diikuti oleh lebih dari 100 warga dari berbagai kalangan.',
            'kategori_id' => 2, // Assuming 2 is for Kegiatan Desa
            'created_at' => '2023-06-15',
            'updated_at' => '2023-06-15'
        ]);

        Berita::create([
            'judul' => 'Rapat Koordinasi Pembangunan Tahun 2025',
            'gambar' => 'rapatdesa.jpeg',
            'isi' => 'Pemerintah desa mengadakan rapat bersama warga untuk membahas rencana pembangunan infrastruktur dan pelayanan publik. Rapat menghasilkan beberapa kesepakatan penting untuk pembangunan desa.',
            'kategori_id' => 1, // Assuming 1 is for Pemerintahan
            'created_at' => '2023-06-10',
            'updated_at' => '2023-06-10'
        ]);

        Berita::create([
            'judul' => 'Pelatihan Pemasaran Digital untuk UMKM Desa',
            'gambar' => 'pelatihanumkm.jpeg',
            'isi' => 'Dinas Koperasi kabupaten memberikan pelatihan pemasaran online untuk membantu pengusaha kecil meningkatkan penjualan. Pelatihan ini diikuti oleh 50 pelaku UMKM dari Desa Cemagi.',
            'kategori_id' => 3, // Assuming 3 is for Ekonomi
            'created_at' => '2023-06-05',
            'updated_at' => '2023-06-05'
        ]);

        Berita::create([
            'judul' => 'Panen Raya Padi Desa Capai 7 Ton per Hektar',
            'gambar' => 'panenraya.jpg',
            'isi' => 'Petani desa merayakan hasil panen yang melimpah berkat penerapan teknologi pertanian modern dan cuaca yang mendukung. Produktivitas meningkat 20% dibanding tahun sebelumnya.',
            'kategori_id' => 4, // Assuming 4 is for Pertanian
            'created_at' => '2023-06-01',
            'updated_at' => '2023-06-01'
        ]);

        Berita::create([
            'judul' => 'Posyandu Desa Raih Penghargaan Tingkat Provinsi',
            'gambar' => 'posyandu.jpeg',
            'isi' => 'Posyandu Melati Desa Cemagi mendapatkan penghargaan sebagai posyandu teraktif dalam pelayanan kesehatan ibu dan anak. Penghargaan diberikan langsung oleh Gubernur Provinsi.',
            'kategori_id' => 5, // Assuming 5 is for Kesehatan
            'created_at' => '2023-05-28',
            'updated_at' => '2023-05-28'
        ]);

        Berita::create([
            'judul' => 'Kunjungan Wisatawan Asing Meningkat 40% di Musim Ini',
            'gambar' => 'kunjunganwisatawan.jpeg',
            'isi' => 'Desa Cemagi menjadi favorit wisatawan mancanegara yang menyukai wisata alam dan budaya lokal yang autentik. Peningkatan ini berdampak positif pada perekonomian warga sekitar.',
            'kategori_id' => 6, // Assuming 6 is for Pariwisata
            'created_at' => '2023-05-20',
            'updated_at' => '2023-05-20'
        ]);
    }
}