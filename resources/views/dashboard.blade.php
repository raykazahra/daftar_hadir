
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Data Excel</title>

    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}?v={{ filemtime(public_path('css/dashboard.css')) }}">

    <style>
        /* HEADER DASHBOARD */
        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            padding: 15px 20px;
            margin-bottom: 25px;
            background: #ffffff;
            border: 1px solid #e3ebe5;
            border-radius: 14px;
            box-shadow: 0 3px 12px rgba(30, 65, 43, .04);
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

        /* KOTAK STATISTIK */
        .stat-card:nth-child(1) {
            background: #edf7ef;
            border-color: #d8eadb;
        }

        .stat-card:nth-child(2) {
            background: #edf5f8;
            border-color: #d8e8ed;
        }

        .stat-card:nth-child(3) {
            background: #f2f3e9;
            border-color: #e5e8d5;
        }

        .stat-card p {
            color: #65766a;
        }

        .stat-card h3 {
            color: #20583b;
        }

        /* KOTAK RINGKASAN KATEGORI */
        .summary-card {
            background: #f0f7f1;
            border: 1px solid #dceade;
            border-radius: 13px;
            transition: .2s ease;
        }

        .summary-card:nth-child(4n + 2) {
            background: #edf5f7;
            border-color: #d9e8eb;
        }

        .summary-card:nth-child(4n + 3) {
            background: #f3f5e9;
            border-color: #e5e8d5;
        }

        .summary-card:nth-child(4n + 4) {
            background: #eef2f8;
            border-color: #dce4ef;
        }

        .summary-card:hover {
            transform: translateY(-3px);
            filter: brightness(.98);
            box-shadow: 0 8px 20px rgba(30, 65, 43, .09);
        }

        .summary-card-content h3 {
            color: #214d36;
        }

        .summary-card-content p {
            color: #28764a;
        }

        .summary-card-link {
            border-top-color: rgba(50, 100, 65, .13);
            color: #216b43;
        }

        /* FILE AKTIF */
        .dashboard-heading p {
            max-width: 100%;
            overflow-wrap: anywhere;
            line-height: 1.6;
        }

        /* RESPONSIVE */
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
                    <p>Total Kolom</p>
                    <h3>{{ number_format($totalKolom) }}</h3>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-info">
                    <p>Total Import</p>
                    <h3>{{ number_format($totalBatch) }}</h3>
                </div>
            </div>

        </section>

        {{-- RINGKASAN KATEGORI --}}
        <section class="summary-section">

            <div class="section-heading">
                <div>
                    <h2>Ringkasan Kategori</h2>
                    <p>
                        Pilih salah satu kolom untuk melihat rincian datanya.
                    </p>
                </div>
            </div>

            <div class="summary-grid">

                @php
                    $ringkasanTampil = collect($ringkasan)->filter(function ($item) {
                        $namaKolom = mb_strtolower(trim($item['kolom']));

                        return !preg_match(
                            '/^(no|no\.|nomor|no urut|nomor urut|nomor data)$/u',
                            $namaKolom
                        );
                    });
                @endphp

                @forelse($ringkasanTampil as $item)

                    <a href="{{ route('dashboard.kategori', ['kolom' => $item['kolom']]) }}"
                       class="summary-card">

                        <div class="summary-card-content">

                            <h3>{{ $item['kolom'] }}</h3>

                            <p>
                                {{ number_format($item['total_data']) }}
                                data terisi
                            </p>

                            <span>
                                {{ number_format($item['total_kategori']) }}
                                kategori berbeda
                            </span>

                        </div>

                        <div class="summary-card-link">
                            Lihat Detail →
                        </div>

                    </a>

                @empty

                    <div class="empty-summary">
                        <p>
                            Belum ada ringkasan data yang bisa ditampilkan.
                        </p>
                    </div>

                @endforelse

            </div>

        </section>

        {{-- DATA TERBARU --}}
        <section class="data-section">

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
