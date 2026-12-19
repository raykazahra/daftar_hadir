<?php

namespace App\Imports;

use App\Models\ImportBatch;
use Illuminate\Database\Eloquent\Model;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Imports\HeadingRowFormatter;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;

class KehadiranImport implements ToModel, WithHeadingRow
{
    private int $nomor = 0;

    public function __construct(private ImportBatch $batch)
    {
        HeadingRowFormatter::default('none');
    }

    // Menentukan baris header berdasarkan nama file
    public function headingRow(): int
    {
        $namaFile = strtolower($this->batch->nama_file);

        if (str_contains($namaFile, 'template_data_kehadiran_pegawai')) {
            return 3;
        }

        return 1;
    }

    private function normalisasi(string $nama): string
    {
        return strtolower(
            preg_replace('/[^a-zA-Z0-9]/', '', $nama)
        );
    }

    private function cariKolom(array $row, array $pilihan)
    {
        foreach ($row as $header => $value) {
            $headerNormal = $this->normalisasi((string) $header);

            foreach ($pilihan as $nama) {
                if ($headerNormal === $this->normalisasi($nama)) {
                    return $value;
                }
            }
        }

        return null;
    }

    public function model(array $row): ?Model
    {
        // Mengambil seluruh isi baris Excel
        $data = [];

        foreach ($row as $kolom => $nilai) {
            if ($nilai instanceof \DateTimeInterface) {
                $nilai = $nilai->format('Y-m-d');
            }

            $data[$kolom] = $nilai;
        }

        // Mengabaikan rumus Excel saat memeriksa isi baris
        $adaIsi = collect($data)->contains(function ($nilai) {
            if ($nilai === null || trim((string) $nilai) === '') {
                return false;
            }

            if (is_string($nilai) && str_starts_with(trim($nilai), '=')) {
                return false;
            }

            return true;
        });

        // Baris kosong atau hanya berisi rumus tidak disimpan
        if (!$adaIsi) {
            return null;
        }

        // Menyimpan nama kolom dari header Excel
        if ($this->nomor === 0) {
            $this->batch->update([
                'kolom_json' => array_keys($data),
            ]);
        }

        // Mengenali kolom standar
        $nama = $this->cariKolom($data, [
            'Nama',
            'Nama Pegawai',
            'Pegawai',
        ]);

        $instansi = $this->cariKolom($data, [
            'Instansi',
            'Instansi/Lembaga',
            'Lembaga',
            'Unit Kerja',
        ]);

        $kecamatan = $this->cariKolom($data, [
            'Kecamatan',
            'Wilayah',
        ]);

        $hadirIzin = $this->cariKolom($data, [
            'Hadir/Izin',
            'Status',
            'Keterangan',
        ]);

        $tanggal = $this->cariKolom($data, [
            'Tanggal',
            'Tgl',
            'Tanggal Kehadiran',
        ]);

        // Mengubah tanggal ke format database
        $tanggalSimpan = null;

        if ($tanggal !== null && $tanggal !== '') {
            try {
                if ($tanggal instanceof \DateTimeInterface) {
                    $tanggalSimpan = $tanggal->format('Y-m-d');
                } elseif (is_numeric($tanggal)) {
                    $tanggalSimpan = ExcelDate::excelToDateTimeObject($tanggal)
                        ->format('Y-m-d');
                } else {
                    $timestamp = strtotime((string) $tanggal);

                    if ($timestamp !== false) {
                        $tanggalSimpan = date('Y-m-d', $timestamp);
                    }
                }
            } catch (\Throwable $e) {
                $tanggalSimpan = null;
            }
        }

        // Menyimpan seluruh kolom Excel
        return $this->batch->kehadirans()->create([
            'user_id' => $this->batch->user_id,
            'nomor' => ++$this->nomor,
            'nama' => $nama,
            'instansi' => $instansi,
            'kecamatan' => $kecamatan,
            'hadir_izin' => $hadirIzin,
            'tanggal' => $tanggalSimpan,
            'data_json' => $data,
        ]);
    }
}
