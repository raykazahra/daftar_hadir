
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Detail Kategori - Daftar Hadir Pegawai</title>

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

            <a href="{{ route('dashboard') }}" class="menu-item">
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

    {{-- KONTEN UTAMA --}}
    <main class="main-content">

        <header class="topbar">
            <h2>Detail Kategori</h2>
            <span>{{ auth()->user()->name }}</span>
        </header>

        {{-- JUDUL HALAMAN --}}
        <section class="welcome-section">

            <div>
                <h1>Detail {{ $namaKolom }}</h1>

                <p>
                    Rincian seluruh kategori berdasarkan kolom
                    {{ $namaKolom }}.
                </p>
            </div>

        </section>

        {{-- RINGKASAN --}}
        <section class="stat-grid">

            <div class="stat-card">
                <div>
                    <p>Total Data Terisi</p>
                    <h2>{{ $totalData }}</h2>
                </div>
            </div>

            <div class="stat-card">
                <div>
                    <p>Total Kategori</p>
                    <h2>{{ $totalKategori }}</h2>
                </div>
            </div>

        </section>

        {{-- TABEL KATEGORI --}}
        <section class="data-section">

            <div class="section-heading">

                <div>
                    <h2>Daftar Kategori</h2>

                    <p>
                        Pilih kategori untuk melihat seluruh data pegawai.
                    </p>
                </div>

                <a href="{{ route('dashboard') }}" class="view-all">
                    ← Kembali ke Dashboard
                </a>

            </div>

            @if(count($kategori) > 0)

                <div class="table-wrapper">

                    <table>

                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Nama Kategori</th>
                                <th>Jumlah Data</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach($kategori as $nilai => $jumlah)

                                <tr>
                                    {{-- NOMOR URUT SATU KALI --}}
                                    <td>{{ $loop->iteration }}</td>

                                    <td>{{ $nilai }}</td>

                                    <td>{{ $jumlah }} data</td>

                                    <td>
                                        <a
                                            href="{{ route('dashboard.data-kategori', [
                                                'kolom' => $namaKolom,
                                                'nilai' => $nilai
                                            ]) }}"
                                            class="view-all"
                                        >
                                            Lihat Data →
                                        </a>
                                    </td>
                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            @else

                <div class="empty-data">
                    Belum ada kategori yang memiliki data terisi.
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
