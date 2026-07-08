<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\TentangController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\DashboardController;

/*
|--------------------------------------------------------------------------
| HALAMAN UTAMA
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| LATIHAN DASAR
|--------------------------------------------------------------------------
*/

Route::get('/halo', fn() => 'Halo, Selamat Datang di Laravel 12!');
Route::get('/tentang', fn() => 'ini adalah halaman tentang kami!');
Route::get('/mahasiswa/{id}', fn($id) => 'anda sedang melihat data mahasiswa dengan ID ' . $id);
Route::get('/prod/{kategori}/{merk}', fn($kategori, $merk) => "Kategori Produk: {$kategori}<br>Merk: {$merk}");
Route::get('/salam/{nama?}', fn($nama = 'Pengunjung') => "Halo {$nama}!");

/*
|--------------------------------------------------------------------------
| MAHASISWA
|--------------------------------------------------------------------------
*/

Route::get('/mhsiswa', [MahasiswaController::class, 'index']);
Route::get('/mahasiswa/{nim}', [MahasiswaController::class, 'show']);
Route::get('/data-mahasiswa', [MahasiswaController::class, 'data']);

/*
|--------------------------------------------------------------------------
| TENTANG
|--------------------------------------------------------------------------
*/

Route::get('/tentang-kami', [TentangController::class, 'index']);

/*
|--------------------------------------------------------------------------
| LOGIN
|--------------------------------------------------------------------------
*/

Route::get('/login-buku', [AuthController::class, 'showLoginBuku'])->name('login.buku');
Route::post('/login-buku', [AuthController::class, 'loginBuku']);

Route::get('/login-produk', [AuthController::class, 'showLoginProduk'])->name('login.produk');
Route::post('/login-produk', [AuthController::class, 'loginProduk']);

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'authenticate']);

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| KATALOG BUKU
|--------------------------------------------------------------------------
*/

Route::get('/buku', [BukuController::class, 'index'])
    ->name('buku.index');
Route::get('/buku/detail/{id}', [BukuController::class, 'detail']);
Route::get('/buku/kategori/{genre}', [BukuController::class, 'kategori']);

/*
|--------------------------------------------------------------------------
| PEMINJAMAN
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    Route::get('/peminjaman', [PeminjamanController::class, 'index'])
        ->name('peminjaman.index');

    Route::get('/peminjaman/create', [PeminjamanController::class, 'create'])
        ->name('peminjaman.create');

    Route::post('/peminjaman', [PeminjamanController::class, 'store'])
        ->name('peminjaman.store');

    Route::get('/peminjaman/{id}/edit', [PeminjamanController::class, 'edit'])
        ->name('peminjaman.edit');

    Route::put('/peminjaman/{id}', [PeminjamanController::class, 'update'])
        ->name('peminjaman.update');

    Route::delete('/peminjaman/{id}', [PeminjamanController::class, 'destroy'])
        ->name('peminjaman.destroy');
});

/*
|--------------------------------------------------------------------------
| KHUSUS PUSTAKAWAN
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:pustakawan'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | CRUD BUKU
    |--------------------------------------------------------------------------
    */

    Route::get('/buku/create', [BukuController::class, 'create']);
    Route::get('/buku/pdf', [BukuController::class, 'pdf'])
        ->name('buku.pdf');
    Route::post('/buku/store', [BukuController::class, 'store']);
    Route::get('/buku/{id}/edit', [BukuController::class, 'edit']);
    Route::put('/buku/{id}', [BukuController::class, 'update']);
    Route::delete('/buku/{id}', [BukuController::class, 'destroy']);

    /*
    |--------------------------------------------------------------------------
    | CRUD PRODUK
    |--------------------------------------------------------------------------
    */

    Route::get('/produk/create', [ProdukController::class, 'create'])->name('produk.create');
    Route::post('/produk', [ProdukController::class, 'store'])->name('produk.store');
    Route::get('/produk/{id}/edit', [ProdukController::class, 'edit'])->name('produk.edit');
    Route::put('/produk/{id}', [ProdukController::class, 'update']);
    Route::delete('/produk/{id}', [ProdukController::class, 'destroy']);
});

/*
|--------------------------------------------------------------------------
| PRODUK
|--------------------------------------------------------------------------
*/

Route::get('/produk', [ProdukController::class, 'index'])->name('produk.index');
/*
|--------------------------------------------------------------------------
| DASHBOARD
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');
});
/*
|--------------------------------------------------------------------------
| REGISTER ANGGOTA
|--------------------------------------------------------------------------
*/

Route::get('/register', [AuthController::class, 'showRegister'])
    ->name('register');

Route::post('/register', [AuthController::class, 'register']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
