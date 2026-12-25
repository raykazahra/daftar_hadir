<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\Export;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class SemuaDataSekolahExport implements Export, WithMultipleSheets
{
    protected Collection $batches;

    public function __construct(Collection $batches)
    {
        $this->batches = $batches;
    }

    public function sheets(): array
    {
        $sheets = [];
        $namaTerpakai = [];

        foreach ($this->batches as $batch) {

            $namaSheet = pathinfo(
                $batch->nama_file,
                PATHINFO_FILENAME
            );

            // Hapus karakter yang tidak diperbolehkan Excel.
            $namaSheet = preg_replace(
                '/[\\\\\/?*\[\]:]/u',
                '_',
                $namaSheet
            );

            // Hapus karakter kontrol.
            $namaSheet = preg_replace(
                '/[\x00-\x1F]/u',
                '',
                $namaSheet
            );

            $namaSheet = trim($namaSheet, " '");

            if ($namaSheet === '') {
                $namaSheet = 'Data Sekolah';
            }

            // Maksimal 31 karakter.
            $namaSheet = mb_substr($namaSheet, 0, 31);

            // Pastikan nama setiap sheet berbeda.
            $namaAsli = $namaSheet;
            $nomor = 1;

            while (in_array(
                mb_strtolower($namaSheet),
                $namaTerpakai,
                true
            )) {
                $akhiran = '_' . $nomor;
                $batas = 31 - mb_strlen($akhiran);

                $namaSheet = mb_substr(
                    $namaAsli,
                    0,
                    $batas
                ) . $akhiran;

                $nomor++;
            }

            $namaTerpakai[] = mb_strtolower($namaSheet);

            $sheets[] = new RekapExcelExport(
                $batch,
                $namaSheet
            );
        }

        return $sheets;
    }
}
