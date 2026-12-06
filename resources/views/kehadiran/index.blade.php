
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Excel - Daftar Hadir</title>

    <link rel="stylesheet" href="{{ asset('css/kehadiran.css') }}">
</head>
<body>

<div class="container">

    <div class="header">
        <div>
            <h1>Data Excel</h1>
            <p>Data kehadiran pegawai sesuai akun yang sedang login.</p>
        </div>

        <a href="{{ route('dashboard') }}" class="btn-kembali">
            Kembali ke Dashboard
        </a>
    </div>

    <div class="content">

        <!-- IMPORT EXCEL -->
        <div class="import-box">

            <div class="import-info">
                <h3>Import Data Excel</h3>
                <p>Upload file Excel (.xlsx) untuk memasukkan data.</p>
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

        <!-- PESAN BERHASIL -->
        @if (session('success'))
            <div class="success-message">
                {{ session('success') }}
            </div>
        @endif

        <!-- PESAN ERROR -->
        @if (session('error'))
            <div class="error-message">
                {{ session('error') }}
            </div>
        @endif

        <!-- HEADER TABEL DAN PENCARIAN -->
        <div class="content-header">
            <div>
                <h2>Data Kehadiran Pegawai</h2>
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
                    placeholder="Cari data Excel..."
                    value="{{ request('cari') }}"
                >

                <button type="submit">Cari</button>
            </form>
        </div>

        <!-- TABEL DINAMIS -->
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

                        <tr>
                            @foreach ($kolom as $namaKolom)

                                @php
                                    $nilai = $data->data_json[$namaKolom] ?? '';
                                @endphp

                                <td>
                                    {{ $nilai !== null ? $nilai : '-' }}
                                </td>

                            @endforeach
                        </tr>

                    @empty

                        <tr>
                            <td colspan="{{ max(count($kolom), 1) }}"
                                class="empty">
                                Belum ada data kehadiran.
                            </td>
                        </tr>

                    @endforelse
                </tbody>

            </table>
        </div>

        <!-- PAGINATION -->
        <div class="pagination">
            {{ $kehadirans->links() }}
        </div>

    </div>

</div>

</body>
</html>
