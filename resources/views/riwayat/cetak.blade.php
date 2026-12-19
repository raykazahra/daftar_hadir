
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Cetak Data - {{ $batch->nama_file }}</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            color: #222;
            background: #f4f6f5;
            margin: 0;
            padding: 25px;
        }

        .print-container {
            width: 100%;
            max-width: 1100px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
        }

        .print-header {
            margin-bottom: 20px;
            border-bottom: 2px solid #174d35;
            padding-bottom: 15px;
        }

        .print-header h2 {
            color: #174d35;
            margin: 0 0 10px;
        }

        .print-info {
            font-size: 13px;
            line-height: 1.7;
            overflow-wrap: anywhere;
        }

        .print-actions {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }

        .print-button {
            display: inline-block;
            border: none;
            background: #174d35;
            color: white;
            padding: 10px 18px;
            border-radius: 6px;
            cursor: pointer;
            text-decoration: none;
            font-size: 13px;
        }

        .print-button.back {
            background: #68746d;
        }

        .table-wrapper {
            width: 100%;
            max-width: 100%;
            overflow-x: auto;
        }

        /* TABEL UTAMA */
        table {
            width: 100%;
            max-width: 100%;
            table-layout: fixed;
            border-collapse: separate;
            border-spacing: 0;
            border: 1px solid #333;
            background: white;
        }

        /* GARIS ANTAR KOLOM DAN BARIS */
        th,
        td {
            border-right: 1px solid #333;
            border-bottom: 1px solid #333;
            padding: 7px;
            text-align: left;
            vertical-align: top;
            overflow-wrap: anywhere;
            word-break: break-word;
            min-width: 0;
        }

        /* HILANGKAN GARIS GANDA DI TEPI KANAN */
        th:last-child,
        td:last-child {
            border-right: 0;
        }

        /* HILANGKAN GARIS GANDA DI BAGIAN BAWAH */
        tbody tr:last-child td {
            border-bottom: 0;
        }

        th {
            background: #e7eee9;
            color: #174d35;
            font-weight: bold;
        }

        tbody tr:nth-child(even) {
            background: #f8faf8;
        }

        .empty-data {
            text-align: center;
            padding: 25px;
            color: #777;
        }

        @media print {

            @page {
                size: A4 portrait;
                margin: 10mm 10mm 10mm 10mm;
            }

            html,
            body {
                width: 100%;
                margin: 0;
                padding: 0;
                background: white;
            }

            .print-container {
                width: 100%;
                max-width: 100%;
                margin: 0;
                padding: 0;
                border-radius: 0;
            }

            .print-actions {
                display: none !important;
            }

            .print-header {
                margin-bottom: 12px;
            }

            .print-header h2 {
                font-size: 17px;
            }

            .table-wrapper {
                width: 100%;
                max-width: 100%;
                overflow: visible !important;
                padding-right: 2px;
            }

            table {
                display: table;
                width: calc(100% - 2px) !important;
                max-width: calc(100% - 2px) !important;
                table-layout: fixed !important;
                border-collapse: separate !important;
                border-spacing: 0 !important;
                border: 1px solid #333 !important;
                font-size: 9px;
            }

            th,
            td {
                border-right: 1px solid #333 !important;
                border-bottom: 1px solid #333 !important;
                padding: 5px;
                color: #222 !important;
                overflow-wrap: anywhere !important;
                word-break: break-word !important;
                min-width: 0;
                background-clip: padding-box;
            }

            th:last-child,
            td:last-child {
                border-right: 0 !important;
            }

            tbody tr:last-child td {
                border-bottom: 0 !important;
            }

            thead {
                display: table-header-group;
            }

            tbody {
                display: table-row-group;
            }

            tr {
                break-inside: avoid;
                page-break-inside: avoid;
            }
        }
    </style>
</head>

<body>

@php
    $dataCetak = $kehadirans->filter(function ($baris) use ($kolom) {

        $data = $baris->data_json;

        if (!is_array($data)) {
            return false;
        }

        foreach ($kolom as $namaKolom) {
            $nilai = $data[$namaKolom] ?? '';

            if (is_array($nilai) || is_object($nilai)) {
                $nilai = json_encode($nilai, JSON_UNESCAPED_UNICODE);
            }

            if (trim((string) ($nilai ?? '')) !== '') {
                return true;
            }
        }

        return false;

    })->values();
@endphp

<div class="print-container">

    <div class="print-header">
        <h2>DATA RIWAYAT IMPORT</h2>

        <div class="print-info">
            <strong>Nama File:</strong>
            {{ $batch->nama_file }}
            <br>

            <strong>Total Data:</strong>
            {{ $dataCetak->count() }} baris
            <br>

            <strong>Total Kolom Dicetak:</strong>
            {{ count($kolom) }} kolom
            <br>

            <strong>Tanggal Cetak:</strong>
            {{ now()->format('d-m-Y H:i') }}
        </div>
    </div>

    <div class="print-actions">
        <button class="print-button" onclick="window.print()">
            Cetak Sekarang
        </button>

        <a href="{{ route('riwayat.show', $batch->id) }}"
           class="print-button back">
            Kembali
        </a>
    </div>

    <div class="table-wrapper">

        <table>
            <thead>
                <tr>
                    <th style="width: 40px;">No.</th>

                    @foreach ($kolom as $namaKolom)
                        <th>{{ $namaKolom }}</th>
                    @endforeach
                </tr>
            </thead>

            <tbody>
                @forelse ($dataCetak as $baris)
                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        @foreach ($kolom as $namaKolom)
                            @php
                                $nilai = $baris->data_json[$namaKolom] ?? '';
                            @endphp

                            <td>
                                @if (is_array($nilai) || is_object($nilai))
                                    {{ json_encode($nilai, JSON_UNESCAPED_UNICODE) }}
                                @else
                                    {{ $nilai }}
                                @endif
                            </td>
                        @endforeach
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ count($kolom) + 1 }}" class="empty-data">
                            Tidak ada data untuk dicetak.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </div>

</div>

</body>
</html>
