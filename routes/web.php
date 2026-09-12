<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Models\Cow; // tambahkan ini biar bisa akses model Cow
use App\Http\Controllers\CowController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\CheckupController;

Route::get('/', function () {
    return redirect()->route('login');
});


Route::middleware(['auth'])->group(function () {
    Route::get('/cows', [CowController::class, 'index'])->name('cows.index');
    Route::get('/cows/checkup', [CowController::class, 'checkup'])->name('cows.checkup');
    Route::post('/cows/checkup', [CowController::class, 'storeCheckup'])->name('cows.checkup.store');
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/download', [ReportController::class, 'downloadPdf'])->name('reports.download');
    Route::get('/settings', [ProfileController::class, 'edit'])->name('settings.edit');
    Route::post('/settings', [ProfileController::class, 'update'])->name('settings.update');
    Route::get('/cows/create', [CowController::class, 'create'])->name('cows.create'); // form tambah sapi
    Route::post('/cows', [CowController::class, 'store'])->name('cows.store');
    Route::get('/cows/{cow}', [CowController::class, 'show'])->name('cows.show');
    Route::delete('/cows/{cow}', [CowController::class, 'destroy'])->name('cows.destroy');
    Route::get('/cows/{cow}/edit', [CowController::class, 'edit'])->name('cows.edit');
    Route::put('/cows/{cow}', [CowController::class, 'update'])->name('cows.update');

});

// ubah route dashboard -> ambil data dari tabel cows
Route::get('/dashboard', function () {
    $totalSapi = Cow::count();
    $sapiSehat = Cow::where('status_pmk', 'sehat')->count();
    $sapiSuspect = Cow::where('status_pmk', 'suspect')->count();
    $sapiBelumDiperiksa = Cow::where('status_pmk', 'belum_diperiksa')->count();
    $recentCows = Cow::latest()->take(5)->get();
    $recentCheckups = \App\Models\Checkup::with('cow')->latest()->take(6)->get();
    $persentaseSehat = $totalSapi > 0 ? round(($sapiSehat / $totalSapi) * 100) : 0;

    return view('dashboard', compact('totalSapi', 'sapiSehat', 'sapiSuspect', 'sapiBelumDiperiksa', 'recentCows', 'recentCheckups', 'persentaseSehat'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
