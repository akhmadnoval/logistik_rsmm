<?php

use App\Http\Controllers\AuthController;
use App\Livewire\Admin\AsetAspak;
use App\Livewire\Admin\BarangMasuk;
use App\Livewire\Admin\Dashboard;
use App\Livewire\Admin\KonfigurasiWhatsapp;
use App\Livewire\Admin\LaporanMutasi;
use App\Livewire\Admin\ManajemenAkun;
use App\Livewire\Admin\MasterBarang;
use App\Livewire\Admin\MasterUnit;
use App\Livewire\Admin\StockOpname;
use App\Livewire\Gudang\LiveQueue;
use App\Livewire\Gudang\LogbookSerahTerima;
use App\Livewire\Gudang\PengeluaranDarurat;
use App\Livewire\Gudang\ReturBarang;
use App\Livewire\Ruangan\FormPengajuan;
use App\Livewire\Ruangan\RiwayatTiket;
use App\Livewire\Ruangan\TrackingTiket;
use App\Models\Unit;
use Illuminate\Support\Facades\Route;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

// ─── Public: Login ───
Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// ─── Portal Ruangan (Zero-Login via QR Token) ───
Route::prefix('r/{token}')->middleware('qr_token')->group(function () {
    Route::get('/', FormPengajuan::class)->name('ruangan.form');
    Route::get('/tracking/{ticketNo}', TrackingTiket::class)->name('ruangan.tracking');
    Route::get('/riwayat', RiwayatTiket::class)->name('ruangan.riwayat');
});

// ─── Dashboard Gudang ───
Route::prefix('gudang')->middleware(['auth', 'role:gudang,super_admin'])->group(function () {
    Route::get('/', LiveQueue::class)->name('gudang.queue');
    Route::get('/pengeluaran-darurat', PengeluaranDarurat::class)->name('gudang.walk-in');
    Route::get('/retur', ReturBarang::class)->name('gudang.retur');
    Route::get('/logbook', LogbookSerahTerima::class)->name('gudang.logbook');
});

// ─── Admin & Pengelolaan Logistik ───
Route::prefix('admin')->middleware(['auth', 'role:super_admin,gudang'])->group(function () {
    Route::get('/', Dashboard::class)->name('admin.dashboard');
    Route::get('/units', MasterUnit::class)->name('admin.units');
    Route::get('/items', MasterBarang::class)->name('admin.items');
    Route::get('/barang-masuk', BarangMasuk::class)->name('admin.barang-masuk');
    Route::get('/stock-opname', StockOpname::class)->name('admin.stock-opname');
    Route::get('/aset-aspak', AsetAspak::class)->name('admin.aset-aspak');
    Route::get('/whatsapp', KonfigurasiWhatsapp::class)->name('admin.whatsapp');
    Route::get('/laporan', LaporanMutasi::class)->name('admin.laporan');
    Route::get('/akun', ManajemenAkun::class)->name('admin.akun');
});

// ─── QR Code Generator (returns SVG image) ───
Route::get('/admin/units/{unit}/qr', function (Unit $unit) {
    $url = route('ruangan.form', ['token' => $unit->qr_token]);

    return response(
        QrCode::format('svg')->size(300)->margin(2)->generate($url)
    )->header('Content-Type', 'image/svg+xml');
})->middleware(['auth'])->name('admin.unit.qr');

// ─── Redirect root to login or appropriate dashboard ───
Route::get('/', function () {
    if (auth()->check()) {
        return auth()->user()->isSuperAdmin()
            ? redirect()->route('admin.dashboard')
            : redirect()->route('gudang.queue');
    }

    return redirect()->route('login');
})->name('home');
