<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\GaleriController;
use App\Http\Controllers\GuestController;
use App\Http\Controllers\ContactController;



/* ========= USER ========= */
Route::get('/kontak', [ContactController::class, 'index'])->name('kontak');
Route::post('/kontak', [ContactController::class, 'store'])->name('kontak.kirim');



// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});



/* ========= ADMIN ========= */
Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {
  Route::get('/pesan', [ContactController::class, 'adminIndex'])->name('pesan.index');
  Route::get('/pesan/{contact}', [ContactController::class, 'adminShow'])->name('pesan.show');
  Route::delete('/pesan/{contact}', [ContactController::class, 'adminDestroy'])->name('pesan.destroy');
});

/* ========= USER ========= */
Route::get('/galeri', [GaleriController::class, 'userIndex'])
    ->name('galeri');

/* ========= ADMIN ========= */
Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('galeri', GaleriController::class)
        ->except(['show']); // aman & rapi
});





Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'index'])
        ->name('profile.index');
});



// USER
Route::get('/berita', [BeritaController::class, 'userIndex'])->name('berita');
Route::get('/berita/{beritum}', [BeritaController::class, 'detail'])->name('berita.detail');
// ADMIN
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('berita', [BeritaController::class, 'index'])->name('berita.index');
    Route::get('berita/create', [BeritaController::class, 'create'])->name('berita.create');
    Route::post('berita', [BeritaController::class, 'store'])->name('berita.store');
    Route::get('berita/{beritum}/edit', [BeritaController::class, 'edit'])->name('berita.edit');
    Route::put('berita/{beritum}', [BeritaController::class, 'update'])->name('berita.update');
    Route::delete('berita/{beritum}', [BeritaController::class, 'destroy'])->name('berita.destroy');
});



Route::prefix('admin')
    ->name('admin.') ->middleware('auth')
    ->group(function () {
        // Dashboard
        Route::get('/', [DashboardController::class, 'index'])
            ->name('dashboard');
       
        // CRUD Galeri
        Route::resource('galeri', GaleriController::class);
        // Profil Admin
        Route::get('profile', [ProfileController::class, 'index'])
            ->name('profile.index');
        Route::put('profile', [ProfileController::class, 'update'])
            ->name('profile.update');
        // Logout (AMAN)
        Route::post('logout', function () {
            // Auth::logout();
            request()->session()->invalidate();
            request()->session()->regenerateToken();

            return redirect()->route('home');
        })->name('logout');
    });






Route::controller(GuestController::class)->group(function () {

    Route::get('/', 'index')->name('home');
    Route::get('/tentang', 'tentang')->name('tentang');
    Route::get('/experience', 'experience')->name('experience');
    Route::get('/education', 'education')->name('education');
    Route::get('/skills', 'skills')->name('skills');

});

require __DIR__.'/auth.php';
