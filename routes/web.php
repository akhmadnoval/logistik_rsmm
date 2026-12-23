<?php

use App\Http\Controllers\AuthController;
use App\Livewire\Admin\AsetAspak;
use App\Livewire\Admin\BarangMasuk;
use App\Livewire\Admin\Dashboard;
use App\Livewire\Admin\KapasitasUnit;
use App\Livewire\Admin\KonfigurasiWhatsapp;
use App\Livewire\Admin\LaporanMutasi;
use App\Livewire\Admin\ManajemenAkun;
use App\Livewire\Admin\MasterBarang;
use App\Livewire\Admin\MasterUnit;
use App\Livewire\Admin\StockOpname;
use App\Livewire\Gudang\LiveQueue;
use App\Livewire\Gudang\LogbookSerahTerima;
use App\Livewire\Gudang\PeminjamanAlat;
use App\Livewire\Gudang\PengeluaranDarurat;
use App\Livewire\Gudang\ReturBarang;
use App\Livewire\Ruangan\FormPengajuan;
use App\Livewire\Ruangan\RiwayatTiket;
use App\Livewire\Ruangan\StatusStokAlat;
use App\Livewire\Ruangan\TrackingTiket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

// ─── Public: Login ───
Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// ─── Public: Portal Ruangan Login (1 QR untuk Semua Unit) ───
Route::get('/portal-ruangan', [AuthController::class, 'showPortalLogin'])->name('ruangan.portal.login');
Route::post('/portal-ruangan', [AuthController::class, 'portalLogin'])->name('ruangan.portal.login.submit');
Route::post('/portal-ruangan/logout', [AuthController::class, 'portalLogout'])->name('ruangan.portal.logout');

// ─── Portal Ruangan (Zero-Login via QR Token / Redirected from Unit Login) ───
Route::prefix('r/{token}')->middleware('qr_token')->group(function () {
    Route::get('/', FormPengajuan::class)->name('ruangan.form');
    Route::get('/stok-alat', StatusStokAlat::class)->name('ruangan.stok-alat');
    Route::get('/tracking/{ticketNo}', TrackingTiket::class)->name('ruangan.tracking');
    Route::get('/riwayat', RiwayatTiket::class)->name('ruangan.riwayat');
});

// ─── Dashboard Gudang ───
Route::prefix('gudang')->middleware(['auth', 'role:gudang,super_admin,admin'])->group(function () {
    Route::get('/', LiveQueue::class)->name('gudang.queue');
    Route::get('/peminjaman-alat', PeminjamanAlat::class)->name('gudang.peminjaman');
    Route::get('/pengeluaran-darurat', PengeluaranDarurat::class)->name('gudang.walk-in');
    Route::get('/retur', ReturBarang::class)->name('gudang.retur');
    Route::get('/logbook', LogbookSerahTerima::class)->name('gudang.logbook');
});

// ─── Admin & Pengelolaan Logistik ───
Route::prefix('admin')->middleware(['auth', 'role:super_admin,admin,gudang'])->group(function () {
    Route::get('/', Dashboard::class)->name('admin.dashboard');
    Route::get('/units', MasterUnit::class)->name('admin.units');
    Route::get('/items', MasterBarang::class)->name('admin.items');
    Route::get('/kapasitas-unit', KapasitasUnit::class)->name('admin.kapasitas-unit');
    Route::get('/barang-masuk', BarangMasuk::class)->name('admin.barang-masuk');
    Route::get('/stock-opname', StockOpname::class)->name('admin.stock-opname');
    Route::get('/aset-aspak', AsetAspak::class)->name('admin.aset-aspak');
    Route::get('/whatsapp', KonfigurasiWhatsapp::class)->name('admin.whatsapp');
    Route::get('/laporan', LaporanMutasi::class)->name('admin.laporan');
    Route::get('/akun', ManajemenAkun::class)->name('admin.akun');
});

// ─── Single Portal QR Code Generator (1 QR untuk Semua Unit) ───
Route::get('/admin/portal-qr', function () {
    $url = route('ruangan.portal.login');

    return response(
        QrCode::format('svg')->size(360)->margin(2)->generate($url)
    )->header('Content-Type', 'image/svg+xml');
})->middleware(['auth'])->name('admin.portal.qr');

// ─── Redirect root to login or appropriate dashboard ───
Route::get('/', function (Request $request) {
    if (auth()->check()) {
        $user = auth()->user();

        if ($user->isUnit()) {
            auth()->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login');
        }

        return $user->isSuperAdmin() || $user->role === 'admin'
            ? redirect()->route('admin.dashboard')
            : redirect()->route('gudang.queue');
    }

    return redirect()->route('login');
})->name('home');
