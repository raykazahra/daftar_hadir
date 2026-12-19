<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\ImportBatch;
use App\Imports\KehadiranImport;
use Throwable;

class ImportExcelController extends Controller
{
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls|max:51200',
        ]);

        try {
            DB::transaction(function () use ($request) {

                $userId = Auth::id();

                // Membuat batch baru.
                $batch = ImportBatch::create([
                    'user_id' => $userId,
                    'nama_file' => $request->file('file')
                        ->getClientOriginalName(),
                    'jumlah_data' => 0,
                    'status' => 'riwayat',
                    'kolom_json' => null,
                ]);

                // Membaca seluruh data Excel.
                Excel::import(
                    new KehadiranImport($batch),
                    $request->file('file')
                );

                // Memperbarui informasi batch.
                $batch->refresh();

                $jumlahData = $batch->kehadirans()->count();

                if (
                    $jumlahData === 0 ||
                    empty($batch->kolom_json)
                ) {
                    throw new \RuntimeException(
                        'Tidak ada data Excel yang berhasil dibaca.'
                    );
                }

                // Menyimpan jumlah data dan mengaktifkan batch baru.
                $batch->update([
                    'jumlah_data' => $jumlahData,
                    'status' => 'aktif',
                ]);

                // Mengubah batch aktif sebelumnya menjadi riwayat.
                ImportBatch::where('user_id', $userId)
                    ->where('status', 'aktif')
                    ->where('id', '!=', $batch->id)
                    ->update([
                        'status' => 'riwayat',
                    ]);
            });

            return redirect()
                ->route('kehadiran.index')
                ->with('success', 'Excel berhasil diimpor!');

        } catch (Throwable $e) {

            Log::error('Import Excel gagal', [
                'user_id' => Auth::id(),
                'error' => $e->getMessage(),
            ]);

            return redirect()
                ->route('kehadiran.index')
                ->with(
                    'error',
                    'Import gagal. Periksa format dan isi file Excel, kemudian coba kembali.'
                );
        }
    }
}
