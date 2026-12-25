<?php

namespace App\Imports;

use App\Models\ImportBatch;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;

class KehadiranImport implements ToCollection
{
    private int $nomor = 0;

    public function __construct(private ImportBatch $batch)
    {
    }

    private function isi($nilai): bool
    {
        if ($nilai === null) {
            return false;
        }

        if ($nilai instanceof \DateTimeInterface) {
            return true;
        }

        if (is_scalar($nilai)) {
            return trim((string) $nilai) !== '';
        }

        return false;
    }

    private function bersihkan($nilai): string
    {
        if ($nilai instanceof \DateTimeInterface) {
            return $nilai->format('Y-m-d H:i:s');
        }

        if (!is_scalar($nilai)) {
            return '';
        }

        return trim((string) $nilai);
    }

    private function normalisasiNilai($nilai)
    {
        if ($nilai instanceof \DateTimeInterface) {
            return $nilai->format('Y-m-d H:i:s');
        }

        return $nilai;
    }

    private function barisArray($row): array
    {
        return array_values(collect($row)->all());
    }

    private function jumlahIsi($row): int
    {
        return collect($row)
            ->filter(fn ($nilai) => $this->isi($nilai))
            ->count();
    }

    private function jumlahTeks($row): int
    {
        return collect($row)
            ->filter(function ($nilai) {
                return $this->isi($nilai)
                    && !is_numeric($this->bersihkan($nilai));
            })
            ->count();
    }

    private function skorHeader($row, $berikutnya = null): float
    {
        $jumlah = $this->jumlahIsi($row);
        $teks = $this->jumlahTeks($row);

        if ($jumlah < 2 || $teks < 2) {
            return -100;
        }

        $nilai = collect($row)
            ->filter(fn ($item) => $this->isi($item))
            ->map(fn ($item) => mb_strtolower($this->bersihkan($item)));

        $unik = $nilai->unique()->count();

        $skor = ($teks * 3)
            + ($unik * 2)
            + (($unik / max($jumlah, 1)) * 5);

        $pertama = $this->bersihkan(
            $this->barisArray($row)[0] ?? null
        );

        if ($pertama !== '' && is_numeric($pertama)) {
            $skor -= 20;
        }

        if ($berikutnya !== null) {
            $barisBerikutnya = $this->barisArray($berikutnya);

            $nilaiPertama = $this->bersihkan(
                $barisBerikutnya[0] ?? null
            );

            if ($nilaiPertama !== '' && is_numeric($nilaiPertama)) {
                $skor += 12;
            }
        }

        return $skor;
    }

    private function deteksiHeader(Collection $rows): int
    {
        $daftarBaris = $rows->values();

        $terbaik = -INF;
        $indexTerbaik = -1;

        $batas = min($daftarBaris->count() - 1, 39);

        for ($i = 0; $i <= $batas; $i++) {
            $row = $this->barisArray($daftarBaris[$i]);

            if ($this->jumlahIsi($row) < 2) {
                continue;
            }

            $berikutnya = $daftarBaris[$i + 1] ?? null;

            $skor = $this->skorHeader($row, $berikutnya);

            if ($skor > $terbaik) {
                $terbaik = $skor;
                $indexTerbaik = $i;
            }
        }

        if ($indexTerbaik < 0) {
            throw new \RuntimeException(
                'Baris judul kolom Excel tidak berhasil ditemukan.'
            );
        }

        return $indexTerbaik;
    }

    private function adalahHeaderKelompok($row, int $jumlahSubheader): bool
    {
        $jumlah = $this->jumlahIsi($row);
        $teks = $this->jumlahTeks($row);

        if ($jumlah < 2 || $teks < 2) {
            return false;
        }

        if ($jumlah > ceil($jumlahSubheader * 0.7)) {
            return false;
        }

        $isiBaris = collect($row)
            ->filter(fn ($nilai) => $this->isi($nilai))
            ->map(fn ($nilai) => mb_strtolower($this->bersihkan($nilai)));

        foreach ($isiBaris as $nilai) {
            if (
                str_contains($nilai, 'tanggal unduh')
                || str_contains($nilai, 'pengunduh')
                || str_contains($nilai, 'waktu unduh')
                || str_contains($nilai, 'dicetak pada')
            ) {
                return false;
            }
        }

        return true;
    }

    private function buatHeader(
        Collection $rows,
        int $barisHeader
    ): array {
        $daftarBaris = $rows->values();

        $subheader = $this->barisArray(
            $daftarBaris[$barisHeader]
        );

        $jumlahKolom = count($subheader);

        $kelompok = [];

        if ($barisHeader > 0) {
            $barisSebelumnya = $this->barisArray(
                $daftarBaris[$barisHeader - 1]
            );

            if (
                $this->adalahHeaderKelompok(
                    $barisSebelumnya,
                    $this->jumlahIsi($subheader)
                )
            ) {
                $kelompok = $barisSebelumnya;
            }
        }

        $namaKelompok = '';
        $headers = [];
        $terpakai = [];

        for ($kolom = 0; $kolom < $jumlahKolom; $kolom++) {
            $nilaiKelompok = $this->bersihkan(
                $kelompok[$kolom] ?? null
            );

            if ($nilaiKelompok !== '') {
                $namaKelompok = $nilaiKelompok;
            }

            $namaSubheader = $this->bersihkan(
                $subheader[$kolom] ?? null
            );

            if ($namaSubheader !== '') {
                if (
                    $namaKelompok !== ''
                    && mb_strtolower($namaKelompok)
                        !== mb_strtolower($namaSubheader)
                ) {
                    $nama = $namaKelompok . ' - ' . $namaSubheader;
                } else {
                    $nama = $namaSubheader;
                }
            } elseif ($namaKelompok !== '') {
                $nama = $namaKelompok;
            } else {
                $nama = 'Kolom ' . ($kolom + 1);
            }

            $asli = $nama;
            $nomorDuplikat = 2;

            while (isset($terpakai[mb_strtolower($nama)])) {
                $nama = $asli . ' (' . $nomorDuplikat . ')';
                $nomorDuplikat++;
            }

            $terpakai[mb_strtolower($nama)] = true;
            $headers[$kolom] = $nama;
        }

        return [
            'headers' => $headers,
            'barisData' => $barisHeader + 1,
        ];
    }

    public function collection(Collection $rows): void
    {
        if ($rows->isEmpty()) {
            throw new \RuntimeException(
                'File Excel tidak memiliki data.'
            );
        }

        $rows = $rows->values();

        // 1. Mendeteksi baris subheader.
        $barisHeader = $this->deteksiHeader($rows);

        // 2. Membuat nama kolom.
        $hasil = $this->buatHeader($rows, $barisHeader);

        $headers = $hasil['headers'];
        $barisData = $hasil['barisData'];

        // 3. Membaca data setelah seluruh baris header.
        $semuaData = [];

        foreach ($rows->slice($barisData) as $row) {
            $row = $this->barisArray($row);

            $data = [];

            foreach ($headers as $index => $header) {
                $data[$header] = $this->normalisasiNilai(
                    $row[$index] ?? null
                );
            }

            if ($this->jumlahIsi($data) > 0) {
                $semuaData[] = $data;
            }
        }

        if (empty($semuaData)) {
            throw new \RuntimeException(
                'Data Excel tidak ditemukan setelah baris header.'
            );
        }

        // 4. Menghapus kolom yang seluruh isinya kosong.
        $kolomAktif = [];

        foreach ($headers as $header) {
            foreach ($semuaData as $data) {
                if ($this->isi($data[$header] ?? null)) {
                    $kolomAktif[] = $header;
                    break;
                }
            }
        }

        if (empty($kolomAktif)) {
            throw new \RuntimeException(
                'Tidak ditemukan kolom yang memiliki data.'
            );
        }

        // 5. Menyimpan struktur kolom.
        $this->batch->update([
            'kolom_json' => $kolomAktif,
            'jumlah_data' => count($semuaData),
        ]);

        // 6. Menyimpan isi setiap baris.
        foreach ($semuaData as $dataAsli) {
            $data = [];

            foreach ($kolomAktif as $kolom) {
                $data[$kolom] = $dataAsli[$kolom] ?? null;
            }

            $this->batch->kehadirans()->create([
                'user_id' => $this->batch->user_id,
                'nomor' => ++$this->nomor,
                'data_json' => $data,
            ]);
        }
    }
}
