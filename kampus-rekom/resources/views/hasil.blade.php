<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KampusMatch — Hasil Rekomendasi</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/css/kampus.css">
</head>
<body>

<nav>
    <a href="/" class="logo">KampusMatch</a>
    @auth
        <div class="nav-user">
            <span>{{ auth()->user()->name }}</span>
            <form method="POST" action="{{ route('logout') }}" style="margin:0;">
                @csrf
                <button type="submit" class="nav-logout-btn">Keluar</button>
            </form>
        </div>
    @else
        <a href="/kuesioner" class="back-btn">← Coba Lagi</a>
    @endauth
</nav>

<div class="hasil-container">
    <div class="hasil-header">
        <div class="mbti-badge" id="mbtiBadge">—</div>
        <span class="mode-badge" id="modeBadge"></span>
        <h1>Rekomendasi Jurusanmu Sudah Siap!</h1>
        <p>Berdasarkan tipe kepribadian MBTI-mu, berikut jurusan yang paling cocok untukmu.</p>
    </div>

    <div class="rekomendasi-list" id="rekomendasiList">
        <div class="no-data">
            <h2>Memuat hasil...</h2>
            <p>Mohon tunggu sebentar.</p>
        </div>
    </div>

    <div class="bottom-actions">
        <a href="{{ route('kuesioner') }}" class="btn-primary">Coba Lagi →</a>
        <a href="/" class="btn-secondary">Kembali ke Beranda</a>
    </div>
</div>

<script>
    // Data dari Laravel session (kuesioner) — null kalau tidak ada
    const laravelData = @json(session('hasil_rekomendasi'));
    const laravelMbti = @json(session('mbti_selected'));

    window.addEventListener('DOMContentLoaded', () => {
        const list = document.getElementById('rekomendasiList');
        const modeBadge = document.getElementById('modeBadge');

        // Prioritas: Laravel session dulu, fallback ke sessionStorage browser (form manual)
        const browserRaw = sessionStorage.getItem('hasil_rekomendasi');
        const browserMbti = sessionStorage.getItem('mbti_selected');

        const data = (laravelData && laravelData.rekomendasi) ? laravelData : (browserRaw ? JSON.parse(browserRaw) : null);
        const mbti = laravelMbti || browserMbti;

        if (mbti) document.getElementById('mbtiBadge').textContent = mbti;

        if (!data || !data.rekomendasi || data.rekomendasi.length === 0) {
            list.innerHTML = `<div class="no-data"><h2>Data tidak ditemukan</h2><p>Silakan kembali dan isi kuesioner terlebih dahulu.</p></div>`;
            return;
        }

        if (data.mode === 'existing_user') {
            modeBadge.textContent = '✦ Rekomendasi personal berbasis AI Hybrid (CF + CBF)';
            modeBadge.classList.add('hybrid');
        } else {
            modeBadge.textContent = '⚡ Rekomendasi berbasis popularitas tipe MBTI';
        }

        list.innerHTML = data.rekomendasi.map((item, i) => `
            <div class="rekom-card">
                <div class="rank">0${i + 1}</div>
                <div class="rekom-info">
                    ${i === 0 ? '<span class="top-badge">✦ Rekomendasi Utama</span>' : ''}
                    <h3>${item.jurusan}</h3>
                    <p style="margin-bottom:0.5rem;">${item.deskripsi || ''}</p>
                    <p style="color:var(--gold); font-size:0.85rem; font-style:italic;">
                        ✦ ${item.alasan || ''}
                    </p>
                </div>
                <div class="skor-badge">
                    <span class="skor-number">${
                        item.rata_rata_rating
                            ? Math.round(item.rata_rata_rating * 100) + '%'
                            : item.skor
                                ? Math.round(item.skor * 100) + '%'
                                : '—'
                    }</span>
                    <span class="skor-label">Kecocokan</span>
                </div>
            </div>
        `).join('');
    });
</script>

</body>
</html>