
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard - Data Excel</title>

    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}?v={{ filemtime(public_path('css/dashboard.css')) }}">

    <style>
        /* HEADER */
        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            padding: 15px 20px;
            margin-bottom: 25px;
            background: #fff;
            border: 1px solid #e3ebe5;
            border-radius: 14px;
            box-shadow: 0 3px 12px rgba(30,65,43,.04);
        }

        .topbar h2 {
            margin: 0;
            color: #174d35;
            font-size: 23px;
            font-weight: 800;
        }

        .topbar-profile {
            display: flex;
            align-items: center;
            gap: 11px;
            min-width: 160px;
            padding: 9px 13px;
            background: #f5faf6;
            border: 1px solid #e3eee5;
            border-radius: 11px;
        }

        .topbar-avatar {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            flex-shrink: 0;
            border-radius: 50%;
            background: #d9f1df;
            color: #17613d;
            font-size: 16px;
            font-weight: 800;
        }

        .topbar-profile-info {
            display: flex;
            flex-direction: column;
            gap: 3px;
            min-width: 0;
        }

        .topbar-profile-info strong {
            color: #294b36;
            font-size: 13px;
            overflow-wrap: anywhere;
        }

        .topbar-profile-info span {
            color: #89958d;
            font-size: 11px;
        }

        /* STATISTIK */
        .stat-card:nth-child(1) {
            background: #edf7ef;
            border-color: #d8eadb;
        }

        .stat-card:nth-child(2) {
            background: #f2f3e9;
            border-color: #e5e8d5;
        }

        .stat-card p {
            color: #65766a;
        }

        .stat-card h3 {
            color: #20583b;
        }

        .dashboard-heading p {
            max-width: 100%;
            overflow-wrap: anywhere;
            line-height: 1.6;
        }

        /* RINGKASAN FILE */
        .file-summary-section {
            margin-top: 30px;
        }

        .file-summary-heading {
            margin-bottom: 18px;
        }

        .file-summary-heading h2 {
            margin: 0 0 6px;
            color: #214d36;
            font-size: 20px;
        }

        .file-summary-heading p {
            margin: 0;
            color: #849087;
            font-size: 13px;
        }

        /* PENCARIAN FILE */
        .file-search-form {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 18px;
            padding: 15px;
            background: #fff;
            border: 1px solid #e3ebe5;
            border-radius: 12px;
        }

        .file-search-input {
            flex: 1;
            min-width: 0;
            padding: 12px 14px;
            border: 1px solid #dce7df;
            border-radius: 8px;
            outline: none;
            font-size: 13px;
        }

        .file-search-input:focus {
            border-color: #28764a;
            box-shadow: 0 0 0 3px rgba(40,118,74,.08);
        }

        .file-search-button,
        .file-reset-button {
            padding: 12px 18px;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
        }

        .file-search-button {
            background: #28764a;
            color: white;
        }

        .file-search-button:hover {
            background: #205e3c;
        }

        .file-reset-button {
            background: #edf2ee;
            color: #52665a;
        }

        .file-reset-button:hover {
            background: #e1e9e2;
        }

        .file-search-result {
            margin-bottom: 15px;
            color: #78877d;
            font-size: 12px;
        }

        .file-summary-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 17px;
        }

        .file-summary-card {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            min-width: 0;
            padding: 20px;
            background: #f0f7f1;
            border: 1px solid #dceade;
            border-radius: 13px;
            text-decoration: none;
            transition: .2s ease;
        }

        .file-summary-card:nth-child(4n + 2) {
            background: #edf5f7;
            border-color: #d9e8eb;
        }

        .file-summary-card:nth-child(4n + 3) {
            background: #f3f5e9;
            border-color: #e5e8d5;
        }

        .file-summary-card:nth-child(4n + 4) {
            background: #eef2f8;
            border-color: #dce4ef;
        }

        .file-summary-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(30,65,43,.09);
        }

        .file-card-top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 17px;
        }

        .file-card-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 42px;
            height: 42px;
            flex-shrink: 0;
            border-radius: 10px;
            background: rgba(255,255,255,.7);
            color: #28764a;
            font-size: 21px;
        }

        .file-card-status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 10px;
            border-radius: 20px;
            background: rgba(255,255,255,.75);
            color: #28764a;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        .file-card-status .dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #2c9a59;
        }

        .file-card-status.history {
            color: #778078;
        }

        .file-card-status.history .dot {
            background: #9aa39c;
        }

        .file-card-name {
            margin: 0 0 8px;
            color: #214d36;
            font-size: 16px;
            font-weight: 800;
            line-height: 1.5;
            overflow-wrap: anywhere;
        }

        .file-card-description {
            margin: 0;
            color: #77857b;
            font-size: 12px;
        }

        .file-card-stats {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            margin-top: 18px;
        }

        .file-card-stat {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .file-card-stat strong {
            color: #20583b;
            font-size: 19px;
        }

        .file-card-stat span {
            color: #849087;
            font-size: 11px;
        }

        .file-card-link {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-top: 18px;
            padding-top: 13px;
            border-top: 1px solid rgba(50,100,65,.13);
            color: #216b43;
            font-size: 13px;
            font-weight: 700;
        }

        .file-card-link span:last-child {
            font-size: 18px;
        }

        .empty-files {
            grid-column: 1 / -1;
            padding: 35px 20px;
            text-align: center;
            background: #f7faf7;
            border: 1px dashed #cbdccf;
            border-radius: 13px;
        }

        .empty-files strong {
            display: block;
            margin-bottom: 7px;
            color: #214d36;
        }

        .empty-files p {
            margin: 0;
            color: #879188;
            font-size: 13px;
        }

        /* RESPONSIVE */
        @media (max-width: 900px) {
            .file-summary-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 700px) {
            .topbar {
                align-items: flex-start;
                flex-direction: column;
                padding: 15px;
            }

            .topbar-profile {
                width: 100%;
                box-sizing: border-box;
            }
        }

        @media (max-width: 600px) {
            .file-search-form {
                flex-wrap: wrap;
            }

            .file-search-input {
                flex-basis: 100%;
            }

            .file-search-button,
            .file-reset-button {
                flex: 1;
                text-align: center;
            }
        }
    </style>
</head>

<body>

<div class="app-container">

    {{-- SIDEBAR --}}
    <aside class="sidebar">

        <div class="brand">
            <div class="brand-icon">DE</div>

            <div>
                <h2>Data Excel</h2>
                <span>Admin</span>
            </div>
        </div>

        <p class="menu-label">MENU UTAMA</p>

        <nav class="sidebar-menu">

            <a href="{{ route('dashboard') }}" class="menu-item active">
                <span class="menu-icon">⌂</span>
                <span>Dashboard</span>
            </a>

            <a href="{{ route('kehadiran.index') }}" class="menu-item">
                <span class="menu-icon">▤</span>
                <span>Data Excel</span>
            </a>

            <a href="{{ route('riwayat.index') }}" class="menu-item">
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
                    <span>Administrator</span>
                </div>

            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit" class="logout-button">
                    ↪ &nbsp; Keluar
                </button>
            </form>

        </div>

    </aside>

    {{-- MAIN CONTENT --}}
    <main class="main-content">

        {{-- HEADER --}}
        <header class="topbar">

            <div>
                <h2>Dashboard</h2>
            </div>

            <div class="topbar-profile">

                <div class="topbar-avatar">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>

                <div class="topbar-profile-info">
                    <strong>{{ auth()->user()->name }}</strong>
                    <span>Pengguna</span>
                </div>

            </div>

        </header>

        {{-- WELCOME --}}
        <section class="welcome-section">

            <div>
                <h1>Selamat Datang!</h1>

                <p>
                    Kelola dan pantau data Excel melalui dashboard ini.
                </p>
            </div>

        </section>

        {{-- RINGKASAN DATA --}}
        <section class="dashboard-heading">

            <div>
                <h2>Ringkasan Data</h2>

                <p>
                    @if($batch)
                        File aktif: {{ $batch->nama_file }}
                    @else
                        Belum ada file Excel yang aktif.
                    @endif
                </p>
            </div>

        </section>

        {{-- STATISTIK --}}
        <section class="stat-grid">

            <div class="stat-card">
                <div class="stat-info">
                    <p>Total Data</p>
                    <h3>{{ number_format($totalData) }}</h3>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-info">
                    <p>Total Import</p>
                    <h3>{{ number_format($totalBatch) }}</h3>
                </div>
            </div>

        </section>

        {{-- RINGKASAN FILE EXCEL --}}
        <section class="file-summary-section">

            <div class="file-summary-heading">

                <h2>Ringkasan File Excel</h2>

                <p>
                    Pilih file Excel untuk melihat ringkasan kategori
                    dan seluruh data di dalamnya.
                </p>

            </div>

            {{-- PROSES PENCARIAN --}}
            @php
                $kataKunciFile = trim(request('cari_file', ''));

                $daftarFile = collect($ringkasanPerFile);

                if ($kataKunciFile !== '') {
                    $daftarFile = $daftarFile->filter(function ($item) use ($kataKunciFile) {
                        return str_contains(
                            strtolower($item['batch']->nama_file),
                            strtolower($kataKunciFile)
                        );
                    });
                }
            @endphp

            {{-- FORM PENCARIAN --}}
            <form action="{{ route('dashboard') }}" method="GET" class="file-search-form">

                <input
                    type="text"
                    name="cari_file"
                    class="file-search-input"
                    placeholder="Cari nama file Excel..."
                    value="{{ $kataKunciFile }}"
                >

                <button type="submit" class="file-search-button">
                    Cari
                </button>

                <a href="{{ route('dashboard') }}" class="file-reset-button">
                    Reset
                </a>

            </form>

            @if($kataKunciFile !== '')
                <p class="file-search-result">
                    Menampilkan {{ $daftarFile->count() }} file untuk pencarian
                    "{{ $kataKunciFile }}".
                </p>
            @endif

            {{-- KARTU FILE --}}
            <div class="file-summary-grid">

                @forelse($daftarFile as $item)

                    <a
                        href="{{ route('dashboard.kategori', [
                            'batch_id' => $item['batch']->id
                        ]) }}"
                        class="file-summary-card"
                    >

                        <div>

                            <div class="file-card-top">

                                <div class="file-card-icon">
                                    ▤
                                </div>

                                @if($item['batch']->status === 'aktif')

                                    <span class="file-card-status">
                                        <span class="dot"></span>
                                        File Aktif
                                    </span>

                                @else

                                    <span class="file-card-status history">
                                        <span class="dot"></span>
                                        Riwayat
                                    </span>

                                @endif

                            </div>

                            <h3 class="file-card-name">
                                {{ $item['batch']->nama_file }}
                            </h3>

                            <p class="file-card-description">
                                Diimpor pada
                                {{ $item['batch']->created_at->format('d-m-Y H:i') }}
                            </p>

                            <div class="file-card-stats">

                                <div class="file-card-stat">
                                    <strong>
                                        {{ number_format($item['total_data']) }}
                                    </strong>
                                    <span>Total Data</span>
                                </div>

                                <div class="file-card-stat">
                                    <strong>
                                        {{ number_format($item['total_kolom']) }}
                                    </strong>
                                    <span>Total Kolom</span>
                                </div>

                                <div class="file-card-stat">
                                    <strong>
                                        {{ number_format(count($item['ringkasan'])) }}
                                    </strong>
                                    <span>Kategori</span>
                                </div>

                            </div>

                        </div>

                        <div class="file-card-link">
                            <span>Lihat Detail File</span>
                            <span>→</span>
                        </div>

                    </a>

                @empty

                    <div class="empty-files">

                        <strong>
                            {{ $kataKunciFile !== '' ? 'File Tidak Ditemukan' : 'Belum Ada File Excel' }}
                        </strong>

                        <p>
                            {{ $kataKunciFile !== ''
                                ? 'Coba periksa kembali nama file yang kamu cari.'
                                : 'File Excel yang kamu impor akan muncul di bagian ini.' }}
                        </p>

                    </div>

                @endforelse

            </div>

        </section>

        {{-- DATA TERBARU --}}
        <section class="data-section" style="margin-top: 35px;">

            <div class="section-heading">

                <div>
                    <h2>Data Terbaru</h2>

                    <p>
                        Beberapa data terakhir dari file Excel aktif.
                    </p>
                </div>

                <a href="{{ route('kehadiran.index') }}" class="view-all">
                    Lihat Semua
                </a>

            </div>

            @if($dataTerbaru->count() > 0 && count($kolom) > 0)

                <div class="table-wrapper">

                    <table>

                        <thead>
                            <tr>
                                <th>No.</th>

                                @foreach($kolom as $namaKolom)
                                    <th>{{ $namaKolom }}</th>
                                @endforeach

                            </tr>
                        </thead>

                        <tbody>

                            @foreach($dataTerbaru as $data)

                                <tr>

                                    <td>{{ $data->nomor }}</td>

                                    @foreach($kolom as $namaKolom)

                                        @php
                                            $nilai = $data->data_json[$namaKolom] ?? '-';

                                            if (is_array($nilai) || is_object($nilai)) {
                                                $nilai = json_encode(
                                                    $nilai,
                                                    JSON_UNESCAPED_UNICODE
                                                );
                                            }
                                        @endphp

                                        <td>{{ $nilai }}</td>

                                    @endforeach

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            @else

                <div class="empty-data">
                    <p>Belum ada data untuk ditampilkan.</p>
                </div>

            @endif

        </section>

        {{-- FOOTER --}}
        <footer class="footer">
            <p>© {{ date('Y') }} Data Excel. Semua hak dilindungi.</p>
        </footer>

    </main>

</div>

</body>
</html>
