<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\ImportBatch;
use App\Imports\KehadiranImport;
use Throwable;

class ImportExcelController extends Controller
{
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls|max:5120',
        ]);

        try {

            DB::transaction(function () use ($request) {

                $userId = Auth::id();

                // Mengubah import aktif sebelumnya menjadi riwayat
                ImportBatch::where('user_id', $userId)
                    ->where('status', 'aktif')
                    ->update([
                        'status' => 'riwayat',
                    ]);

                // Membuat batch import baru
                $batch = ImportBatch::create([
                    'user_id' => $userId,
                    'nama_file' => $request->file('file')
                        ->getClientOriginalName(),
                    'jumlah_data' => 0,
                    'status' => 'aktif',
                    'kolom_json' => null,
                ]);

                // Membaca seluruh kolom Excel secara dinamis
                Excel::import(
                    new KehadiranImport($batch),
                    $request->file('file')
                );

                // Menghitung data yang berhasil disimpan
                $jumlahData = $batch->kehadirans()->count();

                // Memastikan data dan struktur kolom berhasil dibaca
                $batch->refresh();

                if ($jumlahData === 0 || empty($batch->kolom_json)) {
                    throw new \RuntimeException(
                        'Tidak ada data atau kolom Excel yang berhasil dibaca.'
                    );
                }

                // Menyimpan jumlah data import
                $batch->update([
                    'jumlah_data' => $jumlahData,
                ]);

            });

            return redirect()
                ->route('kehadiran.index')
                ->with('success', 'Excel berhasil diimpor!');

        } catch (Throwable $e) {

            return redirect()
                ->route('kehadiran.index')
                ->with('error', 'Import gagal: ' . $e->getMessage());

        }
    }
}
