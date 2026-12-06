<?php

namespace App\Http\Controllers;

use App\Models\ImportBatch;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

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

        return view('riwayat.show', compact(
            'batch',
            'kehadirans'
        ));
    }

    // MENGAKTIFKAN RIWAYAT IMPORT
    public function activate($id)
    {
        $batch = ImportBatch::where('user_id', Auth::id())
            ->findOrFail($id);

        DB::transaction(function () use ($batch) {

            ImportBatch::where('user_id', Auth::id())
                ->where('status', 'aktif')
                ->update(['status' => 'riwayat']);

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

        // Mencegah penghapusan file yang sedang aktif
        if ($batch->status === 'aktif') {
            return redirect()
                ->route('riwayat.index')
                ->with('error', 'File yang sedang digunakan tidak bisa dihapus!');
        }

        DB::transaction(function () use ($batch) {

            // Menghapus seluruh data Excel dalam riwayat
            $batch->kehadirans()->delete();

            // Menghapus riwayat import
            $batch->delete();

        });

        return redirect()
            ->route('riwayat.index')
            ->with('success', 'Riwayat import berhasil dihapus!');
    }
}
