<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KampusMatch — Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/css/kampus.css">
</head>
<body class="auth-body">

<nav>
    <a href="/" class="logo">KampusMatch</a>
    <a href="/register" class="nav-link">Daftar →</a>
</nav>

<div class="auth-container">
    <p class="page-tag">Selamat Datang Kembali</p>
    <h1 class="page-title">Masuk ke Akunmu</h1>
    <p class="page-desc">Lanjutkan perjalanan menemukan jurusan yang tepat untukmu.</p>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="form-group">
            <label for="email" class="form-label">Alamat Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus
                class="form-input {{ $errors->has('email') ? 'is-invalid' : '' }}" placeholder="email@contoh.com">
            @error('email')
                <span class="invalid-feedback">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="password" class="form-label">Password</label>
            <input id="password" type="password" name="password" required autocomplete="current-password"
                class="form-input {{ $errors->has('password') ? 'is-invalid' : '' }}" placeholder="Masukkan password">
            @error('password')
                <span class="invalid-feedback">{{ $message }}</span>
            @enderror
        </div>

        <div class="remember-row">
            <input type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
            <label for="remember">Ingat saya</label>
        </div>

        <button type="submit" class="auth-submit-btn">Masuk →</button>

        <div class="divider">atau</div>

        <div class="auth-alt-link">
            Belum punya akun? <a href="{{ route('register') }}">Daftar sekarang</a>
        </div>

        @if (Route::has('password.request'))
            <a href="{{ route('password.request') }}" class="forgot-link">Lupa password?</a>
        @endif
    </form>
</div>

</body>
</html>