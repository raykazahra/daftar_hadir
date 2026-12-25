```blade
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Riwayat Import - Data Excel</title>

    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}?v={{ filemtime(public_path('css/dashboard.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/riwayat.css') }}?v={{ filemtime(public_path('css/riwayat.css')) }}">

    <style>
        .main-content > .topbar {
            display: flex !important;
            justify-content: space-between !important;
            align-items: center !important;
            gap: 20px;
            width: 100%;
            padding: 20px 24px !important;
            margin-bottom: 28px;
            background: #fff !important;
            border: 1px solid #e3ebe5 !important;
            border-radius: 14px !important;
            box-shadow: 0 3px 12px rgba(23,77,53,.05) !important;
        }

        .topbar-heading h1 {
            margin: 0 0 5px;
            color: #174d35;
            font-size: 27px;
        }

        .topbar-heading p {
            margin: 0;
            color: #7a877e;
            font-size: 14px;
        }

        .main-content > .topbar .topbar-profile {
            display: flex !important;
            align-items: center;
            gap: 12px;
            padding: 0 !important;
            margin: 0 !important;
            background: transparent !important;
            border: none !important;
            box-shadow: none !important;
        }

        .topbar-profile .profile-avatar {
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

        .profile-details strong {
            display: block;
            color: #26352c;
            font-size: 14px;
        }

        .profile-details span {
            display: block;
            margin-top: 3px;
            color: #879188;
            font-size: 12px;
        }

        /* TOOLBAR RIWAYAT */

        .history-tools {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin: 22px 0;
        }

        .history-search {
            display: flex;
            align-items: center;
            flex: 1;
            min-width: 240px;
            max-width: 480px;
            gap: 9px;
        }

        .history-search input {
            width: 100%;
            min-width: 0;
            height: 44px;
            padding: 0 14px;
            border: 1px solid #dce7df;
            border-radius: 9px;
            outline: none;
            background: #fff;
            color: #26352c;
            font-size: 14px;
        }

        .history-search input:focus {
            border-color: #28764b;
            box-shadow: 0 0 0 3px rgba(40,118,75,.10);
        }

        .search-button {
            height: 44px;
            padding: 0 19px;
            border: none;
            border-radius: 9px;
            background: #28764b;
            color: #fff;
            font-weight: 600;
            cursor: pointer;
        }

        .search-button:hover {
            background: #174d35;
        }

        .search-reset {
            color: #718078;
            font-size: 13px;
            text-decoration: none;
            white-space: nowrap;
        }

        .search-reset:hover {
            color: #174d35;
        }

        /* TOMBOL REKAP SEMUA DATA */

        .history-export-form {
            margin: 0;
            padding: 0;
            flex-shrink: 0;
        }

        .history-export-all {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 44px;
            padding: 0 18px;
            border: none;
            border-radius: 9px;
            background: #174d35;
            color: #fff;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: .2s;
        }

        .history-export-all:hover {
            background: #236644;
            transform: translateY(-1px);
        }

        .history-export-all:active {
            transform: scale(.98);
        }

        .history-total {
            margin: 0 0 15px;
            color: #78857c;
            font-size: 13px;
        }

        .history-total strong {
            color: #174d35;
        }

        .history-empty {
            padding: 35px 15px !important;
            text-align: center;
        }

        .empty-history {
            display: flex;
            align-items: center;
            flex-direction: column;
            gap: 8px;
        }

        .empty-history strong {
            color: #26352c;
        }

        .empty-history p {
            margin: 0;
            color: #879188;
            font-size: 13px;
        }

        @media (max-width: 768px) {
            .main-content > .topbar {
                align-items: flex-start !important;
                flex-direction: column;
                padding: 18px !important;
            }

            .main-content > .topbar .topbar-profile {
                width: 100%;
                padding-top: 14px !important;
                border-top: 1px solid #edf1ed !important;
            }

            .history-tools {
                align-items: stretch;
                flex-direction: column;
            }

            .history-search {
                max-width: none;
                width: 100%;
            }

            .history-export-form {
                width: 100%;
            }

            .history-export-all {
                width: 100%;
            }
        }
    </style>
</head>

<body class="history-page">

<div class="app-container">

    {{-- SIDEBAR --}}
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

    {{-- KONTEN UTAMA --}}
    <main class="main-content">

        {{-- HEADER --}}
        <header class="topbar">

            <div class="topbar-heading">
                <h1>Riwayat Import</h1>
                <p>Daftar file Excel yang pernah kamu impor</p>
            </div>

            <div class="topbar-profile">

                <div class="profile-avatar">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>

                <div class="profile-details">
                    <strong>{{ auth()->user()->name }}</strong>
                    <span>Pengguna</span>
                </div>

            </div>

        </header>

        {{-- RIWAYAT IMPORT --}}
        <section class="history-section">

            <div class="history-heading">

                <div>
                    <h2>Riwayat Import Excel</h2>
                    <p>Kelola file Excel yang pernah kamu impor.</p>
                </div>

                <a href="{{ route('kehadiran.index') }}" class="history-back">
                    ← Kembali ke Data Excel
                </a>

            </div>

            {{-- PESAN SUKSES --}}
            @if (session('success'))
                <div class="alert-success">
                    {{ session('success') }}
                </div>
            @endif

            {{-- PESAN ERROR --}}
            @if (session('error'))
                <div class="alert-error">
                    {{ session('error') }}
                </div>
            @endif

            {{-- PENCARIAN DAN REKAP SEMUA --}}
            <div class="history-tools">

                <form action="{{ route('riwayat.index') }}"
                      method="GET"
                      class="history-search">

                    <input
                        type="text"
                        name="search"
                        placeholder="Cari nama file Excel..."
                        value="{{ request('search') }}"
                    >

                    <button type="submit" class="search-button">
                        Cari
                    </button>

                    @if (request('search'))
                        <a href="{{ route('riwayat.index') }}"
                           class="search-reset">
                            Reset
                        </a>
                    @endif

                </form>

                {{-- TOMBOL DOWNLOAD REKAP SEMUA DATA --}}
                <form action="{{ route('riwayat.rekap.semua') }}"
                      method="GET"
                      class="history-export-form">

                    <button type="submit" class="history-export-all">
                        📊 Rekap Semua Data Sekolah
                    </button>

                </form>

            </div>

            {{-- JUMLAH FILE --}}
            <p class="history-total">
                Menampilkan
                <strong>{{ $riwayats->total() }}</strong>
                file

                @if (request('search'))
                    untuk pencarian
                    <strong>"{{ request('search') }}"</strong>
                @else
                    dari total
                    <strong>{{ $totalFile ?? $riwayats->total() }}</strong>
                    file import.
                @endif
            </p>

            {{-- TABEL RIWAYAT --}}
            <div class="history-table-wrapper">

                <table class="history-table">

                    <thead>
                        <tr>
                            <th class="history-number">No</th>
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

                                <td class="history-number">
                                    {{ $riwayats->firstItem() + $loop->index }}
                                </td>

                                <td class="history-filename">
                                    <span>{{ $riwayat->nama_file }}</span>
                                </td>

                                <td>
                                    {{ number_format($riwayat->jumlah_data) }} data
                                </td>

                                <td class="history-date">
                                    {{ $riwayat->created_at->format('d-m-Y H:i') }}
                                </td>

                                <td>

                                    @if ($riwayat->status === 'aktif')

                                        <span class="status-aktif">
                                            <span class="status-dot"></span>
                                            Aktif
                                        </span>

                                    @else

                                        <span class="status-riwayat">
                                            Riwayat
                                        </span>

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
                                                <span class="current-dot"></span>
                                                Sedang digunakan
                                            </span>

                                        @endif

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="6" class="history-empty">

                                    <div class="empty-history">
                                        <span class="empty-icon">▤</span>

                                        @if (request('search'))
                                            <strong>File tidak ditemukan</strong>

                                            <p>
                                                Tidak ada file Excel dengan nama
                                                "{{ request('search') }}".
                                            </p>
                                        @else
                                            <strong>Belum ada riwayat import</strong>

                                            <p>
                                                File Excel yang kamu impor akan muncul di sini.
                                            </p>
                                        @endif
                                    </div>

                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

                {{-- PAGINATION --}}
                @if ($riwayats->hasPages())

                    <div class="history-pagination">
                        {{ $riwayats->links() }}
                    </div>

                @endif

            </div>

        </section>

        {{-- FOOTER --}}
        <footer class="footer">
            © {{ date('Y') }} Data Excel. Semua hak dilindungi.
        </footer>

    </main>

</div>

</body>
</html>
```