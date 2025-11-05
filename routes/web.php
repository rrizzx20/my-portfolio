<?php


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\Admin\Auth\LoginController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\DataDiriController;
use App\Http\Controllers\AktivitasController;
use App\Http\Controllers\KontakController;
use Phiki\Phast\Root;


Route::get('/', [App\Http\Controllers\Beranda::class, 'index'])->name('beranda');


Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [App\Http\Controllers\Admin\Auth\LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [App\Http\Controllers\Admin\Auth\LoginController::class, 'login'])->name('login.submit');
    Route::post('/logout', [App\Http\Controllers\Admin\Auth\LoginController::class, 'logout'])->name('logout');

    Route::middleware(['auth', 'is_admin'])->group(function () {
        Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
    });
});

Route::get('/data-diri', [App\Http\Controllers\DataDiri::class, 'index'])->name('datadiri');
Route::resource('/aktivitas', App\Http\Controllers\AktivitasController::class,)->names([
    'index' => 'aktivitas',
    'create' => 'aktivitas.create',
    'store' => 'aktivitas.store',
    'edit' => 'aktivitas.edit',
    'update' => 'aktivitas.update',
]);
Route::get('/kontak', [App\Http\Controllers\Kontak::class, 'index'])->name('kontak');
Route::post('kontak/kirim', [KontakController::class, 'kirim'])->name('kontak.kirim');




Route::get('/', function () {
    return view('beranda'); 
});


Route::get('/data-diri', function () {
    return view('data-diri', [
        'nama' => 'Rizky Ramadhan',
        'email' => 'rizkyrama6765@gmial.com',
        'umur' => '20 tahun'
    ]);
});


Route::get('/Aktivitas', function () {
    return view('aktivitas', [
        'aktivitas' => ['Game', 'Desain', 'Mengaji', 'Kuliah']
    ]);
});


Route::get('/kontak', function () {
    return view('kontak');
});
