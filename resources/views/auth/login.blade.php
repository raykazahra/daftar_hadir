<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - Data Excel</title>

   <link rel="stylesheet" href="{{ asset('css/login.css') }}?v={{ filemtime(public_path('css/login.css')) }}">
</head>
<body>

    <div class="login-container">

        <div class="login-card">

            <div class="login-header">
                <h1>Data Excel</h1>
                <p>Sistem Informasi Data Excel</p>
            </div>

            {{-- PESAN REGISTRASI BERHASIL --}}
            @if (session('success'))
                <div class="alert success-alert">
                    {{ session('success') }}
                </div>
            @endif

            {{-- EMAIL BELUM TERDAFTAR --}}
            @if (session('belum_terdaftar'))
                <div class="alert error-alert">
                    <strong>Email belum terdaftar!</strong>

                    <p>
                        Silakan buat akun terlebih dahulu
                        sebelum masuk ke sistem.
                    </p>

                </div>
            @endif

            {{-- PASSWORD SALAH --}}
            @if (session('error'))
                <div class="alert error-alert">
                    {{ session('error') }}
                </div>
            @endif

            {{-- VALIDASI INPUT --}}
            @if ($errors->any())
                <div class="alert error-alert">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ url('/login') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="email">Email</label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="Masukkan email kamu"
                        value="{{ old('email') }}"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="password">Password</label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Masukkan password"
                        required
                    >
                </div>

                <button type="submit" class="login-button">
                    Masuk
                </button>

            </form>

            <div class="register-link">
                <p>Belum punya akun?</p>

                <a href="{{ url('/register') }}">
                    Daftar sekarang
                </a>
            </div>

        </div>

    </div>

</body>
</html>
