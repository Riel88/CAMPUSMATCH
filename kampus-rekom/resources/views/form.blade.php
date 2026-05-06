<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>KampusMatch — Pilih MBTI</title>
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
        <a href="/" class="back-btn">← Kembali</a>
    @endauth
</nav>

<div class="form-container">
    <p class="page-tag">Langkah 1 dari 2</p>
    <h1 class="page-title">Pilih Tipe Kepribadian MBTI-mu</h1>
    <p class="page-desc">Klik tipe MBTI yang sesuai dengan kepribadianmu.</p>

    <div class="mbti-section">
        <p class="mbti-label">⬡ Analis</p>
        <div class="mbti-grid">
            <div class="mbti-card" data-mbti="INTJ"><div class="mbti-type">INTJ</div><div class="mbti-name">Arsitek</div></div>
            <div class="mbti-card" data-mbti="INTP"><div class="mbti-type">INTP</div><div class="mbti-name">Logician</div></div>
            <div class="mbti-card" data-mbti="ENTJ"><div class="mbti-type">ENTJ</div><div class="mbti-name">Komandan</div></div>
            <div class="mbti-card" data-mbti="ENTP"><div class="mbti-type">ENTP</div><div class="mbti-name">Debater</div></div>
        </div>
    </div>

    <div class="mbti-section">
        <p class="mbti-label">⬡ Diplomat</p>
        <div class="mbti-grid">
            <div class="mbti-card" data-mbti="INFJ"><div class="mbti-type">INFJ</div><div class="mbti-name">Advokat</div></div>
            <div class="mbti-card" data-mbti="INFP"><div class="mbti-type">INFP</div><div class="mbti-name">Mediator</div></div>
            <div class="mbti-card" data-mbti="ENFJ"><div class="mbti-type">ENFJ</div><div class="mbti-name">Protagonis</div></div>
            <div class="mbti-card" data-mbti="ENFP"><div class="mbti-type">ENFP</div><div class="mbti-name">Campaigner</div></div>
        </div>
    </div>

    <div class="mbti-section">
        <p class="mbti-label">⬡ Sentinel</p>
        <div class="mbti-grid">
            <div class="mbti-card" data-mbti="ISTJ"><div class="mbti-type">ISTJ</div><div class="mbti-name">Logistician</div></div>
            <div class="mbti-card" data-mbti="ISFJ"><div class="mbti-type">ISFJ</div><div class="mbti-name">Defender</div></div>
            <div class="mbti-card" data-mbti="ESTJ"><div class="mbti-type">ESTJ</div><div class="mbti-name">Eksekutif</div></div>
            <div class="mbti-card" data-mbti="ESFJ"><div class="mbti-type">ESFJ</div><div class="mbti-name">Consul</div></div>
        </div>
    </div>

    <div class="mbti-section">
        <p class="mbti-label">⬡ Penjelajah</p>
        <div class="mbti-grid">
            <div class="mbti-card" data-mbti="ISTP"><div class="mbti-type">ISTP</div><div class="mbti-name">Virtuoso</div></div>
            <div class="mbti-card" data-mbti="ISFP"><div class="mbti-type">ISFP</div><div class="mbti-name">Petualang</div></div>
            <div class="mbti-card" data-mbti="ESTP"><div class="mbti-type">ESTP</div><div class="mbti-name">Entrepreneur</div></div>
            <div class="mbti-card" data-mbti="ESFP"><div class="mbti-type">ESFP</div><div class="mbti-name">Entertainer</div></div>
        </div>
    </div>

    <div class="selected-display" id="selectedDisplay">
        <p>Tipe MBTI yang dipilih:</p>
        <strong id="selectedText">—</strong>
    </div>

    <div class="error-msg" id="errorMsg">
        Terjadi kesalahan saat menghubungi server. Pastikan FastAPI berjalan di http://127.0.0.1:8001
    </div>

    <div class="loading" id="loading">
        <div class="spinner"></div>
        <p>Menganalisis kepribadianmu...</p>
    </div>

    <button class="submit-btn" id="submitBtn" disabled onclick="kirimRekomendasi()">
        Dapatkan Rekomendasi →
    </button>
</div>

<script>
    let selectedMBTI = null;
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

    document.querySelectorAll('.mbti-card').forEach(card => {
        card.addEventListener('click', () => {
            document.querySelectorAll('.mbti-card').forEach(c => c.classList.remove('selected'));
            card.classList.add('selected');
            selectedMBTI = card.dataset.mbti;
            document.getElementById('selectedText').textContent = selectedMBTI + ' — ' + card.querySelector('.mbti-name').textContent;
            document.getElementById('selectedDisplay').classList.add('show');
            document.getElementById('submitBtn').disabled = false;
            document.getElementById('errorMsg').classList.remove('show');
        });
    });

    async function kirimRekomendasi() {
        if (!selectedMBTI) return;

        document.getElementById('loading').classList.add('show');
        document.getElementById('submitBtn').disabled = true;
        document.getElementById('errorMsg').classList.remove('show');

        try {
            // 1. Hit FastAPI
            const response = await fetch('http://127.0.0.1:8001/rekomendasi', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ mbti_type: selectedMBTI, top_k: 3 })
            });

            if (!response.ok) throw new Error('Server error');
            const data = await response.json();
            console.log('Data dari FastAPI:', data);
            console.log('Rekomendasi:', data.rekomendasi);

            // 2. Simpan ke sessionStorage
            sessionStorage.setItem('hasil_rekomendasi', JSON.stringify(data));
            sessionStorage.setItem('mbti_selected', selectedMBTI);

            // 3. Simpan rating ke database
            await fetch('/simpan-rating', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({
                    rekomendasi: data.rekomendasi,
                    mbti_type: selectedMBTI
                })
            });

            // 4. Clear Laravel session
            await fetch('/clear-session', {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': csrfToken }
            });

            // 5. Redirect ke hasil
            window.location.href = '/hasil';

        } catch (error) {
            document.getElementById('loading').classList.remove('show');
            document.getElementById('submitBtn').disabled = false;
            document.getElementById('errorMsg').classList.add('show');
        }
    }
</script>

</body>
</html>