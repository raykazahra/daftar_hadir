
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Daftar Hadir</title>
    <link rel="stylesheet" href="{{ asset('css/register.css') }}">
</head>
<body>

    <div class="register-container">
        <div class="register-card">

            <h1>Buat Akun</h1>
            <p class="subtitle">Daftar untuk mengakses data kehadiran</p>

            @if ($errors->any())
                <div class="error-message">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ url('/register') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="name"
                        placeholder="Masukkan nama lengkap"
                        value="{{ old('name') }}" required>
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email"
                        placeholder="Masukkan email"
                        value="{{ old('email') }}" required>
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password"
                        placeholder="Minimal 6 karakter" required>
                </div>

                <div class="form-group">
                    <label>Konfirmasi Password</label>
                    <input type="password" name="password_confirmation"
                        placeholder="Ulangi password" required>
                </div>

                <button type="submit">Daftar</button>
            </form>

            <p class="login-link">
                Sudah punya akun?
                <a href="{{ url('/login') }}">Masuk</a>
            </p>

        </div>
    </div>

</body>
</html>
