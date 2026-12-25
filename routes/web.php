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
    return redirect()->route('login');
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

        $userId = auth()->id();

        // FILE AKTIF
        $batch = ImportBatch::where('user_id', $userId)
            ->where('status', 'aktif')
            ->latest()
            ->first();

        $kolom = $batch?->kolom_json ?? [];

        if (!is_array($kolom)) {
            $kolom = [];
        }

        // DATA FILE AKTIF
        $dataSemua = $batch
            ? Kehadiran::where('user_id', $userId)
                ->where('import_batch_id', $batch->id)
                ->orderBy('nomor')
                ->get()
            : collect();

        $totalData = $dataSemua->count();

        $totalKolom = count($kolom);

        $totalBatch = ImportBatch::where('user_id', $userId)
            ->count();

        $dataTerbaru = $dataSemua
            ->sortByDesc('id')
            ->take(5)
            ->values();

        // RINGKASAN SEMUA FILE
        $semuaBatch = ImportBatch::where('user_id', $userId)
            ->with('kehadirans')
            ->latest()
            ->get();

        $ringkasanPerFile = [];

        foreach ($semuaBatch as $batchFile) {

            $kolomFile = $batchFile->kolom_json ?? [];

            if (!is_array($kolomFile) || empty($kolomFile)) {
                continue;
            }

            $dataFile = $batchFile->kehadirans;

            if ($dataFile->isEmpty()) {
                continue;
            }

            $ringkasanKolom = [];

            foreach ($kolomFile as $namaKolom) {

                $namaKolomBersih = mb_strtolower(trim($namaKolom));

                if (preg_match(
                    '/^(no|no\.|nomor|no urut|nomor urut|nomor data)$/u',
                    $namaKolomBersih
                )) {
                    continue;
                }

                $jumlahTerisi = 0;
                $kelompok = [];

                foreach ($dataFile as $baris) {

                    $dataExcel = $baris->data_json;

                    if (!is_array($dataExcel)) {
                        continue;
                    }

                    $nilai = $dataExcel[$namaKolom] ?? null;

                    if (is_array($nilai) || is_object($nilai)) {
                        $nilai = json_encode(
                            $nilai,
                            JSON_UNESCAPED_UNICODE
                        );
                    }

                    $nilai = trim((string) ($nilai ?? ''));

                    if ($nilai === '') {
                        continue;
                    }

                    $jumlahTerisi++;

                    $kelompok[$nilai] = ($kelompok[$nilai] ?? 0) + 1;
                }

                arsort($kelompok);

                $ringkasanKolom[] = [
                    'kolom' => $namaKolom,
                    'total_data' => $jumlahTerisi,
                    'total_kategori' => count($kelompok),
                ];
            }

            $ringkasanPerFile[] = [
                'batch' => $batchFile,
                'total_data' => $dataFile->count(),
                'total_kolom' => count($kolomFile),
                'ringkasan' => $ringkasanKolom,
            ];
        }

        return view('dashboard', compact(
            'batch',
            'kolom',
            'totalData',
            'totalKolom',
            'totalBatch',
            'dataTerbaru',
            'ringkasanPerFile'
        ));

    })->name('dashboard');


    // DETAIL FILE DAN DETAIL KATEGORI
    Route::get('/dashboard/detail-kategori', function () {

        $userId = auth()->id();

        $batchId = request('batch_id');
        $namaKolom = request('kolom');

        $batch = ImportBatch::where('user_id', $userId)
            ->findOrFail($batchId);

        $kolom = $batch->kolom_json ?? [];

        abort_unless(is_array($kolom), 404);

        $dataSemua = Kehadiran::where('user_id', $userId)
            ->where('import_batch_id', $batch->id)
            ->orderBy('nomor')
            ->get();

        // BELUM MEMILIH KOLOM:
        // TAMPILKAN RINGKASAN SETIAP KOLOM
        if (!$namaKolom) {

            $ringkasan = [];

            foreach ($kolom as $nama) {

                $namaBersih = mb_strtolower(trim($nama));

                if (preg_match(
                    '/^(no|no\.|nomor|no urut|nomor urut|nomor data)$/u',
                    $namaBersih
                )) {
                    continue;
                }

                $jumlahTerisi = 0;
                $kelompok = [];

                foreach ($dataSemua as $baris) {

                    $dataExcel = $baris->data_json;

                    if (!is_array($dataExcel)) {
                        continue;
                    }

                    $nilai = $dataExcel[$nama] ?? null;

                    if (is_array($nilai) || is_object($nilai)) {
                        $nilai = json_encode(
                            $nilai,
                            JSON_UNESCAPED_UNICODE
                        );
                    }

                    $nilai = trim((string) ($nilai ?? ''));

                    if ($nilai === '') {
                        continue;
                    }

                    $jumlahTerisi++;

                    $kelompok[$nilai] = ($kelompok[$nilai] ?? 0) + 1;
                }

                arsort($kelompok);

                $ringkasan[] = [
                    'kolom' => $nama,
                    'total_data' => $jumlahTerisi,
                    'total_kategori' => count($kelompok),
                ];
            }

            return view('detail-kategori', [
                'batch' => $batch,
                'ringkasan' => $ringkasan,
                'namaKolom' => null,
                'kategori' => [],
                'totalData' => 0,
                'totalKategori' => 0,
            ]);
        }

        // SUDAH MEMILIH KOLOM:
        // TAMPILKAN RINCIAN NILAI KATEGORI
        abort_unless(in_array($namaKolom, $kolom, true), 404);

        $kategori = [];

        foreach ($dataSemua as $baris) {

            $dataExcel = $baris->data_json;

            if (!is_array($dataExcel)) {
                continue;
            }

            $nilai = $dataExcel[$namaKolom] ?? null;

            if (is_array($nilai) || is_object($nilai)) {
                $nilai = json_encode(
                    $nilai,
                    JSON_UNESCAPED_UNICODE
                );
            }

            $nilai = trim((string) ($nilai ?? ''));

            if ($nilai === '') {
                continue;
            }

            $kategori[$nilai] = ($kategori[$nilai] ?? 0) + 1;
        }

        arsort($kategori);

        $totalData = array_sum($kategori);
        $totalKategori = count($kategori);

        return view('detail-kategori', compact(
            'batch',
            'namaKolom',
            'kategori',
            'totalData',
            'totalKategori'
        ));

    })->name('dashboard.kategori');


    // DATA BERDASARKAN NILAI KATEGORI
    Route::get('/dashboard/data-kategori', function () {

        $userId = auth()->id();

        $batchId = request('batch_id');
        $namaKolom = request('kolom');
        $nilaiKategori = request('nilai');

        $batch = ImportBatch::where('user_id', $userId)
            ->findOrFail($batchId);

        $kolom = $batch->kolom_json ?? [];

        abort_unless(
            is_array($kolom) &&
            in_array($namaKolom, $kolom, true),
            404
        );

        $dataSemua = Kehadiran::where('user_id', $userId)
            ->where('import_batch_id', $batch->id)
            ->orderBy('nomor')
            ->get();

        $dataPegawai = $dataSemua
            ->filter(function ($baris) use (
                $namaKolom,
                $nilaiKategori
            ) {

                $dataExcel = $baris->data_json;

                if (!is_array($dataExcel)) {
                    return false;
                }

                $nilai = $dataExcel[$namaKolom] ?? null;

                if (is_array($nilai) || is_object($nilai)) {
                    $nilai = json_encode(
                        $nilai,
                        JSON_UNESCAPED_UNICODE
                    );
                }

                return trim((string) ($nilai ?? '')) === $nilaiKategori;

            })
            ->values();

        return view('data-kategori', compact(
            'batch',
            'kolom',
            'namaKolom',
            'nilaiKategori',
            'dataPegawai'
        ));

    })->name('dashboard.data-kategori');


    // DATA EXCEL
    Route::get('/data-excel', [KehadiranController::class, 'index'])
        ->name('kehadiran.index');


    // IMPORT EXCEL
    Route::post('/import-excel', [ImportExcelController::class, 'import'])
        ->name('excel.import');


    // RIWAYAT IMPORT
    Route::get('/riwayat-import', [ImportHistoryController::class, 'index'])
        ->name('riwayat.index');


    // REKAP SEMUA DATA SEKOLAH
    Route::get('/riwayat-import/rekap-semua', [ImportHistoryController::class, 'exportSemuaExcel'])
        ->name('riwayat.rekap.semua');


    // DETAIL RIWAYAT IMPORT
    Route::get('/riwayat-import/{id}', [ImportHistoryController::class, 'show'])
        ->name('riwayat.show');


    // REKAP EXCEL SATU RIWAYAT
    Route::get('/riwayat-import/{id}/rekap-excel', [ImportHistoryController::class, 'exportExcel'])
        ->name('riwayat.rekap.excel');


    // HALAMAN PILIH KOLOM CETAK
    Route::get('/riwayat-import/{id}/cetak', [ImportHistoryController::class, 'print'])
        ->name('riwayat.print');


    // PROSES CETAK DATA
    Route::get('/riwayat-import/{id}/cetak/data', [ImportHistoryController::class, 'printData'])
        ->name('riwayat.print.data');


    // AKTIFKAN DATA DARI RIWAYAT
    Route::post('/riwayat-import/{id}/aktifkan', [ImportHistoryController::class, 'activate'])
        ->name('riwayat.activate');


    // HAPUS RIWAYAT
    Route::delete('/riwayat-import/{id}', [ImportHistoryController::class, 'destroy'])
        ->name('riwayat.destroy');


    // LOGOUT
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

});
