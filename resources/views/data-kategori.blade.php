
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Data Kategori - Daftar Hadir Pegawai</title>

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
            <h2>Data Pegawai</h2>
            <span>{{ auth()->user()->name }}</span>
        </header>

        {{-- JUDUL --}}
        <section class="welcome-section">

            <div>
                <h1>Data Pegawai</h1>

                <p>
                    Menampilkan data berdasarkan kategori
                    {{ $namaKolom }}: {{ $nilaiKategori }}
                </p>
            </div>

        </section>

        {{-- INFORMASI --}}
        <section class="stat-grid">

            <div class="stat-card">
                <div>
                    <p>Nama Kolom</p>
                    <h2 style="font-size: 18px;">
                        {{ $namaKolom }}
                    </h2>
                </div>
            </div>

            <div class="stat-card">
                <div>
                    <p>Kategori Dipilih</p>
                    <h2 style="font-size: 18px;">
                        {{ $nilaiKategori }}
                    </h2>
                </div>
            </div>

            <div class="stat-card">
                <div>
                    <p>Total Data</p>
                    <h2>{{ $dataPegawai->count() }}</h2>
                </div>
            </div>

        </section>

        {{-- TABEL DATA PEGAWAI --}}
        <section class="data-section">

            <div class="section-heading">

                <div>
                    <h2>Daftar Data Pegawai</h2>

                    <p>
                        Seluruh data dengan kategori
                        <strong>{{ $nilaiKategori }}</strong>.
                    </p>
                </div>

                <a
                    href="{{ route('dashboard.kategori', [
                        'kolom' => $namaKolom
                    ]) }}"
                    class="view-all"
                >
                    ← Kembali ke Kategori
                </a>

            </div>

            @if($dataPegawai->isNotEmpty())

                <div class="table-wrapper">

                    <table>

                        <thead>
                            <tr>
                                <th>No.</th>

                                @foreach($kolom as $namaKolomTabel)

                                    @if(
                                        strtolower(trim($namaKolomTabel)) !== 'no'
                                        && strtolower(trim($namaKolomTabel)) !== 'nomor'
                                    )
                                        <th>{{ $namaKolomTabel }}</th>
                                    @endif

                                @endforeach

                            </tr>
                        </thead>

                        <tbody>

                            @foreach($dataPegawai as $data)

                                <tr>

                                    {{-- NOMOR URUT SISTEM --}}
                                    <td>{{ $loop->iteration }}</td>

                                    {{-- DATA PEGAWAI --}}
                                    @foreach($kolom as $namaKolomTabel)

                                        @if(
                                            strtolower(trim($namaKolomTabel)) !== 'no'
                                            && strtolower(trim($namaKolomTabel)) !== 'nomor'
                                        )

                                            @php
                                                $nilai = $data->data_json[$namaKolomTabel] ?? '';

                                                if (is_array($nilai) || is_object($nilai)) {
                                                    $nilai = json_encode(
                                                        $nilai,
                                                        JSON_UNESCAPED_UNICODE
                                                    );
                                                }
                                            @endphp

                                            <td>{{ $nilai }}</td>

                                        @endif

                                    @endforeach

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            @else

                <div class="empty-data">
                    Tidak ada data pegawai yang ditemukan.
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
