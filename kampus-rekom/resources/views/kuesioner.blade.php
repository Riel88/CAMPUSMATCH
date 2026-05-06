<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KampusMatch — Kuesioner Kepribadian</title>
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
    @endauth
</nav>

<div class="kuesioner-container">
    <p class="page-tag">Kenali Kepribadianmu</p>
    <h1 class="page-title" style="margin-bottom:2rem;">Kuesioner MBTI</h1>
    <p style="color:var(--gray); font-size:0.9rem; margin-bottom:2rem; font-weight:300;">
        Sudah tahu tipe MBTI-mu? 
        <a href="{{ route('form') }}" style="color:var(--gold); text-decoration:none;">
            Pilih langsung di sini →
        </a>
    </p>
    <div class="progress-bar">
        <div class="progress-fill" id="progressFill" style="width:25%"></div>
    </div>

    <form method="POST" action="{{ route('kuesioner.submit') }}" id="kuesionerForm">
        @csrf
        <input type="hidden" name="ei" id="input_ei">
        <input type="hidden" name="sn" id="input_sn">
        <input type="hidden" name="tf" id="input_tf">
        <input type="hidden" name="jp" id="input_jp">

        <!-- Pertanyaan 1: E vs I -->
        <div class="question-block active" id="q1">
            <p class="question-number">Pertanyaan 1 dari 4</p>
            <h2 class="question-text">Kamu lebih merasa berenergi ketika...</h2>
            <div class="options">
                <div class="option-card" data-dim="ei" data-val="E" onclick="pilih(this)">
                    <span class="option-letter">A</span>
                    <span class="option-text">Menghabiskan waktu bersama banyak orang dan berinteraksi secara sosial</span>
                </div>
                <div class="option-card" data-dim="ei" data-val="I" onclick="pilih(this)">
                    <span class="option-letter">B</span>
                    <span class="option-text">Menyendiri atau berada dalam kelompok kecil yang intim</span>
                </div>
            </div>
        </div>

        <!-- Pertanyaan 2: S vs N -->
        <div class="question-block" id="q2">
            <p class="question-number">Pertanyaan 2 dari 4</p>
            <h2 class="question-text">Dalam menghadapi masalah, kamu lebih mengandalkan...</h2>
            <div class="options">
                <div class="option-card" data-dim="sn" data-val="S" onclick="pilih(this)">
                    <span class="option-letter">A</span>
                    <span class="option-text">Fakta konkret, pengalaman nyata, dan hal-hal yang sudah terbukti</span>
                </div>
                <div class="option-card" data-dim="sn" data-val="N" onclick="pilih(this)">
                    <span class="option-letter">B</span>
                    <span class="option-text">Intuisi, pola tersembunyi, dan kemungkinan-kemungkinan baru</span>
                </div>
            </div>
        </div>

        <!-- Pertanyaan 3: T vs F -->
        <div class="question-block" id="q3">
            <p class="question-number">Pertanyaan 3 dari 4</p>
            <h2 class="question-text">Ketika membuat keputusan penting, kamu lebih mengutamakan...</h2>
            <div class="options">
                <div class="option-card" data-dim="tf" data-val="T" onclick="pilih(this)">
                    <span class="option-letter">A</span>
                    <span class="option-text">Logika, analisis objektif, dan konsistensi yang dapat diukur</span>
                </div>
                <div class="option-card" data-dim="tf" data-val="F" onclick="pilih(this)">
                    <span class="option-letter">B</span>
                    <span class="option-text">Nilai-nilai pribadi, empati, dan dampak terhadap orang lain</span>
                </div>
            </div>
        </div>

        <!-- Pertanyaan 4: J vs P -->
        <div class="question-block" id="q4">
            <p class="question-number">Pertanyaan 4 dari 4</p>
            <h2 class="question-text">Kamu lebih nyaman dengan gaya hidup yang...</h2>
            <div class="options">
                <div class="option-card" data-dim="jp" data-val="J" onclick="pilih(this)">
                    <span class="option-letter">A</span>
                    <span class="option-text">Terencana, terstruktur, dan memiliki kepastian yang jelas</span>
                </div>
                <div class="option-card" data-dim="jp" data-val="P" onclick="pilih(this)">
                    <span class="option-letter">B</span>
                    <span class="option-text">Fleksibel, spontan, dan terbuka terhadap perubahan</span>
                </div>
            </div>
        </div>

        <!-- Preview hasil -->
        <div class="result-preview" id="resultPreview">
            <p class="result-label">Tipe MBTI-mu</p>
            <div class="result-mbti" id="resultMbti">—</div>
            <p class="result-label" style="margin-top:0.5rem;">Klik Lihat Rekomendasiku untuk melanjutkan</p>
        </div>

        <div class="nav-buttons">
            <button type="button" class="btn-prev" id="btnPrev" onclick="prev()" disabled>← Kembali</button>
            <button type="button" class="btn-next" id="btnNext" onclick="next()" disabled>Lanjut →</button>
        </div>

    </form>
</div>

<script>
    const answers = { ei: null, sn: null, tf: null, jp: null };
    const dims = ['ei', 'sn', 'tf', 'jp'];
    let current = 0;

    function pilih(card) {
        const dim = card.dataset.dim;
        const val = card.dataset.val;

        // Deselect semua option di pertanyaan ini
        card.closest('.options').querySelectorAll('.option-card').forEach(c => c.classList.remove('selected'));
        card.classList.add('selected');

        answers[dim] = val;
        document.getElementById('input_' + dim).value = val;
        document.getElementById('btnNext').disabled = false;

        // Update preview kalau sudah pertanyaan terakhir
        updatePreview();
    }

    function updatePreview() {
        if (answers.ei && answers.sn && answers.tf && answers.jp) {
            const mbti = answers.ei + answers.sn + answers.tf + answers.jp;
            document.getElementById('resultMbti').textContent = mbti;
            if (current === 3) {
                document.getElementById('resultPreview').classList.add('show');
                document.getElementById('btnNext').textContent = 'Lihat Rekomendasiku →';
            }
        }
    }

    function next() {
        if (current < 3) {
            document.getElementById('q' + (current + 1)).classList.remove('active');
            current++;
            document.getElementById('q' + (current + 1)).classList.add('active');
            document.getElementById('btnPrev').disabled = false;
            document.getElementById('btnNext').disabled = answers[dims[current]] === null;
            document.getElementById('progressFill').style.width = ((current + 1) / 4 * 100) + '%';

            if (current === 3) updatePreview();
        } else {
            // Submit form
            document.getElementById('kuesionerForm').submit();
        }
    }

    function prev() {
        if (current > 0) {
            document.getElementById('q' + (current + 1)).classList.remove('active');
            current--;
            document.getElementById('q' + (current + 1)).classList.add('active');
            document.getElementById('btnPrev').disabled = current === 0;
            document.getElementById('btnNext').disabled = answers[dims[current]] === null;
            document.getElementById('progressFill').style.width = ((current + 1) / 4 * 100) + '%';
            document.getElementById('resultPreview').classList.remove('show');
            document.getElementById('btnNext').textContent = 'Lanjut →';
        }
    }
</script>

</body>
</html>