<?php

use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

// ── Halaman Publik AOWASIANGKO ──────────────────────────────────
// Semua route di bawah ini menggantikan sistem "setPage()" React
// dengan URL asli ala Laravel, jadi tiap halaman punya alamatnya sendiri.

Route::get('/', [PageController::class, 'beranda'])->name('beranda');
Route::get('/tentang', [PageController::class, 'tentang'])->name('tentang');
Route::get('/kepengurusan', [PageController::class, 'kepengurusan'])->name('kepengurusan');
Route::get('/program-kerja', [PageController::class, 'programKerja'])->name('program-kerja');
Route::get('/berita', [PageController::class, 'berita'])->name('berita');
Route::get('/agenda', [PageController::class, 'agenda'])->name('agenda');
Route::get('/galeri', [PageController::class, 'galeri'])->name('galeri');
Route::get('/prestasi', [PageController::class, 'prestasi'])->name('prestasi');
Route::get('/dokumen', [PageController::class, 'dokumen'])->name('dokumen');

Route::get('/pendaftaran', [PageController::class, 'pendaftaranForm'])->name('pendaftaran');
Route::post('/pendaftaran', [PageController::class, 'pendaftaranSubmit'])->name('pendaftaran.submit');

Route::get('/pengumuman', [PageController::class, 'pengumuman'])->name('pengumuman');

Route::get('/kontak', [PageController::class, 'kontakForm'])->name('kontak');
Route::post('/kontak', [PageController::class, 'kontakSubmit'])->name('kontak.submit');

Route::get('/faq', [PageController::class, 'faq'])->name('faq');

// ── ADMIN ACCESS PAGE ──────────────────────────────────────
Route::get('/admin-access', function () {
    return view('admin-access');
})->name('admin.access');

// ── ADMIN ROUTES ────────────────────────────────────────────
use App\Http\Controllers\AdminController;

Route::prefix('admin')->name('admin.')->group(function () {
    // Authentication (tidak perlu middleware)
    Route::get('/', [AdminController::class, 'loginForm'])->name('login');
    Route::post('/login', [AdminController::class, 'loginSubmit'])->name('login.submit');
    Route::post('/logout', [AdminController::class, 'logout'])->name('logout');
    
    // Protected admin routes (dengan middleware)
    Route::middleware('admin')->group(function () {
        // Dashboard
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        
        // Kelola Data
        Route::get('/admin-users', [AdminController::class, 'adminUsers'])->name('admin-users');
        Route::get('/members', [AdminController::class, 'members'])->name('members');
        Route::get('/officers', [AdminController::class, 'officers'])->name('officers');
        Route::get('/divisions', [AdminController::class, 'divisions'])->name('divisions');
        Route::get('/programs', [AdminController::class, 'programs'])->name('programs');
        
        // Kelola Konten
        Route::get('/news', [AdminController::class, 'news'])->name('news');
        Route::get('/agenda', [AdminController::class, 'agenda'])->name('agenda');
        Route::get('/gallery', [AdminController::class, 'gallery'])->name('gallery');
        Route::get('/documents', [AdminController::class, 'documents'])->name('documents');
        Route::get('/announcements', [AdminController::class, 'announcements'])->name('announcements');
        Route::get('/registrations', [AdminController::class, 'registrations'])->name('registrations');
        
        // Sistem
        Route::get('/contacts', [AdminController::class, 'contacts'])->name('contacts');
        Route::get('/sliders', [AdminController::class, 'sliders'])->name('sliders');
        Route::get('/social-media', [AdminController::class, 'socialMedia'])->name('social-media');
        Route::get('/backup', [AdminController::class, 'backup'])->name('backup');
        Route::get('/logs', [AdminController::class, 'logs'])->name('logs');
    });
});
