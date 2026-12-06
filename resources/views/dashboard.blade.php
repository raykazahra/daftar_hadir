
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Daftar Hadir Pegawai</title>

    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
</head>
<body>

<div class="app-container">

    <aside class="sidebar">
        <div class="brand">
            <div class="brand-icon">DH</div>
            <div>
                <h2>DAFTAR HADIR</h2>
                <span>Sistem Informasi Pegawai</span>
            </div>
        </div>

        <div class="menu-label">MENU UTAMA</div>

        <nav class="sidebar-menu">

            <a href="{{ route('dashboard') }}"
               class="menu-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <span class="menu-icon">▦</span>
                <span>Dashboard</span>
            </a>

            <a href="{{ route('kehadiran.index') }}"
               class="menu-item {{ request()->routeIs('kehadiran.*') ? 'active' : '' }}">
                <span class="menu-icon">▤</span>
                <span>Data Excel</span>
            </a>

            <a href="{{ route('riwayat.index') }}"
               class="menu-item {{ request()->routeIs('riwayat.*') ? 'active' : '' }}">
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

        <header class="topbar">
            <div>
                <h1>Dashboard</h1>
                <p>Ringkasan informasi kehadiran pegawai</p>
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

        <section class="welcome-section">
            <div>
                <span class="welcome-tag">SISTEM INFORMASI KEHADIRAN</span>
                <h2>Selamat Datang, {{ auth()->user()->name }}!</h2>
                <p>Kelola dan pantau data kehadiran pegawai dengan lebih mudah.</p>
            </div>

            <div class="welcome-decoration">DH</div>
        </section>

        <section class="section-heading">
            <div>
                <h3>Ringkasan Data</h3>
                <p>
                    @if ($batch)
                        Ringkasan dari {{ $batch->nama_file }}
                    @else
                        Belum ada data Excel yang diimpor.
                    @endif
                </p>
            </div>
        </section>

        <section class="stat-grid">

            <div class="stat-card">
                <div class="stat-icon icon-green">♙</div>
                <div class="stat-info">
                    <span>Total Pegawai</span>
                    <h2>{{ $totalPegawai }}</h2>
                    <small>Jumlah seluruh baris data</small>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon icon-blue">✓</div>
                <div class="stat-info">
                    <span>Total Hadir</span>
                    <h2>{{ $totalHadir ?? '-' }}</h2>
                    <small>Jumlah kehadiran</small>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon icon-orange">◷</div>
                <div class="stat-info">
                    <span>Total Izin</span>
                    <h2>{{ $totalIzin ?? '-' }}</h2>
                    <small>Jumlah izin</small>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon icon-purple">⌖</div>
                <div class="stat-info">
                    <span>Total Kecamatan</span>
                    <h2>{{ $totalKecamatan ?? '-' }}</h2>
                    <small>Kecamatan terdata</small>
                </div>
            </div>

        </section>

        <section class="data-section">

            <div class="section-heading">
                <div>
                    <h3>Data Kehadiran Terbaru</h3>
                    <p>Menampilkan lima data dari Excel aktif.</p>
                </div>

                <a href="{{ route('kehadiran.index') }}" class="view-all">
                    Lihat Semua →
                </a>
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

                        @forelse ($dataTerbaru as $data)

                            <tr>
                                @foreach ($kolom as $namaKolom)

                                    @php
                                        $nilai = $data->data_json[$namaKolom] ?? '';
                                    @endphp

                                    <td>
                                        {{ $nilai !== null && $nilai !== '' ? $nilai : '-' }}
                                    </td>

                                @endforeach
                            </tr>

                        @empty

                            <tr>
                                <td colspan="{{ max(count($kolom), 1) }}"
                                    class="empty-data">
                                    Belum ada data Excel yang diimpor.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </section>

        <footer class="footer">
            © {{ date('Y') }} Sistem Informasi Kehadiran Pegawai
        </footer>

    </main>

</div>

</body>
</html>
