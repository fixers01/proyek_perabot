<?php

use App\Http\Controllers\Admin\ArticleController;
use App\Http\Controllers\Admin\CompanyProfileController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\PerabotController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PublicController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use League\Flysystem\PathTraversalDetected;

Route::get('/storage/{path}', function (Request $request, string $path) {
    $disk = Storage::disk('public');

    try {
        $fileExists = $disk->exists($path);

        if ($request->boolean('diagnostic')) {
            return response()->json([
                'route' => $request->route()->getName(),
                'disk' => 'public',
                'path' => $path,
                'file_exists' => $fileExists,
                'content_type' => $fileExists ? $disk->mimeType($path) : null,
            ])->header('X-Storage-Route', 'storage.public');
        }

        abort_unless($fileExists, 404);

        return $disk->serve($request, $path, headers: [
            'X-Storage-Route' => 'storage.public',
        ]);
    } catch (PathTraversalDetected) {
        abort(404);
    }
})->where('path', '.*')->name('storage.public');

Route::get('/', [PublicController::class, 'index'])->name('home');
Route::get('/perabot', [PublicController::class, 'perabot'])->name('public.perabot');
Route::get('/perabot/{perabot}', [PublicController::class, 'perabotDetail'])->name('public.perabot.show');
Route::get('/artikel', [PublicController::class, 'artikel'])->name('public.artikel');
Route::get('/artikel/{article:slug}', [PublicController::class, 'artikelDetail'])->name('public.artikel.show');
Route::get('/galeri', [PublicController::class, 'galeri'])->name('public.galeri');
Route::get('/galeri/{gallery}', [PublicController::class, 'galeriDetail'])->name('public.galeri.show');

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
