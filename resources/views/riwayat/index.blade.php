
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Import - Daftar Hadir Pegawai</title>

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
                <h1>Riwayat Import</h1>
                <p>Daftar file Excel yang pernah kamu impor</p>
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
                    <h2>Riwayat Import Excel</h2>
                    <p>Aktifkan atau hapus file Excel yang pernah kamu impor.</p>
                </div>

                <a href="{{ route('kehadiran.index') }}" class="history-back">
                    ← Kembali ke Data Excel
                </a>
            </div>

            @if (session('success'))
                <div class="alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="alert-error">
                    {{ session('error') }}
                </div>
            @endif

            <div class="history-table-wrapper">

                <table class="history-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama File</th>
                            <th>Jumlah Data</th>
                            <th>Tanggal Import</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($riwayats as $riwayat)
                            <tr>
                                <td>{{ $riwayats->firstItem() + $loop->index }}</td>

                                <td>{{ $riwayat->nama_file }}</td>

                                <td>{{ $riwayat->jumlah_data }} data</td>

                                <td>{{ $riwayat->created_at->format('d-m-Y H:i') }}</td>

                                <td>
                                    @if ($riwayat->status === 'aktif')
                                        <span class="status-aktif">Aktif</span>
                                    @else
                                        <span class="status-riwayat">Riwayat</span>
                                    @endif
                                </td>

                                <td>
                                    <div class="history-action-group">

                                        <a href="{{ route('riwayat.show', $riwayat->id) }}"
                                           class="history-detail">
                                            Lihat Data
                                        </a>

                                        @if ($riwayat->status !== 'aktif')

                                            <form action="{{ route('riwayat.activate', $riwayat->id) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Aktifkan file Excel ini? Data Dashboard dan Data Excel akan beralih ke file ini.');">
                                                @csrf

                                                <button type="submit" class="history-activate">
                                                    Aktifkan
                                                </button>
                                            </form>

                                            <form action="{{ route('riwayat.destroy', $riwayat->id) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Yakin ingin menghapus riwayat import ini beserta seluruh datanya? Data yang dihapus tidak bisa dikembalikan.');">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="history-delete">
                                                    Hapus
                                                </button>
                                            </form>

                                        @else

                                            <span class="history-current">
                                                Sedang digunakan
                                            </span>

                                        @endif

                                    </div>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="6" class="history-empty">
                                    Belum ada file Excel yang diimpor.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="history-pagination">
                    {{ $riwayats->links() }}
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
