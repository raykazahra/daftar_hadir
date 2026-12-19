<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kehadiran;
use App\Models\ImportBatch;

class KehadiranController extends Controller
{
    public function index(Request $request)
    {
        // Mengambil batch Excel aktif milik pengguna.
        $batch = ImportBatch::where('user_id', auth()->id())
            ->where('status', 'aktif')
            ->latest()
            ->first();

        // Mengambil struktur kolom dari hasil import.
        $kolom = $batch?->kolom_json ?? [];

        if (!is_array($kolom)) {
            $kolom = [];
        }

        // Kata pencarian.
        $cari = trim($request->input('cari', ''));

        // Mengambil data hanya dari batch aktif.
        $query = Kehadiran::query()
            ->where('user_id', auth()->id())
            ->where('import_batch_id', $batch?->id ?? 0);

        // Pencarian seluruh isi JSON tanpa nama kolom khusus.
        if ($cari !== '') {
            $query->whereRaw(
                'CAST(data_json AS TEXT) LIKE ? COLLATE NOCASE',
                ['%' . $cari . '%']
            );
        }

        // Urutan dan pagination.
        $kehadirans = $query
            ->orderBy('nomor', 'asc')
            ->paginate(10)
            ->withQueryString();

        return view('kehadiran.index', compact(
            'kehadirans',
            'batch',
            'kolom',
            'cari'
        ));
    }
}
