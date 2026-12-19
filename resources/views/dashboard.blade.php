
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Daftar Hadir Pegawai</title>

    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}?v={{ filemtime(public_path('css/dashboard.css')) }}">
</head>
<body>

<div class="app-container">

    {{-- SIDEBAR --}}
    <aside class="sidebar">

        <div class="brand">
            <div class="brand-icon">DH</div>

            <div>
                <h2>Daftar Hadir</h2>
                <span>Pegawai</span>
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

        <header class="topbar">
            <h2>Dashboard</h2>
            <span>{{ auth()->user()->name }}</span>
        </header>

        {{-- WELCOME --}}
        <section class="welcome-section">
            <div>
                <h1>Selamat Datang!</h1>
                <p>
                    Kelola dan pantau data kehadiran pegawai melalui dashboard ini.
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
                    <h3>{{ $totalData }}</h3>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-info">
                    <p>Total Kolom</p>
                    <h3>{{ $totalKolom }}</h3>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-info">
                    <p>Total Import</p>
                    <h3>{{ $totalBatch }}</h3>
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

                        // Hilangkan kolom khusus nomor urut.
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
            <p>© {{ date('Y') }} Daftar Hadir Pegawai</p>
        </footer>

    </main>

</div>

</body>
</html>
