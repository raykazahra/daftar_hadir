
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Detail Riwayat - Data Excel</title>

    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/riwayat.css') }}?v={{ filemtime(public_path('css/riwayat.css')) }}">

    <style>
        /* HEADER DALAM SATU KOTAK */
        .detail-topbar {
            display: flex !important;
            justify-content: space-between !important;
            align-items: center !important;
            gap: 20px;
            width: 100%;
            padding: 20px 24px !important;
            margin-bottom: 28px;
            background: #fff !important;
            border: 1px solid #e3ebe5;
            border-radius: 14px;
            box-shadow: 0 3px 12px rgba(23,77,53,.05);
        }

        .detail-topbar h1 {
            margin: 0 0 5px;
            color: #174d35;
            font-size: 27px;
        }

        .detail-topbar p {
            margin: 0;
            color: #7a877e;
            font-size: 14px;
        }

        .detail-topbar .topbar-profile {
            display: flex !important;
            align-items: center;
            gap: 12px;
            padding: 0 !important;
            margin: 0 !important;
            background: transparent !important;
            border: none !important;
            box-shadow: none !important;
        }

        .detail-topbar .profile-avatar {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 46px;
            height: 46px;
            flex-shrink: 0;
            border-radius: 50%;
            background: #e0f3e5;
            color: #176b3a;
            font-size: 19px;
            font-weight: 700;
        }

        .detail-topbar .topbar-profile strong {
            display: block;
            color: #26352c;
            font-size: 14px;
        }

        .detail-topbar .topbar-profile span {
            display: block;
            margin-top: 3px;
            color: #879188;
            font-size: 12px;
        }

        /* JUDUL FILE DAN TOMBOL */
        .history-heading h2 {
            overflow-wrap: anywhere;
            font-size: 20px;
        }

        .history-heading p {
            font-size: 13px;
            line-height: 1.6;
        }

        .history-heading-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .history-button,
        .history-back {
            display: inline-flex !important;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 11px 16px !important;
            background: #2d6a4f !important;
            color: #fff !important;
            border: none !important;
            border-radius: 8px !important;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none !important;
            transition: .2s;
        }

        .history-button:hover,
        .history-back:hover {
            background: #174d35 !important;
        }

        /* TABEL DETAIL */
        .history-table-wrapper {
            width: 100% !important;
            max-width: 100% !important;
            overflow-x: auto !important;
            overflow-y: auto !important;
            padding: 15px !important;
            background: #fff;
            border: 1px solid #e1eae3;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(23,77,53,.05);
        }

        .history-table {
            width: max-content !important;
            min-width: 1600px !important;
            table-layout: fixed !important;
            border-collapse: collapse !important;
        }

        .history-table th,
        .history-table td {
            width: 145px !important;
            min-width: 145px !important;
            max-width: 145px !important;
            padding: 12px 10px !important;
            border: 1px solid #d5e1d8 !important;
            text-align: left !important;
            vertical-align: middle !important;
            font-size: 12px !important;
            line-height: 1.5 !important;
            white-space: normal !important;
            overflow-wrap: anywhere !important;
            box-sizing: border-box;
        }

        .history-table thead th {
            position: sticky;
            top: 0;
            z-index: 2;
            background: #e8f5e9 !important;
            color: #174d35 !important;
            font-weight: 700 !important;
            text-align: center !important;
        }

        .history-table tbody td {
            color: #405348 !important;
            background: #fff;
        }

        .history-table tbody tr:nth-child(even) td {
            background: #f7faf8 !important;
        }

        .history-table tbody tr:hover td {
            background: #edf7f0 !important;
        }

        .history-table .history-empty {
            padding: 30px !important;
            text-align: center !important;
        }

        .history-table-wrapper::-webkit-scrollbar {
            height: 10px;
        }

        .history-table-wrapper::-webkit-scrollbar-track {
            background: #edf4ef;
            border-radius: 10px;
        }

        .history-table-wrapper::-webkit-scrollbar-thumb {
            background: #8ab69a;
            border-radius: 10px;
        }

        /* PAGINATION */
        .history-pagination {
            width: 100%;
            margin-top: 18px;
            padding: 18px 20px 22px;
            background: #fff;
            border: 1px solid #e5ece6;
            border-radius: 12px;
            box-sizing: border-box;
        }

        .pagination-top {
            display: grid;
            grid-template-columns: 1fr auto 1fr;
            align-items: center;
            gap: 15px;
            width: 100%;
        }

        .pagination-page-info {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            color: #777f79;
            font-size: 14px;
        }

        .pagination-page-info strong {
            padding: 9px 14px;
            background: #e8f5ec;
            color: #216b43;
            border-radius: 8px;
        }

        .pagination-prev,
        .pagination-next,
        .pagination-disabled {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            min-height: 46px;
            padding: 0 22px;
            border-radius: 9px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            box-sizing: border-box;
        }

        .pagination-prev {
            justify-self: start;
            color: #46534a;
            background: #f5f8f5;
        }

        .pagination-next {
            justify-self: end;
            min-width: 145px;
            color: #fff;
            background: #197044;
        }

        .pagination-prev:hover {
            background: #eaf2eb;
        }

        .pagination-next:hover {
            background: #145a38;
        }

        .pagination-disabled {
            color: #a0aaa3;
            background: #f5f7f5;
            cursor: not-allowed;
        }

        .pagination-description {
            margin-top: 25px;
            color: #858b86;
            font-size: 13px;
        }

        .pagination-description strong {
            color: #46534a;
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .detail-topbar {
                align-items: flex-start !important;
                flex-direction: column;
                padding: 18px !important;
            }

            .detail-topbar .topbar-profile {
                width: 100%;
                padding-top: 14px !important;
                border-top: 1px solid #edf1ed !important;
            }

            .history-heading {
                align-items: flex-start;
                flex-direction: column;
                gap: 15px;
            }

            .history-heading-actions {
                width: 100%;
            }

            .history-heading-actions a {
                flex: 1;
            }

            .pagination-top {
                grid-template-columns: 1fr 1fr;
                gap: 12px;
            }

            .pagination-page-info {
                grid-column: 1 / -1;
                grid-row: 1;
            }

            .pagination-prev {
                grid-column: 1;
                grid-row: 2;
            }

            .pagination-next {
                grid-column: 2;
                grid-row: 2;
                min-width: 0;
            }
        }

        /* CETAK */
        @media print {
            @page {
                size: landscape;
                margin: 10mm;
            }

            .sidebar,
            .detail-topbar,
            .history-heading-actions,
            .history-pagination,
            .footer {
                display: none !important;
            }

            .app-container,
            .main-content,
            .history-section,
            .history-table-wrapper {
                display: block !important;
                width: 100% !important;
                max-width: 100% !important;
                margin: 0 !important;
                padding: 0 !important;
                box-shadow: none !important;
                border: none !important;
                overflow: visible !important;
            }

            .history-table {
                width: 100% !important;
                min-width: 0 !important;
                table-layout: auto !important;
            }

            .history-table th,
            .history-table td {
                width: auto !important;
                min-width: 0 !important;
                max-width: none !important;
                padding: 4px !important;
                font-size: 8px !important;
                color: #000 !important;
                background: #fff !important;
            }

            .history-table thead th {
                position: static !important;
            }
        }
    </style>
</head>

<body>

<div class="app-container">

    <aside class="sidebar">

        <div class="brand">
            <div class="brand-icon">DE</div>
            <div>
                <h2>Data Excel</h2>
                <span>Sistem Informasi Data Excel</span>
            </div>
        </div>

        <div class="menu-label">MENU UTAMA</div>

        <nav class="sidebar-menu">

            <a href="{{ route('dashboard') }}" class="menu-item">
                <span class="menu-icon">▦</span>
                <span>Dashboard</span>
            </a>

            <a href="{{ route('kehadiran.index') }}" class="menu-item">
                <span class="menu-icon">▤</span>
                <span>Data Excel</span>
            </a>

            <a href="{{ route('riwayat.index') }}" class="menu-item active">
                <span class="menu-icon">◷</span>
                <span>Riwayat Import</span>
            </a>

        </nav>

        <div class="sidebar-bottom">

            <div class="sidebar-user">
                <div class="user-avatar">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>

                <div class="user-info">
                    <strong>{{ auth()->user()->name }}</strong>
                    <span>{{ auth()->user()->email }}</span>
                </div>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout-button">
                    <span>↪</span> Keluar dari akun
                </button>
            </form>

        </div>

    </aside>

    <main class="main-content">

        {{-- JUDUL DAN PROFIL DALAM SATU KOTAK --}}
        <header class="topbar detail-topbar">

            <div>
                <h1>Detail Riwayat</h1>
                <p>Detail data dari file Excel yang dipilih</p>
            </div>

            <div class="topbar-profile">

                <div class="profile-avatar">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>

                <div>
                    <strong>{{ auth()->user()->name }}</strong>
                    <span>Pengguna</span>
                </div>

            </div>

        </header>

        <section class="history-section">

            @if (session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            <div class="history-heading">

                <div>
                    <h2>{{ $batch->nama_file }}</h2>

                    <p>
                        Tanggal import:
                        {{ $batch->created_at->format('d-m-Y H:i') }}
                    </p>

                    <p>
                        Jumlah data:
                        {{ number_format($batch->jumlah_data) }} data
                    </p>

                    <p>
                        Jumlah kolom:
                        {{ count($kolom) }} kolom
                    </p>
                </div>

                <div class="history-heading-actions">

                    <a href="{{ secure_url(route('riwayat.rekap.excel', $batch->id, false)) }}"
                       class="history-button">
                        📊 Rekap Excel
                    </a>

                    <a href="{{ route('riwayat.print', $batch->id) }}"
                       class="history-button">
                        🖨 Cetak Data
                    </a>

                    <a href="{{ route('riwayat.index') }}"
                       class="history-back">
                        ← Kembali ke Riwayat
                    </a>

                </div>

            </div>

            <div class="history-table-wrapper">

                <table class="history-table">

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
                                        $nilai = $data->data_json[$namaKolom] ?? null;

                                        if (is_array($nilai) || is_object($nilai)) {
                                            $nilai = json_encode(
                                                $nilai,
                                                JSON_UNESCAPED_UNICODE
                                            );
                                        }
                                    @endphp

                                    <td>
                                        {{ $nilai !== null && $nilai !== '' ? $nilai : '-' }}
                                    </td>

                                @endforeach

                            </tr>

                        @empty

                            <tr>
                                <td colspan="{{ max(count($kolom), 1) }}"
                                    class="history-empty">
                                    Tidak ada data pada file ini.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <div class="history-pagination">

                <div class="pagination-top">

                    @if ($kehadirans->onFirstPage())
                        <span class="pagination-disabled">
                            ← Previous
                        </span>
                    @else
                        <a href="{{ $kehadirans->previousPageUrl() }}"
                           class="pagination-prev">
                            ← Previous
                        </a>
                    @endif

                    <div class="pagination-page-info">
                        <span>Halaman</span>
                        <strong>{{ $kehadirans->currentPage() }}</strong>
                        <span>dari</span>
                        <strong>{{ $kehadirans->lastPage() }}</strong>
                    </div>

                    @if ($kehadirans->hasMorePages())
                        <a href="{{ $kehadirans->nextPageUrl() }}"
                           class="pagination-next">
                            Next →
                        </a>
                    @else
                        <span class="pagination-disabled">
                            Next →
                        </span>
                    @endif

                </div>

                <div class="pagination-description">
                    Menampilkan
                    <strong>{{ $kehadirans->firstItem() ?? 0 }}</strong>
                    sampai
                    <strong>{{ $kehadirans->lastItem() ?? 0 }}</strong>
                    dari
                    <strong>{{ number_format($kehadirans->total()) }}</strong>
                    data.
                </div>

            </div>

        </section>

        <footer class="footer">
            © {{ date('Y') }} Sistem Informasi Kehadiran Pegawai
        </footer>

    </main>

</div>

</body>
</html>
