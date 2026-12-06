<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kehadiran;
use App\Models\ImportBatch;

class KehadiranController extends Controller
{
    public function index(Request $request)
    {
        // Mengambil file Excel yang sedang aktif
        $batch = ImportBatch::where('user_id', auth()->id())
            ->where('status', 'aktif')
            ->latest()
            ->first();

        // Mengambil nama kolom Excel
        $kolom = $batch?->kolom_json ?? [];

        // Mengambil data Excel
        $kehadirans = Kehadiran::where('user_id', auth()->id())
            ->where('import_batch_id', $batch?->id ?? 0)

            // Pencarian seluruh kolom Excel
            ->when($request->filled('cari'), function ($query) use ($request) {
                $cari = '%' . $request->cari . '%';

                $query->whereRaw(
                    "EXISTS (
                        SELECT 1
                        FROM json_each(kehadirans.data_json)
                        WHERE CAST(json_each.value AS TEXT) LIKE ?
                    )",
                    [$cari]
                );
            })

            ->orderBy('nomor', 'asc')
            ->paginate(10)
            ->withQueryString();

        return view('kehadiran.index', compact(
            'kehadirans',
            'batch',
            'kolom'
        ));
    }
}
