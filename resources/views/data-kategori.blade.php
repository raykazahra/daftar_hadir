
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Data Kategori - Data Excel</title>

    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}?v={{ filemtime(public_path('css/dashboard.css')) }}">

    <style>
        .category-file-info {
            padding: 18px 20px;
            margin-bottom: 24px;
            background: #f0f7f1;
            border: 1px solid #dceade;
            border-radius: 13px;
        }

        .category-file-info p {
            margin-bottom: 5px;
            color: #718078;
            font-size: 13px;
        }

        .category-file-info h3 {
            color: #20583b;
            font-size: 17px;
            overflow-wrap: anywhere;
        }

        .category-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }

        .category-heading h2 {
            color: #214d36;
            font-size: 20px;
        }

        .category-back {
            color: #216b43;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
        }

        @media (max-width: 600px) {
            .category-heading {
                align-items: flex-start;
                flex-direction: column;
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
            <h2>Data Excel</h2>
            <span>{{ auth()->user()->name }}</span>
        </header>

        {{-- JUDUL --}}
        <section class="welcome-section">

            <div>
                <h1>Data Excel</h1>

                <p>
                    Menampilkan data berdasarkan kategori
                    {{ $namaKolom }}: {{ $nilaiKategori }}
                </p>
            </div>

        </section>

        {{-- INFORMASI FILE --}}
        <section class="category-file-info">

            <p>Nama File Excel</p>

            <h3>{{ $batch->nama_file }}</h3>

        </section>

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
                    <p>Kategori Dipilih</p>
                    <h2 style="font-size: 18px;">
                        {{ $nilaiKategori }}
                    </h2>
                </div>
            </div>

            <div class="stat-card">
                <div>
                    <p>Total Data</p>
                    <h2>{{ number_format($dataPegawai->count()) }}</h2>
                </div>
            </div>

        </section>

        {{-- TABEL DATA --}}
        <section class="data-section">

            <div class="category-heading">

                <div>
                    <h2>Daftar Data Excel</h2>

                    <p>
                        Seluruh data dengan kategori
                        <strong>{{ $nilaiKategori }}</strong>.
                    </p>
                </div>

                <a
                    href="{{ route('dashboard.kategori', [
                        'batch_id' => $batch->id,
                        'kolom' => $namaKolom
                    ]) }}"
                    class="category-back"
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
                                        !preg_match(
                                            '/^(no|no\.|nomor|no urut|nomor urut|nomor data)$/iu',
                                            trim($namaKolomTabel)
                                        )
                                    )
                                        <th>{{ $namaKolomTabel }}</th>
                                    @endif

                                @endforeach

                            </tr>
                        </thead>

                        <tbody>

                            @foreach($dataPegawai as $data)

                                <tr>

                                    <td>{{ $loop->iteration }}</td>

                                    @foreach($kolom as $namaKolomTabel)

                                        @if(
                                            !preg_match(
                                                '/^(no|no\.|nomor|no urut|nomor urut|nomor data)$/iu',
                                                trim($namaKolomTabel)
                                            )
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
                    Tidak ada data Excel yang ditemukan.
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
