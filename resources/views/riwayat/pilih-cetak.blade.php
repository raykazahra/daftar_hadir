
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Kolom Cetak - Daftar Hadir Pegawai</title>

    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}?v={{ filemtime(public_path('css/dashboard.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/riwayat.css') }}?v={{ filemtime(public_path('css/riwayat.css')) }}">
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
                <h1>Pilih Kolom Cetak</h1>
                <p>Tentukan data yang ingin dimasukkan ke dokumen cetak.</p>
            </div>
        </header>

        <section class="history-section">

            <div class="history-heading">
                <div>
                    <h2>{{ $batch->nama_file }}</h2>
                    <p>
                        Total {{ number_format($batch->jumlah_data) }} data
                        · {{ count($kolom) }} kolom
                    </p>
                </div>

                <a href="{{ route('riwayat.show', $batch->id) }}"
                   class="history-back">
                    ← Kembali
                </a>
            </div>

            @if(session('error'))
                <div class="alert-error">
                    {{ session('error') }}
                </div>
            @endif

            <div class="print-selection-card">

                <div class="print-selection-heading">
                    <h3>Kolom yang akan dicetak</h3>
                    <p>Centang kolom sesuai kebutuhanmu.</p>
                </div>

                @php
                    // Saring kolom nomor urut.
                    $kolomCetak = collect($kolom)->filter(function ($namaKolom) {
                        $nama = mb_strtolower(trim($namaKolom));

                        return !preg_match(
                            '/^(no|no\.|nomor|no urut|nomor urut|nomor data)$/u',
                            $nama
                        );
                    })->values();
                @endphp

                <div class="print-selection-actions">
                    <button type="button" id="pilihSemua">
                        Pilih Semua
                    </button>

                    <button type="button" id="hapusPilihan">
                        Hapus Pilihan
                    </button>
                </div>

                <form action="{{ route('riwayat.print.data', $batch->id) }}"
                      method="GET"
                      id="formCetak">

                    <div class="print-column-grid">

                        @forelse($kolomCetak as $index => $namaKolom)

                            <label class="print-column-item">
                                <input type="checkbox"
                                       name="kolom[]"
                                       value="{{ $namaKolom }}"
                                       checked>

                                <span>{{ $namaKolom }}</span>
                            </label>

                        @empty

                            <p>Kolom tidak tersedia.</p>

                        @endforelse

                    </div>

                    <div class="print-selection-footer">
                        <span id="jumlahPilihan">
                            {{ $kolomCetak->count() }} kolom dipilih
                        </span>

                        <button type="submit" class="history-print">
                            Lanjutkan Cetak →
                        </button>
                    </div>

                </form>

            </div>

        </section>

        <footer class="footer">
            © {{ date('Y') }} Sistem Informasi Kehadiran Pegawai
        </footer>

    </main>

</div>

<script>
    const checkboxKolom = document.querySelectorAll(
        'input[name="kolom[]"]'
    );

    const jumlahPilihan = document.getElementById('jumlahPilihan');

    function perbaruiJumlah() {
        const terpilih = document.querySelectorAll(
            'input[name="kolom[]"]:checked'
        ).length;

        jumlahPilihan.textContent = terpilih + ' kolom dipilih';
    }

    document.getElementById('pilihSemua').addEventListener('click', function () {
        checkboxKolom.forEach(function (checkbox) {
            checkbox.checked = true;
        });

        perbaruiJumlah();
    });

    document.getElementById('hapusPilihan').addEventListener('click', function () {
        checkboxKolom.forEach(function (checkbox) {
            checkbox.checked = false;
        });

        perbaruiJumlah();
    });

    checkboxKolom.forEach(function (checkbox) {
        checkbox.addEventListener('change', perbaruiJumlah);
    });

    document.getElementById('formCetak').addEventListener('submit', function (event) {
        const terpilih = document.querySelectorAll(
            'input[name="kolom[]"]:checked'
        ).length;

        if (terpilih === 0) {
            event.preventDefault();
            alert('Pilih minimal satu kolom untuk dicetak!');
        }
    });
</script>

</body>
</html>
