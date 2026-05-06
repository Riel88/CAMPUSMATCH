<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KampusMatch — Daftar</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/css/kampus.css">
</head>
<body class="auth-body">

<nav>
    <a href="/" class="logo">KampusMatch</a>
    <a href="/login" class="nav-link">Masuk →</a>
</nav>

<div class="auth-container">
    <p class="page-tag">Bergabung Sekarang</p>
    <h1 class="page-title">Buat Akun Baru</h1>
    <p class="page-desc">Daftarkan dirimu dan temukan jurusan yang paling cocok dengan kepribadianmu.</p>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="form-group">
            <label for="name" class="form-label">Nama Lengkap</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required autocomplete="name" autofocus
                class="form-input {{ $errors->has('name') ? 'is-invalid' : '' }}" placeholder="Nama lengkapmu">
            @error('name')
                <span class="invalid-feedback">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="email" class="form-label">Alamat Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email"
                class="form-input {{ $errors->has('email') ? 'is-invalid' : '' }}" placeholder="email@contoh.com">
            @error('email')
                <span class="invalid-feedback">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="password" class="form-label">Password</label>
            <input id="password" type="password" name="password" required autocomplete="new-password"
                class="form-input {{ $errors->has('password') ? 'is-invalid' : '' }}" placeholder="Minimal 8 karakter">
            @error('password')
                <span class="invalid-feedback">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="password-confirm" class="form-label">Konfirmasi Password</label>
            <input id="password-confirm" type="password" name="password_confirmation" required autocomplete="new-password"
                class="form-input" placeholder="Ulangi password">
        </div>

        <button type="submit" class="auth-submit-btn">Daftar Sekarang →</button>

        <div class="divider">atau</div>

        <div class="auth-alt-link">
            Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a>
        </div>
    </form>
</div>

</body>
</html>