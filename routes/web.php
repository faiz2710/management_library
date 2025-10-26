<?php

use App\Http\Controllers\BarangController;
use App\Http\Controllers\FormController;
use App\Http\Controllers\PeminjamController;
use App\Http\Controllers\PesanController;
use App\Http\Controllers\ProfileController;
use App\Models\Barang;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('dashboard', function () {
    $barang = Barang::all();
    return view('dashboard', compact('barang'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'verified', 'role:perpus'])->group(function () {
    Route::resource('peminjam', BarangController::class);
});

Route::middleware(['auth', 'verified', 'role:perpus'])->group(function () {
    Route::resource('pesan', PesanController::class);
});


Route::resource('form', FormController::class);





require __DIR__.'/auth.php';
