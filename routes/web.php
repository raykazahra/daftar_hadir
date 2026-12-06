<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\KehadiranController;
use App\Http\Controllers\ImportExcelController;
use App\Http\Controllers\ImportHistoryController;
use App\Models\Kehadiran;
use App\Models\ImportBatch;

// HALAMAN UTAMA
Route::get('/', function () {
    return redirect('/login');
});

// LOGIN DAN REGISTER
Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'login'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'prosesLogin']);

    Route::get('/register', [AuthController::class, 'register'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'prosesRegister']);

});

// HALAMAN SETELAH LOGIN
Route::middleware('auth')->group(function () {

    // DASHBOARD
    Route::get('/dashboard', function () {

        // Mengambil file Excel aktif milik pengguna
        $batch = ImportBatch::where('user_id', auth()->id())
            ->where('status', 'aktif')
            ->latest()
            ->first();

        // Mengambil nama kolom Excel
        $kolom = $batch?->kolom_json ?? [];

        // Mengambil seluruh data dari Excel aktif
        $dataSemua = Kehadiran::where('user_id', auth()->id())
            ->where('import_batch_id', $batch?->id ?? 0)
            ->get();

        // Total seluruh data pegawai
        $totalPegawai = $dataSemua->count();

        // Normalisasi nama kolom
        $normalisasi = function ($nama) {
            return strtolower(
                preg_replace('/[^a-zA-Z0-9]/', '', $nama)
            );
        };

        // Mencari kolom kecamatan
        $kolomKecamatan = collect($kolom)->first(function ($nama) use ($normalisasi) {
            return in_array($normalisasi($nama), [
                'kecamatan',
                'wilayah'
            ]);
        });

        // Mencari kolom kehadiran
        $kolomKehadiran = collect($kolom)->first(function ($nama) use ($normalisasi) {
            return in_array($normalisasi($nama), [
                'hadirizin',
                'kehadiran',
                'keterangan',
                'statuskehadiran'
            ]);
        });

        // Total hadir dan izin
        $totalHadir = null;
        $totalIzin = null;

        if ($kolomKehadiran) {

            $totalHadir = $dataSemua->filter(function ($data) use ($kolomKehadiran) {

                $nilai = strtolower(trim(
                    (string) ($data->data_json[$kolomKehadiran] ?? '')
                ));

                return $nilai === 'hadir';

            })->count();

            $totalIzin = $dataSemua->filter(function ($data) use ($kolomKehadiran) {

                $nilai = strtolower(trim(
                    (string) ($data->data_json[$kolomKehadiran] ?? '')
                ));

                return $nilai === 'izin';

            })->count();
        }

        // Total kecamatan berbeda
        $totalKecamatan = null;

        if ($kolomKecamatan) {

            $totalKecamatan = $dataSemua
                ->map(function ($data) use ($kolomKecamatan) {

                    return trim(
                        (string) ($data->data_json[$kolomKecamatan] ?? '')
                    );

                })
                ->filter()
                ->unique()
                ->count();
        }

        // Lima data terbaru
        $dataTerbaru = $dataSemua
            ->sortByDesc('id')
            ->take(5)
            ->values();

        return view('dashboard', compact(
            'batch',
            'kolom',
            'totalPegawai',
            'totalHadir',
            'totalIzin',
            'totalKecamatan',
            'dataTerbaru'
        ));

    })->name('dashboard');


    // DATA EXCEL
    Route::get('/data-excel', [KehadiranController::class, 'index'])
        ->name('kehadiran.index');


    // IMPORT EXCEL
    Route::post('/import-excel', [ImportExcelController::class, 'import'])
        ->name('excel.import');


    // RIWAYAT IMPORT
    Route::get('/riwayat-import', [ImportHistoryController::class, 'index'])
        ->name('riwayat.index');


    // DETAIL RIWAYAT IMPORT
    Route::get('/riwayat-import/{id}', [ImportHistoryController::class, 'show'])
        ->name('riwayat.show');


    // AKTIFKAN DATA DARI RIWAYAT IMPORT
    Route::post('/riwayat-import/{id}/aktifkan', [ImportHistoryController::class, 'activate'])
        ->name('riwayat.activate');


    // HAPUS RIWAYAT IMPORT
    Route::delete('/riwayat-import/{id}', [ImportHistoryController::class, 'destroy'])
        ->name('riwayat.destroy');


    // LOGOUT
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

});
