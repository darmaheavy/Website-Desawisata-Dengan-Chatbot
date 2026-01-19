<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\BeritaController as AdminBeritaController;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\ChatbotController;
use Google\Cloud\Dialogflow\V2\SessionsClient;
use App\Http\Controllers\DialogFlowController;

// ==========================
// HALAMAN DEPAN (PUBLIC)
// ==========================

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/berita/{id}', [BeritaController::class, 'show'])->name('berita.show');

// Halaman form kontak
Route::get('/contact', [ContactController::class, 'index'])->name('contact');

// Proses pengiriman formulir
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

// Halaman Kategori (opsional)
Route::get('/kategori/{nama}', function ($nama) {
    return "Halaman kategori: " . ucfirst($nama);
})->name('kategori.show');

// Halaman Statis
Route::view('/Home', 'Home');
Route::view('/ProfilDesa', 'ProfilDesa');
Route::view('/Galeri', 'Galeri');
Route::view('/Contact', 'Contact');
Route::view('/semua-berita', 'Semua-Berita');

// Route::resource('berita', BeritaController::class);


// Routes Berita Public (akses berita dari folder public)
Route::prefix('public/berita')->group(function () {
    Route::get('/', [BeritaController::class, 'index'])->name('berita.public.index');
    Route::get('/semua-berita', [BeritaController::class, 'all'])->name('berita.all');
    Route::get('/{id}', [BeritaController::class, 'show'])->name('berita.show');
});

// ==========================
// AUTH & ADMIN
// ==========================

// Login Admin
Route::get('/admin', [AdminAuthController::class, 'showLoginForm'])->name('login');
Route::post('/admin', [AdminAuthController::class, 'login'])->name('admin.login.submit');
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

// Dashboard dan resource route untuk admin
Route::prefix('admin')->middleware(['auth:admin'])->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

    // Bisa pakai prefix admin, tapi tetap gunakan nama 'berita'
    Route::resource('berita', AdminBeritaController::class)->names('admin.berita');
});

// Tambahkan ini untuk dukung view yang pakai route('berita.create')
Route::middleware(['auth:admin'])->group(function () {
    Route::resource('berita', AdminBeritaController::class)->names('berita')->parameters([
        'berita' => 'berita'
    ]);
});

//PROFIL DESA
//PROFIL DESA
Route::prefix('admin')->middleware(['auth:admin'])->name('admin.')->group(function () {
    Route::resource('profil-desa', \App\Http\Controllers\Admin\ProfilDesaController::class);
});



Route::get('/chatbot', [ChatbotController::class, 'index']);
Route::post('/chatbot/send', [ChatbotController::class, 'send']);

Route::get('/chat', [DialogFlowController::class, 'chat'])->name('chat');
Route::post('/api/chat/webhook', [DialogFlowController::class, 'webhook'])->name('chat.webhook');

Route::get('/galeri/{id}', function ($id) {
    $gallery = [
        ['img' => 'images/galeri1.jpg', 'title' => 'Pemandangan Desa', 'desc' => 'Pemandangan alam yang asri.'],
        ['img' => 'images/galeri2.jpg', 'title' => 'Kegiatan Masyarakat', 'desc' => 'Masyarakat bekerja sama dalam kegiatan adat.'],
        ['img' => 'images/galeri3.png', 'title' => 'Budaya Lokal', 'desc' => 'Tarian dan tradisi yang diwariskan.'],
        ['img' => 'images/Pantai.png', 'title' => 'Pantai Indah', 'desc' => 'Pantai yang menjadi daya tarik wisata.'],
        ['img' => 'images/pura.jpg', 'title' => 'Pura Desa', 'desc' => 'Tempat ibadah dan upacara adat.'],
        ['img' => 'images/wisataalam.jpeg', 'title' => 'Wisata Alam', 'desc' => 'Destinasi alam yang memukau.'],
        ['img' => 'images/budaya.jpeg', 'title' => 'Penyambutan', 'desc' => 'Suasana prosesi adat dengan pengalungan bunga untuk tokoh penting, yang sering terjadi dalam acara penyambutan atau perayaan desa adat.'],
    ];

    if (!isset($gallery[$id])) {
        abort(404);
    }

    $item = $gallery[$id];
    return view('galeri-detail', compact('item'));
});



// ==========================
// FALLBACK
// ==========================

Route::fallback(function () {
    return response()->view('errors.404', [], 404);
});