
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Detail Kategori - Data Excel</title>

    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}?v={{ filemtime(public_path('css/dashboard.css')) }}">

    <style>
        .detail-file-info {
            padding: 18px 20px;
            margin-bottom: 24px;
            background: #f0f7f1;
            border: 1px solid #dceade;
            border-radius: 13px;
        }

        .detail-file-info p {
            margin: 0 0 5px;
            color: #718078;
            font-size: 13px;
        }

        .detail-file-info h3 {
            color: #20583b;
            font-size: 17px;
            overflow-wrap: anywhere;
        }

        /* PENCARIAN */
        .detail-search-form {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 18px;
            padding: 15px;
            background: #fff;
            border: 1px solid #e3ebe5;
            border-radius: 12px;
        }

        .detail-search-input {
            flex: 1;
            min-width: 0;
            padding: 12px 14px;
            border: 1px solid #dce7df;
            border-radius: 8px;
            outline: none;
            font-size: 13px;
        }

        .detail-search-input:focus {
            border-color: #28764a;
            box-shadow: 0 0 0 3px rgba(40,118,74,.08);
        }

        .detail-search-button,
        .detail-reset-button {
            padding: 12px 18px;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
        }

        .detail-search-button {
            background: #28764a;
            color: white;
        }

        .detail-search-button:hover {
            background: #205e3c;
        }

        .detail-reset-button {
            background: #edf2ee;
            color: #52665a;
        }

        .detail-reset-button:hover {
            background: #e1e9e2;
        }

        .detail-search-result {
            margin-bottom: 15px;
            color: #78877d;
            font-size: 12px;
        }

        /* KARTU KATEGORI */
        .file-category-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 16px;
        }

        .file-category-card {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            min-height: 155px;
            padding: 20px;
            color: inherit;
            text-decoration: none;
            background: #f0f7f1;
            border: 1px solid #dceade;
            border-radius: 13px;
            transition: .2s ease;
        }

        .file-category-card:nth-child(4n + 2) {
            background: #edf5f7;
            border-color: #d9e8eb;
        }

        .file-category-card:nth-child(4n + 3) {
            background: #f3f5e9;
            border-color: #e5e8d5;
        }

        .file-category-card:nth-child(4n + 4) {
            background: #eef2f8;
            border-color: #dce4ef;
        }

        .file-category-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(30, 65, 43, .09);
        }

        .file-category-card h3 {
            margin: 0 0 12px;
            color: #214d36;
            font-size: 17px;
            overflow-wrap: anywhere;
        }

        .file-category-card p {
            margin: 0 0 5px;
            color: #28764a;
            font-size: 14px;
            font-weight: 700;
        }

        .file-category-card span {
            color: #718078;
            font-size: 12px;
        }

        .file-category-link {
            padding-top: 13px;
            margin-top: 18px;
            border-top: 1px solid rgba(50, 100, 65, .13);
            color: #216b43;
            font-size: 13px;
            font-weight: 700;
        }

        /* TOMBOL KEMBALI */
        .detail-actions {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }

        .detail-actions h2 {
            color: #214d36;
            font-size: 20px;
        }

        .detail-back {
            color: #216b43;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
        }

        /* RESPONSIVE */
        @media (max-width: 600px) {
            .file-category-grid {
                grid-template-columns: 1fr;
            }

            .detail-search-form {
                flex-wrap: wrap;
            }

            .detail-search-input {
                flex-basis: 100%;
            }

            .detail-search-button,
            .detail-reset-button {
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

        {{-- JUDUL --}}
        <section class="welcome-section">

            <div>

                @if($namaKolom)

                    <h1>Detail {{ $namaKolom }}</h1>

                    <p>
                        Rincian kategori dari file Excel yang dipilih.
                    </p>

                @else

                    <h1>Ringkasan Kategori File</h1>

                    <p>
                        Pilih kolom untuk melihat rincian data berdasarkan kategori.
                    </p>

                @endif

            </div>

        </section>

        {{-- INFORMASI FILE --}}
        <section class="detail-file-info">

            <p>Nama File Excel</p>

            <h3>{{ $batch->nama_file }}</h3>

        </section>

        {{-- JIKA BELUM MEMILIH KOLOM --}}
        @if(!$namaKolom)

            @php
                $kataKunci = trim(request('cari', ''));

                $daftarKategori = collect($ringkasan);

                if ($kataKunci !== '') {
                    $daftarKategori = $daftarKategori->filter(function ($item) use ($kataKunci) {
                        return str_contains(
                            strtolower($item['kolom']),
                            strtolower($kataKunci)
                        );
                    });
                }
            @endphp

            <section class="summary-section">

                <div class="section-heading">

                    <div>
                        <h2>Ringkasan Kategori</h2>

                        <p>
                            Pilih salah satu kotak untuk melihat detail kategorinya.
                        </p>
                    </div>

                    <a href="{{ route('dashboard') }}" class="detail-back">
                        ← Kembali ke Dashboard
                    </a>

                </div>

                {{-- FORM PENCARIAN KOLOM --}}
                <form
                    action="{{ route('dashboard.kategori', ['batch_id' => $batch->id]) }}"
                    method="GET"
                    class="detail-search-form"
                >

                    <input
                        type="text"
                        name="cari"
                        class="detail-search-input"
                        placeholder="Cari nama kolom..."
                        value="{{ $kataKunci }}"
                    >

                    <button type="submit" class="detail-search-button">
                        Cari
                    </button>

                    <a
                        href="{{ route('dashboard.kategori', ['batch_id' => $batch->id]) }}"
                        class="detail-reset-button"
                    >
                        Reset
                    </a>

                </form>

                @if($kataKunci !== '')
                    <p class="detail-search-result">
                        Menampilkan {{ $daftarKategori->count() }} kolom untuk pencarian
                        "{{ $kataKunci }}".
                    </p>
                @endif

                {{-- KARTU KATEGORI --}}
                <div class="file-category-grid">

                    @forelse($daftarKategori as $item)

                        <a
                            href="{{ route('dashboard.kategori', [
                                'batch_id' => $batch->id,
                                'kolom' => $item['kolom']
                            ]) }}"
                            class="file-category-card"
                        >

                            <div>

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

                            <div class="file-category-link">
                                Lihat Detail →
                            </div>

                        </a>

                    @empty

                        <div class="empty-data">
                            <p>
                                {{ $kataKunci !== ''
                                    ? 'Kolom yang kamu cari tidak ditemukan.'
                                    : 'Belum ada ringkasan kategori yang bisa ditampilkan.' }}
                            </p>
                        </div>

                    @endforelse

                </div>

            </section>

        {{-- JIKA SUDAH MEMILIH KOLOM --}}
        @else

            @php
                $kataKunci = trim(request('cari', ''));

                $daftarNilaiKategori = collect($kategori);

                if ($kataKunci !== '') {
                    $daftarNilaiKategori = $daftarNilaiKategori->filter(function ($jumlah, $nilai) use ($kataKunci) {
                        return str_contains(
                            strtolower((string) $nilai),
                            strtolower($kataKunci)
                        );
                    });
                }
            @endphp

            {{-- STATISTIK --}}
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
                        <p>Total Data Terisi</p>
                        <h2>{{ number_format($totalData) }}</h2>
                    </div>
                </div>

                <div class="stat-card">
                    <div>
                        <p>Total Kategori</p>
                        <h2>{{ number_format($totalKategori) }}</h2>
                    </div>
                </div>

            </section>

            {{-- TABEL KATEGORI --}}
            <section class="data-section">

                <div class="section-heading">

                    <div>
                        <h2>Daftar Kategori</h2>

                        <p>
                            Pilih kategori untuk melihat seluruh data di dalamnya.
                        </p>
                    </div>

                    <a
                        href="{{ route('dashboard.kategori', [
                            'batch_id' => $batch->id
                        ]) }}"
                        class="view-all"
                    >
                        ← Kembali ke Ringkasan File
                    </a>

                </div>

                {{-- FORM PENCARIAN NILAI --}}
                <form
                    action="{{ route('dashboard.kategori', [
                        'batch_id' => $batch->id,
                        'kolom' => $namaKolom
                    ]) }}"
                    method="GET"
                    class="detail-search-form"
                >

                    <input
                        type="hidden"
                        name="batch_id"
                        value="{{ $batch->id }}"
                    >

                    <input
                        type="hidden"
                        name="kolom"
                        value="{{ $namaKolom }}"
                    >

                    <input
                        type="text"
                        name="cari"
                        class="detail-search-input"
                        placeholder="Cari nama atau nilai kategori..."
                        value="{{ $kataKunci }}"
                    >

                    <button type="submit" class="detail-search-button">
                        Cari
                    </button>

                    <a
                        href="{{ route('dashboard.kategori', [
                            'batch_id' => $batch->id,
                            'kolom' => $namaKolom
                        ]) }}"
                        class="detail-reset-button"
                    >
                        Reset
                    </a>

                </form>

                @if($kataKunci !== '')
                    <p class="detail-search-result">
                        Menampilkan {{ $daftarNilaiKategori->count() }} kategori dari
                        pencarian "{{ $kataKunci }}".
                    </p>
                @endif

                @if($daftarNilaiKategori->count() > 0)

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

                                @foreach($daftarNilaiKategori as $nilai => $jumlah)

                                    <tr>

                                        <td>{{ $loop->iteration }}</td>

                                        <td>{{ $nilai }}</td>

                                        <td>
                                            {{ number_format($jumlah) }} data
                                        </td>

                                        <td>

                                            <a
                                                href="{{ route('dashboard.data-kategori', [
                                                    'batch_id' => $batch->id,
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
                        <p>
                            {{ $kataKunci !== ''
                                ? 'Kategori yang kamu cari tidak ditemukan.'
                                : 'Belum ada kategori yang memiliki data terisi.' }}
                        </p>
                    </div>

                @endif

            </section>

        @endif

        {{-- FOOTER --}}
        <footer class="footer">
            <p>© {{ date('Y') }} Data Excel</p>
        </footer>

    </main>

</div>

</body>
</html>
