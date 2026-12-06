
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Riwayat - Daftar Hadir Pegawai</title>

    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/riwayat.css') }}">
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

        <header class="topbar">
            <div>
                <h1>Detail Riwayat</h1>
                <p>Data kehadiran dari file Excel yang dipilih</p>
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

            <div class="history-heading">
                <div>
                    <h2>{{ $batch->nama_file }}</h2>

                    <p>
                        Tanggal import:
                        {{ $batch->created_at->format('d-m-Y H:i') }}
                    </p>

                    <p>
                        Jumlah data: {{ $batch->jumlah_data }} data
                    </p>
                </div>

                <div class="history-heading-actions">

                    <button type="button"
                            onclick="window.print()"
                            class="history-print">
                        🖨 Cetak Data
                    </button>

                    <a href="{{ route('riwayat.index') }}" class="history-back">
                        ← Kembali ke Riwayat
                    </a>

                </div>
            </div>

            <div class="history-table-wrapper">

                <table class="history-table">

                    <thead>
                        <tr>
                            @forelse ($batch->kolom_json ?? [] as $namaKolom)
                                <th>{{ $namaKolom }}</th>
                            @empty
                                <th>Informasi</th>
                            @endforelse
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($kehadirans as $data)

                            <tr>
                                @foreach ($batch->kolom_json ?? [] as $namaKolom)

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
                                <td colspan="{{ max(count($batch->kolom_json ?? []), 1) }}"
                                    class="history-empty">
                                    Tidak ada data pada file ini.
                                </td>
                            </tr>

                        @endforelse
                    </tbody>

                </table>

                <div class="history-pagination">
                    {{ $kehadirans->links() }}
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
