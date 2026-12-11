
<?php

use App\Http\Controllers\Admin\MasterDataController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Pelanggaran\PelanggaranController;
use App\Http\Controllers\PerkembanganSikapController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Publik\TataTertibController;
use Illuminate\Support\Facades\Route;

// Halaman Beranda
Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : view('beranda');
})->name('home');

// Halaman Publik
Route::get('/tata-tertib', [TataTertibController::class, 'index'])->name('tata-tertib.index');

// Autentikasi Pengguna
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store']);
    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store']);
});

// Route Pengguna yang Sudah Login
Route::middleware('auth')->group(function () {

    // Logout dan Dashboard
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profil Pengguna
    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profil', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profil/foto', [ProfileController::class, 'updatePhoto'])->name('profile.photo.update');
    Route::put('/profil/kata-sandi', [ProfileController::class, 'updatePassword'])->name('profile.password.update');

    // Pelanggaran
    Route::get('/pelanggaran', [PelanggaranController::class, 'index'])->name('pelanggaran.index');

    // export
    Route::get('/pelanggaran/export/excel', [PelanggaranController::class, 'exportExcel'])
        ->name('pelanggaran.export.excel');
    Route::get('/pelanggaran/export/pdf', [PelanggaranController::class, 'exportPdf'])
        ->name('pelanggaran.export.pdf');
    Route::get('/pelanggaran/cari-siswa', [PelanggaranController::class, 'cariSiswa'])->name('pelanggaran.cari-siswa');
    Route::get('/pelanggaran/create', [PelanggaranController::class, 'create'])->name('pelanggaran.create');
    Route::post('/pelanggaran', [PelanggaranController::class, 'store'])->name('pelanggaran.store');
    Route::get('/pelanggaran/{pelanggaran}/bukti/{bukti}', [PelanggaranController::class, 'unduhBukti'])->name('pelanggaran.bukti');
    Route::post('/pelanggaran/{pelanggaran}/verifikasi', [PelanggaranController::class, 'verifikasi'])->name('pelanggaran.verifikasi');
    Route::get('/pelanggaran/{pelanggaran}', [PelanggaranController::class, 'show'])->name('pelanggaran.show');

    // Master Data Admin
    // menjalankan pemeriksaan akses.
    Route::middleware('can:manage-master-data')
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {

            $pattern = 'pengguna|siswa|guru|kelas|tata_tertib|jenis_pelanggaran';

            Route::get('master/{jenis}', [MasterDataController::class, 'index'])
                ->name('master.index')
                ->where('jenis', $pattern);

            Route::get('master/{jenis}/create', [MasterDataController::class, 'create'])
                ->name('master.create')
                ->where('jenis', $pattern);

            Route::post('master/{jenis}', [MasterDataController::class, 'store'])
                ->name('master.store')
                ->where('jenis', $pattern);

            Route::get('master/{jenis}/{master}', [MasterDataController::class, 'show'])
                ->name('master.show')
                ->where('jenis', $pattern);

            Route::get('master/{jenis}/{master}/edit', [MasterDataController::class, 'edit'])
                ->name('master.edit');

            Route::put('master/{jenis}/{master}', [MasterDataController::class, 'update'])
                ->name('master.update');

            Route::delete('master/{jenis}/{master}', [MasterDataController::class, 'destroy'])
                ->name('master.destroy');
        });

    // Perkembangan Sikap
    Route::middleware('can:manage_perkembangan_sikap')
        ->prefix('perkembangan-sikap')
        ->name('perkembangan-sikap.')
        ->group(function () {

            Route::get('/', [PerkembanganSikapController::class, 'index'])
                ->name('index');

            Route::get('/create', [PerkembanganSikapController::class, 'create'])
                ->name('create');

            Route::post('/', [PerkembanganSikapController::class, 'store'])
                ->name('store');

            Route::get('/{perkembanganSikap}', [PerkembanganSikapController::class, 'show'])
                ->name('show');

            Route::get('/{perkembanganSikap}/edit', [PerkembanganSikapController::class, 'edit'])
                ->name('edit');

            Route::put('/{perkembanganSikap}', [PerkembanganSikapController::class, 'update'])
                ->name('update');

            Route::delete('/{perkembanganSikap}', [PerkembanganSikapController::class, 'destroy'])
                ->name('destroy');
        });
});
