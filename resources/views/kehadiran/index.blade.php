
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Excel - Daftar Hadir</title>

    <link rel="stylesheet"
          href="{{ asset('css/kehadiran.css') }}?v={{ filemtime(public_path('css/kehadiran.css')) }}">
</head>
<body>

<div class="container">

    <div class="header">
        <div>
            <h1>Data Excel</h1>
            <p>Data Excel sesuai akun yang sedang login.</p>
        </div>

        <a href="{{ route('dashboard') }}" class="btn-kembali">
            Kembali ke Dashboard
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

                    <button type="submit">Import Excel</button>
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
                    <span class="page-button disabled">
                        &larr; Previous
                    </span>
                @else
                    <a href="{{ $kehadirans->previousPageUrl() }}"
                       class="page-button">
                        &larr; Previous
                    </a>
                @endif

                <div class="page-info">
                    <span>Halaman</span>
                    <strong>{{ $kehadirans->currentPage() }}</strong>
                    <span>dari</span>
                    <strong>{{ $kehadirans->lastPage() }}</strong>
                </div>

                @if ($kehadirans->hasMorePages())
                    <a href="{{ $kehadirans->nextPageUrl() }}"
                       class="page-button">
                        Next &rarr;
                    </a>
                @else
                    <span class="page-button disabled">
                        Next &rarr;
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
            <strong>{{ $kehadirans->total() }}</strong>
            data.
        </div>

    </div>
</div>

</body>
</html>
