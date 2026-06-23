<?php

use App\Http\Controllers\Admin\AboutPageController;
use App\Http\Controllers\Admin\AgendaController as AdminAgendaController;
use App\Http\Controllers\Admin\AlertController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ContactMessageController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DocumentController as AdminDocumentController;
use App\Http\Controllers\Admin\GalleryController as AdminGalleryController;
use App\Http\Controllers\Admin\GuestBookController as AdminGuestBookController;
use App\Http\Controllers\Admin\InfographicController as AdminInfographicController;
use App\Http\Controllers\Admin\NewsController as AdminNewsController;
use App\Http\Controllers\Admin\NotificationController;
use App\Http\Controllers\Admin\SearchController as AdminSearchController;
use App\Http\Controllers\Admin\StatisticController as AdminStatisticController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Public\AboutController;
use App\Http\Controllers\Public\AgendaController;
use App\Http\Controllers\Public\DocumentController;
use App\Http\Controllers\Public\GalleryController;
use App\Http\Controllers\Public\GuestBookController;
use App\Http\Controllers\Public\InfographicController;
use App\Http\Controllers\Public\NewsController;
use App\Http\Controllers\Public\SearchController;
use App\Http\Controllers\Public\StatisticController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

// Public pages
Route::get('/', [PublicController::class, 'home'])->name('public.home');
Route::get('/documents', [PublicController::class, 'documents'])->name('public.documents');
Route::get('/documents/{document}', [PublicController::class, 'documentShow'])->name('public.document.show');
Route::get('/about', [PublicController::class, 'about'])->name('public.about');
Route::get('/contact', [PublicController::class, 'contact'])->name('public.contact');
Route::post('/contact', [PublicController::class, 'submitContact'])
    ->middleware('throttle:5,1')
    ->name('public.contact.submit');

// Search
Route::get('/search/suggest', [SearchController::class, 'suggest'])->name('search.suggest');
Route::get('/search', [SearchController::class, 'index'])->name('search.index');

// About
Route::prefix('tentang')->name('about.')->group(function () {
    Route::get('/dasar-hukum', [AboutController::class, 'dasarHukum'])->name('dasar-hukum');
    Route::get('/visi-misi', [AboutController::class, 'visiMisi'])->name('visi-misi');
    Route::get('/struktur-organisasi', [AboutController::class, 'strukturOrganisasi'])->name('struktur-organisasi');
    Route::get('/sejarah', [AboutController::class, 'sejarah'])->name('sejarah');
});

// Public content
Route::get('/berita', [NewsController::class, 'index'])->name('news.index');
Route::get('/berita/{slug}', [NewsController::class, 'show'])->name('news.show');
Route::get('/infografis', [InfographicController::class, 'index'])->name('infographics.index');
Route::get('/infografis/{slug}', [InfographicController::class, 'show'])->name('infographics.show');
Route::get('/galeri', [GalleryController::class, 'index'])->name('gallery.index');
Route::get('/galeri/{slug}', [GalleryController::class, 'show'])->name('gallery.show');
Route::get('/agenda', [AgendaController::class, 'index'])->name('agenda.index');
Route::get('/agenda/{slug}', [AgendaController::class, 'show'])->name('agenda.show');

// Legal documents
Route::prefix('dokumen')->name('documents.')->group(function () {
    Route::get('/', [DocumentController::class, 'index'])->name('index');
    Route::get('/peraturan', [DocumentController::class, 'peraturan'])->name('peraturan');
    Route::get('/monografi', [DocumentController::class, 'monografi'])->name('monografi');
    Route::get('/artikel', [DocumentController::class, 'artikel'])->name('artikel');
    Route::get('/yurisprudensi', [DocumentController::class, 'yurisprudensi'])->name('yurisprudensi');
    Route::get('/kategori/{category:slug}', [DocumentController::class, 'byCategory'])->name('by-category');
    Route::get('/{slug}/baca', [DocumentController::class, 'read'])->name('read');
    Route::get('/{slug}/unduh', [DocumentController::class, 'download'])->name('download');
    Route::get('/{slug}', [DocumentController::class, 'show'])->name('show');
});

// Visitor features
Route::get('/grafik', [StatisticController::class, 'index'])->name('statistics.index');
Route::get('/e-tamu', [GuestBookController::class, 'index'])->name('guest-book.index');
Route::post('/e-tamu', [GuestBookController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('guest-book.store');

require __DIR__.'/auth.php';

Route::middleware(['auth'])->group(function () {
    Route::redirect('/dashboard', '/admin/dashboard')->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/statistik', [AdminStatisticController::class, 'index'])->name('statistics');
    Route::get('/search', [AdminSearchController::class, 'index'])->name('search');
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications');

    Route::resource('kategori', CategoryController::class)->except(['show']);
    Route::resource('dokumen', AdminDocumentController::class)->parameters(['dokumen' => 'dokumen']);
    Route::resource('berita', AdminNewsController::class)->except(['show']);
    Route::resource('infografis', AdminInfographicController::class)->except(['show']);
    Route::resource('galeri', AdminGalleryController::class);
    Route::resource('agenda', AdminAgendaController::class)->except(['show']);

    Route::get('alerts', [AlertController::class, 'index'])->name('alerts.index');
    Route::patch('alerts/{notification}/read', [AlertController::class, 'markAsRead'])->name('alerts.mark-read');
    Route::post('alerts/mark-all-read', [AlertController::class, 'markAllAsRead'])->name('alerts.mark-all-read');
    Route::get('alerts/unread-count', [AlertController::class, 'getUnreadCount'])->name('alerts.unread-count');
    Route::get('alerts/recent', [AlertController::class, 'getRecent'])->name('alerts.recent');

    Route::resource('e-tamu', AdminGuestBookController::class)->only(['index', 'show', 'destroy']);
    Route::patch('e-tamu/{guestBook}/approve', [AdminGuestBookController::class, 'approve'])->name('e-tamu.approve');

    Route::resource('contact-messages', ContactMessageController::class)->only(['index', 'show', 'destroy']);
    Route::resource('halaman-tentang', AboutPageController::class)->only(['index', 'edit', 'update']);
});
