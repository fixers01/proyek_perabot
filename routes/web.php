<?php

use App\Http\Controllers\Admin\ArticleController;
use App\Http\Controllers\Admin\CompanyProfileController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\PerabotController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

Route::get('/', [PublicController::class, 'index'])->name('home');
Route::get('/perabot', [PublicController::class, 'perabot'])->name('public.perabot');
Route::get('/perabot/{perabot}', [PublicController::class, 'perabotDetail'])->name('public.perabot.show');
Route::get('/artikel', [PublicController::class, 'artikel'])->name('public.artikel');
Route::get('/artikel/{article:slug}', [PublicController::class, 'artikelDetail'])->name('public.artikel.show');
Route::get('/galeri', [PublicController::class, 'galeri'])->name('public.galeri');
Route::get('/galeri/{gallery}', [PublicController::class, 'galeriDetail'])->name('public.galeri.show');
Route::get('/storage/{path}', function ($path) {
    $disk = Storage::disk('public');

    return response()->json([
        'route_hit' => true,
        'requested_path' => $path,
        'exists' => $disk->exists($path),
        'mime' => $disk->mimeType($path),
    ]);
})->where('path', '.*');

Route::get('/storage-check', function () {
    $file = 'perabot/huECL5eGnyUlaDxSDxvIuFMJW00nVujSVmF2GogP.jpg';
    $disk = Storage::disk('public');

    return response()->json([
        'disk_root' => $disk->path(''),
        'storage_exists' => $disk->exists($file),
        'file_exists' => file_exists($disk->path($file)),
    ]);
});
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::prefix('admin')->middleware('admin.session')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::resource('perabot', PerabotController::class)->except(['show'])->parameters(['perabot' => 'perabot']);
    Route::resource('artikel', ArticleController::class)->except(['show'])->parameters(['artikel' => 'article']);
    Route::resource('galeri', GalleryController::class)->except(['show'])->parameters(['galeri' => 'gallery']);
    Route::get('profil', [CompanyProfileController::class, 'index'])->name('profil.index');
    Route::put('profil', [CompanyProfileController::class, 'update'])->name('profil.update');
    Route::get('laporan/perabot/pdf', [PerabotController::class, 'reportPdf'])->name('admin.perabot.report');
});
