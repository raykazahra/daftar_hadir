<?php

namespace App\Http\Controllers;

use App\Models\ImportBatch;
use App\Exports\RekapExcelExport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class ImportHistoryController extends Controller
{
    // MENAMPILKAN RIWAYAT IMPORT
    public function index()
    {
        $riwayats = ImportBatch::where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('riwayat.index', compact('riwayats'));
    }

    // MENAMPILKAN DETAIL RIWAYAT
    public function show($id)
    {
        $batch = ImportBatch::where('user_id', Auth::id())
            ->findOrFail($id);

        $kehadirans = $batch->kehadirans()
            ->orderBy('nomor', 'asc')
            ->paginate(10);

        $kolom = $batch->kolom_json ?? [];

        if (!is_array($kolom)) {
            $kolom = [];
        }

        return view('riwayat.show', compact(
            'batch',
            'kehadirans',
            'kolom'
        ));
    }

    // MENGUNDUH REKAP EXCEL DARI RIWAYAT YANG DIPILIH
    public function exportExcel($id)
    {
        $batch = ImportBatch::where('user_id', Auth::id())
            ->findOrFail($id);

        $kolom = $batch->kolom_json ?? [];

        if (
            !is_array($kolom) ||
            empty($kolom) ||
            $batch->kehadirans()->count() === 0
        ) {
            return redirect()
                ->route('riwayat.show', $id)
                ->with('error', 'Data riwayat belum tersedia untuk direkap!');
        }

        $namaFile = pathinfo(
            $batch->nama_file,
            PATHINFO_FILENAME
        );

        $namaFile = preg_replace(
            '/[^A-Za-z0-9_-]/',
            '_',
            $namaFile
        );

        return Excel::download(
            new RekapExcelExport($batch),
            'Rekap_' . $namaFile . '.xlsx'
        );
    }

    // MENAMPILKAN PILIHAN KOLOM CETAK
    public function print($id)
    {
        $batch = ImportBatch::where('user_id', Auth::id())
            ->findOrFail($id);

        $kolom = $batch->kolom_json ?? [];

        if (!is_array($kolom)) {
            $kolom = [];
        }

        return view('riwayat.pilih-cetak', compact(
            'batch',
            'kolom'
        ));
    }

    // MENCETAK SELURUH DATA BERDASARKAN KOLOM PILIHAN
    public function printData(Request $request, $id)
    {
        $batch = ImportBatch::where('user_id', Auth::id())
            ->findOrFail($id);

        $semuaKolom = $batch->kolom_json ?? [];

        if (!is_array($semuaKolom)) {
            $semuaKolom = [];
        }

        $kolomDipilih = $request->input('kolom', []);

        if (!is_array($kolomDipilih)) {
            $kolomDipilih = [];
        }

        $kolom = array_values(array_intersect(
            $semuaKolom,
            $kolomDipilih
        ));

        if (empty($kolom)) {
            return redirect()
                ->route('riwayat.print', $id)
                ->with('error', 'Pilih minimal satu kolom untuk dicetak!');
        }

        $kehadirans = $batch->kehadirans()
            ->orderBy('nomor', 'asc')
            ->get();

        return view('riwayat.cetak', compact(
            'batch',
            'kolom',
            'kehadirans'
        ));
    }

    // MENGAKTIFKAN RIWAYAT IMPORT
    public function activate($id)
    {
        $batch = ImportBatch::where('user_id', Auth::id())
            ->findOrFail($id);

        if (
            $batch->kehadirans()->count() === 0 ||
            !is_array($batch->kolom_json) ||
            empty($batch->kolom_json)
        ) {
            return redirect()
                ->route('riwayat.index')
                ->with('error', 'Data Excel tidak valid dan tidak dapat diaktifkan!');
        }

        DB::transaction(function () use ($batch) {

            ImportBatch::where('user_id', Auth::id())
                ->where('status', 'aktif')
                ->where('id', '!=', $batch->id)
                ->update([
                    'status' => 'riwayat'
                ]);

            $batch->update([
                'status' => 'aktif'
            ]);
        });

        return redirect()
            ->route('riwayat.index')
            ->with('success', 'Data berhasil diaktifkan!');
    }

    // MENGHAPUS RIWAYAT IMPORT
    public function destroy($id)
    {
        $batch = ImportBatch::where('user_id', Auth::id())
            ->findOrFail($id);

        if ($batch->status === 'aktif') {
            return redirect()
                ->route('riwayat.index')
                ->with('error', 'File yang sedang digunakan tidak bisa dihapus!');
        }

        DB::transaction(function () use ($batch) {

            $batch->kehadirans()->delete();

            $batch->delete();
        });

        return redirect()
            ->route('riwayat.index')
            ->with('success', 'Riwayat import berhasil dihapus!');
    }
}
