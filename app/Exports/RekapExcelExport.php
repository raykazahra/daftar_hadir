<?php

namespace App\Exports;

use App\Models\ImportBatch;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class RekapExcelExport implements
    FromArray,
    WithHeadings,
    WithTitle,
    WithStyles,
    ShouldAutoSize
{
    protected ImportBatch $batch;

    protected array $kolom = [];

    protected string $namaSheet;

    public function __construct(
        ImportBatch $batch,
        string $namaSheet = 'Data Excel'
    ) {
        $this->batch = $batch;

        $kolom = $batch->kolom_json ?? [];

        $this->kolom = is_array($kolom) ? $kolom : [];

        $this->namaSheet = $namaSheet;
    }

    private function ubahNilai($nilai)
    {
        if ($nilai instanceof \DateTimeInterface) {
            return $nilai->format('Y-m-d H:i:s');
        }

        if (is_array($nilai) || is_object($nilai)) {
            return json_encode(
                $nilai,
                JSON_UNESCAPED_UNICODE
            );
        }

        return $nilai;
    }

    public function headings(): array
    {
        return $this->kolom;
    }

    public function array(): array
    {
        $data = $this->batch->kehadirans()
            ->orderBy('nomor', 'asc')
            ->get();

        $hasil = [];

        foreach ($data as $baris) {

            $dataExcel = $baris->data_json;

            if (!is_array($dataExcel)) {
                $dataExcel = [];
            }

            $isiBaris = [];

            foreach ($this->kolom as $namaKolom) {

                $nilai = $dataExcel[$namaKolom] ?? null;

                $isiBaris[] = $this->ubahNilai($nilai);
            }

            $hasil[] = $isiBaris;
        }

        return $hasil;
    }

    public function title(): string
    {
        return $this->namaSheet;
    }

    public function styles(Worksheet $sheet): ?array
    {
        $jumlahKolom = count($this->kolom);
        $jumlahBaris = $sheet->getHighestRow();

        if ($jumlahKolom === 0) {
            return [];
        }

        $kolomTerakhir = $sheet->getHighestColumn();

        // HEADER
        $sheet->getStyle(
            'A1:' . $kolomTerakhir . '1'
        )->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => [
                    'rgb' => 'FFFFFF'
                ],
                'size' => 11,
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => [
                    'rgb' => '1B4332'
                ],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
                'wrapText' => true,
            ],
        ]);

        $sheet->getRowDimension(1)->setRowHeight(35);

        // SELURUH TABEL
        if ($jumlahBaris >= 1) {

            $sheet->getStyle(
                'A1:' . $kolomTerakhir . $jumlahBaris
            )->applyFromArray([
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color' => [
                            'rgb' => 'D9E2DC'
                        ],
                    ],
                ],
                'alignment' => [
                    'vertical' => Alignment::VERTICAL_CENTER,
                ],
            ]);
        }

        // DATA
        if ($jumlahBaris > 1) {

            $sheet->getStyle(
                'A2:' . $kolomTerakhir . $jumlahBaris
            )->applyFromArray([
                'font' => [
                    'size' => 10,
                    'color' => [
                        'rgb' => '333333'
                    ],
                ],
                'alignment' => [
                    'vertical' => Alignment::VERTICAL_CENTER,
                    'wrapText' => true,
                ],
            ]);

            // WARNA BARIS SELANG-SELING
            for ($baris = 2; $baris <= $jumlahBaris; $baris++) {

                if ($baris % 2 === 0) {

                    $sheet->getStyle(
                        'A' . $baris . ':' . $kolomTerakhir . $baris
                    )->getFill()->setFillType(
                        Fill::FILL_SOLID
                    );

                    $sheet->getStyle(
                        'A' . $baris . ':' . $kolomTerakhir . $baris
                    )->getFill()->getStartColor()->setRGB('F3F8F5');
                }

                $sheet->getRowDimension($baris)->setRowHeight(22);
            }
        }

        // FILTER OTOMATIS
        $sheet->setAutoFilter(
            'A1:' . $kolomTerakhir . max($jumlahBaris, 1)
        );

        // KUNCI HEADER
        $sheet->freezePane('A2');

        // PENGATURAN CETAK
        $sheet->getPageSetup()
            ->setOrientation(
                \PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_LANDSCAPE
            );

        $sheet->getPageSetup()
            ->setPaperSize(
                \PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::PAPERSIZE_A4
            );

        $sheet->getPageSetup()->setFitToWidth(1);

        $sheet->getPageSetup()->setFitToHeight(0);

        $sheet->getPageSetup()
            ->setRowsToRepeatAtTopByStartAndEnd(1, 1);

        return [];
    }
}
