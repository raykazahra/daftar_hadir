
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Data Excel</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f4f7f5;
            color: #26352c;
        }

        .container {
            width: 96%;
            max-width: 1600px;
            margin: 25px auto;
        }

        /* HEADER */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 22px;
        }

        .header h1 {
            color: #176b3a;
            font-size: 25px;
            margin-bottom: 6px;
        }

        .header p,
        .content-header p {
            color: #7a877e;
            font-size: 13px;
        }

        .btn-kembali {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 11px 17px;
            border-radius: 7px;
            background: #176b3a;
            color: #fff;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            transition: .2s;
        }

        .btn-kembali:hover {
            background: #105536;
        }

        /* CONTENT */
        .content {
            padding: 22px;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 3px 15px rgba(0,0,0,.04);
        }

        /* IMPORT EXCEL */
        .import-box {
            padding: 20px;
            margin-bottom: 25px;
            background: #fff;
            border: 1px solid #e5eee8;
            border-radius: 10px;
        }

        .import-info h3 {
            margin-bottom: 7px;
            color: #176b45;
            font-size: 16px;
        }

        .import-info p {
            margin-bottom: 16px;
            color: #777;
            font-size: 13px;
        }

        .import-form {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .import-form input {
            flex: 1;
            min-width: 200px;
            padding: 10px;
            border: 1px solid #dce5de;
            border-radius: 7px;
            font-size: 13px;
        }

        .import-form button {
            padding: 11px 20px;
            background: #176b45;
            color: #fff;
            border: none;
            border-radius: 7px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }

        .import-form button:hover {
            background: #105536;
        }

        /* NOTIFIKASI */
        .error-message {
            margin-top: 10px;
            color: #dc2626;
            font-size: 13px;
        }

        .success-message {
            padding: 13px 16px;
            margin-bottom: 20px;
            background: #e8f7ee;
            color: #176b45;
            border: 1px solid #bce8cc;
            border-radius: 8px;
            font-size: 13px;
        }

        /* HEADER DATA */
        .content-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 17px;
        }

        .content-header h2 {
            margin-bottom: 6px;
            color: #26352c;
            font-size: 18px;
        }

        .content-header p {
            line-height: 1.5;
            overflow-wrap: anywhere;
        }

        /* PENCARIAN */
        .search {
            display: flex;
            gap: 7px;
            align-items: center;
        }

        .search input {
            width: 260px;
            padding: 10px 12px;
            border: 1px solid #dce5de;
            border-radius: 7px;
            outline: none;
            font-size: 12px;
        }

        .search input:focus {
            border-color: #25834a;
            box-shadow: 0 0 0 2px rgba(37,131,74,.08);
        }

        .search button {
            padding: 10px 16px;
            background: #176b3a;
            color: #fff;
            border: none;
            border-radius: 7px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
        }

        .search button:hover {
            background: #105536;
        }

        /* TABEL */
        .table-wrapper {
            width: 100%;
            max-width: 100%;
            overflow-x: auto;
            overflow-y: auto;
            border: 1px solid #d5e2d8;
            border-radius: 8px;
            background: #fff;
            scrollbar-width: thin;
            scrollbar-color: #8ab69a #edf4ef;
        }

        .table-wrapper table {
            width: max-content;
            min-width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        .table-wrapper th,
        .table-wrapper td {
            width: 120px;
            min-width: 120px;
            max-width: 120px;
            border: 1px solid #d5e2d8;
            padding: 11px 9px;
            text-align: left;
            vertical-align: middle;
            font-size: 12px;
            line-height: 1.5;
            overflow-wrap: anywhere;
            white-space: normal;
        }

        .table-wrapper th:first-child,
        .table-wrapper td:first-child {
            width: 48px;
            min-width: 48px;
            max-width: 48px;
            text-align: center;
        }

        /* JUDUL KOLOM TABEL */
        .table-wrapper thead th {
            background: #174d35 !important;
            color: #ffffff !important;
            font-size: 11px;
            font-weight: 700;
            text-align: center;
            position: sticky;
            top: 0;
            z-index: 2;
        }

        .table-wrapper tbody td {
            color: #45534a;
            background: #fff;
        }

        .table-wrapper tbody tr:nth-child(even) td {
            background: #f7faf8;
        }

        .table-wrapper tbody tr:hover td {
            background: #edf7ef;
        }

        .table-wrapper .empty {
            padding: 35px;
            color: #929b94;
            text-align: center;
            width: auto;
            max-width: none;
        }

        .table-wrapper::-webkit-scrollbar {
            height: 10px;
            width: 10px;
        }

        .table-wrapper::-webkit-scrollbar-track {
            background: #edf4ef;
            border-radius: 10px;
        }

        .table-wrapper::-webkit-scrollbar-thumb {
            background: #8ab69a;
            border-radius: 10px;
        }

        /* PAGINATION */
        .pagination {
            display: grid;
            grid-template-columns: 1fr auto 1fr;
            align-items: center;
            gap: 15px;
            width: 100%;
            margin-top: 18px;
            padding: 12px 5px;
        }

        .page-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 125px;
            min-height: 44px;
            padding: 10px 18px;
            border-radius: 9px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            transition: .2s;
        }

        .pagination a.page-button {
            background: #176b3a;
            color: #fff;
        }

        .pagination a.page-button:hover {
            background: #105536;
        }

        .pagination .previous {
            justify-self: start;
            background: #fff;
            color: #46534a;
            border: 1px solid #dce5de;
        }

        .pagination .previous:hover {
            background: #f1f6f2;
        }

        .pagination .next {
            justify-self: end;
        }

        .pagination .disabled {
            background: #f3f6f3;
            color: #a0aaa3;
            border: 1px solid #e0e8e2;
            cursor: not-allowed;
        }

        .page-info {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            color: #718075;
            font-size: 12px;
        }

        .page-info strong {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 34px;
            min-height: 34px;
            padding: 6px 10px;
            background: #eaf4ed;
            color: #176b3a;
            border-radius: 7px;
        }

        /* INFORMASI DATA */
        .data-info {
            margin-top: 10px;
            padding: 5px;
            color: #858b86;
            font-size: 12px;
        }

        .data-info strong {
            color: #405448;
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .container {
                width: 96%;
                margin: 18px auto;
            }

            .header,
            .content-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .content {
                padding: 14px;
            }

            .search {
                width: 100%;
            }

            .search input {
                width: 100%;
                min-width: 0;
            }

            .import-form {
                align-items: stretch;
                flex-direction: column;
            }

            .import-form button {
                width: 100%;
            }

            .pagination {
                grid-template-columns: 1fr 1fr;
                gap: 12px;
            }

            .page-info {
                grid-column: 1 / -1;
                grid-row: 1;
            }

            .pagination .previous {
                grid-column: 1;
                grid-row: 2;
            }

            .pagination .next {
                grid-column: 2;
                grid-row: 2;
            }

            .page-button {
                min-width: 0;
                width: 100%;
            }
        }

        /* CETAK */
        @media print {
            @page {
                size: landscape;
                margin: 10mm;
            }

            body {
                background: #fff;
            }

            .header,
            .import-box,
            .content-header,
            .pagination,
            .data-info {
                display: none !important;
            }

            .container,
            .content,
            .table-wrapper {
                width: 100% !important;
                max-width: 100% !important;
                margin: 0 !important;
                padding: 0 !important;
                border: none !important;
                box-shadow: none !important;
                overflow: visible !important;
            }

            .table-wrapper table {
                width: 100% !important;
                min-width: 0 !important;
                table-layout: auto !important;
            }

            .table-wrapper th,
            .table-wrapper td {
                width: auto !important;
                min-width: 0 !important;
                max-width: none !important;
                padding: 4px !important;
                font-size: 8px !important;
                color: #000 !important;
                white-space: normal !important;
            }

            .table-wrapper thead th {
                position: static !important;
                background: #174d35 !important;
                color: #fff !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <div>
            <h1>Data Excel</h1>
            <p>Data Excel sesuai akun yang sedang login.</p>
        </div>

        <a href="{{ route('dashboard') }}" class="btn-kembali">
            ← Kembali ke Dashboard
        </a>
    </div>

    <div class="content">

        <div class="import-box">

            <div class="import-info">
                <h3>Import Data Excel</h3>
                <p>Upload file Excel (.xlsx atau .xls) untuk memasukkan data.</p>
            </div>

            <form action="{{ route('excel.import') }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf

                <div class="import-form">

                    <input type="file"
                           name="file"
                           accept=".xlsx,.xls"
                           required>

                    <button type="submit">
                        Import Excel
                    </button>

                </div>

                @error('file')
                    <p class="error-message">{{ $message }}</p>
                @enderror

            </form>

        </div>

        @if (session('success'))
            <div class="success-message">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="error-message">
                {{ session('error') }}
            </div>
        @endif

        <div class="content-header">

            <div>
                <h2>Data Excel</h2>

                <p>
                    @if ($batch)
                        File aktif: {{ $batch->nama_file }}
                    @else
                        Belum ada file Excel yang diimpor.
                    @endif
                </p>
            </div>

            <form action="{{ route('kehadiran.index') }}"
                  method="GET"
                  class="search">

                <input
                    type="text"
                    name="cari"
                    placeholder="Cari seluruh data Excel..."
                    value="{{ $cari ?? request('cari') }}"
                >

                <button type="submit">Cari</button>

            </form>

        </div>

        <div class="table-wrapper">

            <table>

                <thead>
                    <tr>
                        @forelse ($kolom as $namaKolom)
                            <th>{{ $namaKolom }}</th>
                        @empty
                            <th>Informasi</th>
                        @endforelse
                    </tr>
                </thead>

                <tbody>

                    @forelse ($kehadirans as $data)

                        @php
                            $dataExcel = $data->data_json;

                            if (!is_array($dataExcel)) {
                                $dataExcel = [];
                            }

                            $dataExcel = collect($dataExcel);
                        @endphp

                        <tr>

                            @forelse ($kolom as $namaKolom)

                                @php
                                    $nilai = $dataExcel->get($namaKolom);

                                    if (is_array($nilai) || is_object($nilai)) {
                                        $nilai = json_encode(
                                            $nilai,
                                            JSON_UNESCAPED_UNICODE
                                        );
                                    }

                                    $nilai = $nilai === null
                                        ? ''
                                        : (string) $nilai;
                                @endphp

                                <td>
                                    {{ trim($nilai) !== '' ? $nilai : '-' }}
                                </td>

                            @empty

                                <td>-</td>

                            @endforelse

                        </tr>

                    @empty

                        <tr>
                            <td colspan="{{ max(count($kolom), 1) }}"
                                class="empty">

                                @if (($cari ?? request('cari')) !== '')
                                    Data yang cocok dengan pencarian tidak ditemukan.
                                @else
                                    Belum ada data Excel.
                                @endif

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        @if ($kehadirans->hasPages())

            <div class="pagination">

                @if ($kehadirans->onFirstPage())

                    <span class="page-button previous disabled">
                        ← Previous
                    </span>

                @else

                    <a href="{{ $kehadirans->previousPageUrl() }}"
                       class="page-button previous">
                        ← Previous
                    </a>

                @endif

                <div class="page-info">
                    <span>Halaman</span>

                    <strong>
                        {{ $kehadirans->currentPage() }}
                    </strong>

                    <span>dari</span>

                    <strong>
                        {{ $kehadirans->lastPage() }}
                    </strong>
                </div>

                @if ($kehadirans->hasMorePages())

                    <a href="{{ $kehadirans->nextPageUrl() }}"
                       class="page-button next">
                        Next →
                    </a>

                @else

                    <span class="page-button next disabled">
                        Next →
                    </span>

                @endif

            </div>

        @endif

        <div class="data-info">

            Menampilkan
            <strong>{{ $kehadirans->firstItem() ?? 0 }}</strong>
            sampai
            <strong>{{ $kehadirans->lastItem() ?? 0 }}</strong>
            dari
            <strong>{{ number_format($kehadirans->total()) }}</strong>
            data.

        </div>

    </div>

</div>

</body>
</html>
