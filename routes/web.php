use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KRSController;
use App\Http\Controllers\KHSController;
use App\Http\Controllers\BebasTeoriController;
use App\Http\Controllers\LaporanKehadiranController;
use App\Http\Controllers\DaftarYudisiumController;
use App\Http\Controllers\ELayananController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('krs', KRSController::class);
    Route::resource('khs', KHSController::class);

    Route::get('/dhs/idn', fn() => view('dhs.idn'))->name('dhs.idn');
    Route::get('/dhs/eng', fn() => view('dhs.eng'))->name('dhs.eng');

    // ✅ pakai resource saja (hapus yang GET manual)
    Route::resource('bebas-teori', BebasTeoriController::class);

    // ✅ gunakan controller yang benar
    Route::resource('daftar-yudisium', DaftarYudisiumController::class);

    Route::resource('laporan-kehadiran', LaporanKehadiranController::class);
    Route::resource('e-layanan', ELayananController::class);
});

require __DIR__.'/auth.php';