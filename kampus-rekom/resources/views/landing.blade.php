<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KampusMatch — Temukan Jurusanmu</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/css/kampus.css">
</head>
<body class="landing-body">

<nav class="nav-fixed">
    <div class="logo">KampusMatch</div>
    @auth
        <div class="nav-user">
            <span>{{ auth()->user()->name }}</span>
            <form method="POST" action="{{ route('logout') }}" style="margin:0;">
                @csrf
                <button type="submit" class="nav-logout-btn">Keluar</button>
            </form>
        </div>
    @else
        <div class="nav-auth-links">
            <a href="{{ route('login') }}" class="nav-link">Masuk</a>
            <a href="{{ route('register') }}" class="nav-gold-link">Daftar →</a>
        </div>
    @endauth
</nav>

<section class="hero">
    <div class="hero-content">
        <span class="hero-tag">✦ AI-Powered · MBTI-Based</span>
        <h1>Temukan Jurusan <span>yang Tepat</span> Untukmu</h1>
        <p>Sistem rekomendasi cerdas berbasis kepribadian MBTI yang membantu kamu menemukan jurusan kuliah yang paling sesuai dengan karakter dan potensimu.</p>
        <div class="hero-btns">
            @auth
                <a href="{{ route('kuesioner') }}" class="btn-primary">Mulai Tes Sekarang →</a>
            @else
                <a href="{{ route('register') }}" class="btn-primary">Daftar & Mulai →</a>
                <a href="{{ route('login') }}" class="btn-secondary">Sudah Punya Akun</a>
            @endauth
        </div>
    </div>
</section>

<section class="stats">
    <div class="stat-item">
        <span class="stat-number">16</span>
        <span class="stat-label">Tipe Kepribadian MBTI</span>
    </div>
    <div class="stat-item">
        <span class="stat-number">20+</span>
        <span class="stat-label">Jurusan Tersedia</span>
    </div>
    <div class="stat-item">
        <span class="stat-number">93%</span>
        <span class="stat-label">Relevansi Rekomendasi</span>
    </div>
</section>

<section class="how" id="cara-kerja">
    <p class="section-label">Cara Kerja</p>
    <h2 class="section-title">Tiga Langkah Menuju Jurusan Idealmu</h2>
    <div class="steps">
        <div class="step">
            <div class="step-number">01</div>
            <h3>Daftar & Masuk</h3>
            <p>Buat akun dan masuk untuk memulai. Akunmu menyimpan hasil rekomendasi agar bisa diakses kapan saja.</p>
        </div>
        <div class="step">
            <div class="step-number">02</div>
            <h3>Ikuti Kuesioner MBTI</h3>
            <p>Jawab 4 pertanyaan singkat untuk mengetahui tipe kepribadian MBTI-mu. Sudah tahu MBTI-mu? Pilih langsung.</p>
        </div>
        <div class="step">
            <div class="step-number">03</div>
            <h3>Terima Rekomendasi</h3>
            <p>Dapatkan Top 3 rekomendasi jurusan paling sesuai dengan kepribadianmu, lengkap dengan alasan dan skor kecocokan.</p>
        </div>
    </div>
</section>

<section class="cta">
    <h2>Siap Menemukan Jurusanmu?</h2>
    <p>Mulai perjalananmu sekarang — gratis, cepat, dan akurat.</p>
    @auth
        <a href="{{ route('kuesioner') }}" class="btn-primary">Mulai Tes MBTI →</a>
    @else
        <a href="{{ route('register') }}" class="btn-primary">Mulai Tes MBTI →</a>
    @endauth
</section>

<footer>
    <span class="logo" style="font-size:1rem;">KampusMatch</span>
    <span>© 2025 · Sistem Rekomendasi Jurusan Berbasis MBTI</span>
</footer>

</body>
</html>