<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Masuk – KirimCepat</title>

<!--
  FONT PAIRING (konsisten dengan landing page):
  • Sora   → Display / Heading  (logo, h1, angka, nama)
  • Nunito → Body / UI          (label, input, tombol, paragraf)

  Optimasi:
  – preconnect          : DNS lebih cepat
  – display=swap        : tidak block render
  – weight minimal      : hanya load yang terpakai
-->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Sora:wght@700;800&family=Nunito:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
*, *::before, *::after {
    box-sizing: border-box;
    margin: 0;
    padding: 0;

    /* Global font smoothing — standar web dev */
    -webkit-font-smoothing: antialiased;
    -moz-osx-font-smoothing: grayscale;
    text-rendering: optimizeLegibility;
    font-feature-settings: "kern" 1, "liga" 1;
}

:root {
    --green:      #22c55e;
    --green-deep: #16a34a;
    --green-dark: #14532d;
    --text:       #0f172a;
    --muted:      #64748b;
    --border:     #e2e8f0;

    /* Font tokens — mudah diganti di satu tempat */
    --font-display: 'Sora',   system-ui, -apple-system, sans-serif;
    --font-body:    'Nunito', system-ui, -apple-system, sans-serif;
}

html { height: 100%; }

/*
 * body → Nunito sebagai default untuk semua UI element
 */
body {
    font-family: var(--font-body);
    font-size: 16px;
    line-height: 1.6;
    background: #0d1a0f;
    display: flex;
    min-height: 100%;
    overflow-x: hidden;
}

/* ── Left panel ────────────────────────────────────────────── */
.left-panel {
    width: 52%;
    background: linear-gradient(145deg, #052e16 0%, #0d3321 30%, #14532d 60%, #166534 100%);
    position: relative;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 60px 50px;
}
.left-panel::before {
    content: '';
    position: absolute; top: -80px; right: -80px;
    width: 280px; height: 280px; border-radius: 50%;
    background: rgba(255,255,255,.04);
    pointer-events: none;
}
.left-panel::after {
    content: '';
    position: absolute; bottom: -60px; left: -60px;
    width: 220px; height: 220px; border-radius: 50%;
    background: rgba(34,197,94,.07);
    pointer-events: none;
}

.left-content {
    position: relative;
    z-index: 2;
    text-align: center;
    max-width: 400px;
    width: 100%;
}

/* ── Logo badge ────────────────────────────────────────────── */
.logo-badge {
    display: inline-flex;
    align-items: center;
    gap: 12px;
    background: rgba(255,255,255,.09);
    border: 1px solid rgba(255,255,255,.14);
    border-radius: 16px;
    padding: 10px 22px;
    margin-bottom: 44px;
}
.logo-icon {
    width: 38px; height: 38px;
    background: linear-gradient(135deg, #22c55e, #4ade80);
    border-radius: 10px;
    display: flex; align-items: center; justify-content: center;

    /* Logo singkat → Sora, tegas dan berkarakter */
    font-family: var(--font-display);
    font-weight: 800;
    font-size: 13px;
    letter-spacing: -0.02em;
    color: #052e16;
    flex-shrink: 0;
}
.logo-name {
    /* Brand name → Sora, konsisten dengan landing page .brand-name */
    font-family: var(--font-display);
    font-weight: 800;
    font-size: 1.2rem;
    letter-spacing: -0.025em;
    color: #fff;
    white-space: nowrap;
}

/* ── Headline ──────────────────────────────────────────────── */
.left-h1 {
    /*
     * Sora untuk display heading:
     * – letterSpacing negatif → lebih kompak & modern di ukuran besar
     * – lineHeight 1.2 → tight untuk display, bukan body text
     * – clamp() → fluid sizing, tidak perlu override di setiap breakpoint
     */
    font-family: var(--font-display);
    font-weight: 800;
    font-size: clamp(1.25rem, 2.5vw + 0.5rem, 2.4rem);
    line-height: 1.2;
    letter-spacing: -0.03em;
    color: #fff;
    margin-bottom: 14px;
}
.left-h1 span { color: #86efac; }

.left-p {
    /*
     * Nunito untuk deskripsi — rounded & warm,
     * kontras dengan Sora yang geometric
     */
    font-family: var(--font-body);
    font-size: clamp(0.82rem, 1vw + 0.5rem, 0.95rem);
    font-weight: 400;
    line-height: 1.7;
    color: rgba(255,255,255,.62);
}

/* ── Pills ─────────────────────────────────────────────────── */
.pills {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 8px;
    margin-top: 28px;
}
.pill {
    display: flex; align-items: center; gap: 6px;
    background: rgba(255,255,255,.08);
    border: 1px solid rgba(255,255,255,.11);
    border-radius: 30px;
    padding: 6px 14px;

    /* Pill text → Nunito, cukup 600 weight untuk label kecil */
    font-family: var(--font-body);
    font-size: 0.78rem;
    font-weight: 600;
    color: #fff;
}

/* ── Right panel ───────────────────────────────────────────── */
.right-panel {
    flex: 1;
    background: #f8fafc;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 40px 36px;
    position: relative;
}

.form-box {
    width: 100%;
    max-width: 420px;
}

/* ── Form header ───────────────────────────────────────────── */
.form-head { margin-bottom: 30px; }

.form-head h1 {
    /*
     * Form title → Sora (display font)
     * Lebih kecil dari hero tapi masih Sora untuk konsistensi heading
     * fluid: 1.4rem (mobile) → 1.8rem (desktop)
     */
    font-family: var(--font-display);
    font-weight: 800;
    font-size: clamp(1.4rem, 2vw + 0.5rem, 1.85rem);
    line-height: 1.2;
    letter-spacing: -0.025em;
    color: var(--text);
    margin-bottom: 6px;
}

.form-head p {
    /* Subtitle → Nunito, muted, readable */
    font-family: var(--font-body);
    font-size: 0.9rem;
    font-weight: 400;
    line-height: 1.5;
    color: var(--muted);
}

/* ── Alert messages ────────────────────────────────────────── */
.msg-error {
    background: #fef2f2;
    border: 1px solid #fecaca;
    border-radius: 12px;
    padding: 12px 14px;
    margin-bottom: 20px;
    color: #b91c1c;
    font-family: var(--font-body);
    font-size: 0.875rem;
    font-weight: 500;
    line-height: 1.5;
}
.msg-ok {
    background: #f0fdf4;
    border: 1px solid #bbf7d0;
    border-radius: 12px;
    padding: 12px 14px;
    margin-bottom: 20px;
    color: #15803d;
    font-family: var(--font-body);
    font-size: 0.875rem;
    font-weight: 500;
    line-height: 1.5;
}

/* ── Inputs ────────────────────────────────────────────────── */
.fgroup { margin-bottom: 16px; }

.flabel {
    display: block;
    font-family: var(--font-body);
    font-size: 0.72rem;
    font-weight: 800;
    color: var(--muted);
    text-transform: uppercase;
    letter-spacing: 0.06em;
    margin-bottom: 8px;
}

.fwrap { position: relative; }

.finput {
    width: 100%;
    padding: 13px 46px;
    border: 2px solid var(--border);
    border-radius: 14px;
    outline: none;
    background: #fff;
    transition: border-color .2s, box-shadow .2s;

    /* Input text → Nunito, minimal 15px untuk readability mobile */
    font-family: var(--font-body);
    font-size: 0.9375rem;   /* 15px — sweet spot mobile & desktop */
    font-weight: 500;
    line-height: 1.5;
    color: var(--text);
}
.finput::placeholder {
    color: #b0bac8;
    font-weight: 400;
}
.finput:focus {
    border-color: var(--green-deep);
    box-shadow: 0 0 0 4px rgba(22,163,74,.1);
}

.f-ico {
    position: absolute; left: 15px; top: 50%;
    transform: translateY(-50%);
    color: #b0bac8;
    pointer-events: none;
    font-style: normal;
    font-size: 1rem;
}
.f-eye {
    position: absolute; right: 14px; top: 50%;
    transform: translateY(-50%);
    background: none; border: none; cursor: pointer;
    padding: 4px;
    font-size: 1rem;
    /* Touch target minimal 44px → padding kompensasi */
    min-width: 36px; min-height: 36px;
    display: flex; align-items: center; justify-content: center;
}

/* ── Remember / forgot row ─────────────────────────────────── */
.row-check {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    margin-bottom: 22px;
    flex-wrap: wrap;
}
.chk-wrap {
    display: flex; align-items: center; gap: 8px;
    font-family: var(--font-body);
    font-size: 0.875rem;
    font-weight: 500;
    color: var(--muted);
    cursor: pointer;
    /* Minimum touch target 44px height */
    min-height: 44px;
}
.chk-box { width: 18px; height: 18px; accent-color: var(--green-deep); }

.forgot-link {
    font-family: var(--font-body);
    font-size: 0.875rem;
    font-weight: 700;
    color: var(--green-deep);
    text-decoration: none;
    white-space: nowrap;
    min-height: 44px;
    display: flex; align-items: center;
}
.forgot-link:hover { text-decoration: underline; }

/* ── Submit button ─────────────────────────────────────────── */
.btn-go {
    width: 100%;
    /* Minimum 48px height → WCAG touch target standar */
    padding: 14px;
    min-height: 48px;
    background: linear-gradient(135deg, #15803d, #22c55e);
    color: #fff;
    border: none;
    border-radius: 14px;
    cursor: pointer;
    transition: opacity .2s, transform .15s;

    /* Button text → Nunito Bold, sedikit letter-spacing untuk kejelasan */
    font-family: var(--font-body);
    font-size: 0.9375rem;
    font-weight: 800;
    letter-spacing: 0.01em;
}
.btn-go:hover  { opacity: .92; }
.btn-go:active { transform: scale(.99); }

/* ── Divider ───────────────────────────────────────────────── */
.or-line {
    text-align: center;
    margin: 22px 0;
    font-family: var(--font-body);
    font-size: 0.72rem;
    font-weight: 700;
    letter-spacing: 0.06em;
    color: #94a3b8;
    display: flex; align-items: center; gap: 10px;
}
.or-line::before, .or-line::after {
    content: ''; flex: 1;
    height: 1px; background: var(--border);
}

/* ── Demo section ──────────────────────────────────────────── */
.demo-wrap {
    background: #fff;
    border: 2px solid var(--border);
    border-radius: 18px;
    padding: 18px;
}
.demo-head {
    font-family: var(--font-body);
    font-size: 0.7rem;
    font-weight: 800;
    color: #94a3b8;
    margin-bottom: 14px;
    text-transform: uppercase;
    letter-spacing: 0.06em;
}
.demo-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 10px;
}
.demo-btn {
    padding: 12px 8px;
    border-radius: 14px;
    cursor: pointer;
    border: 1.5px solid var(--border);
    background: #fafafa;
    transition: background .15s, border-color .15s;
    text-align: center;

    /* Demo button text → Nunito */
    font-family: var(--font-body);
    font-size: 0.8rem;
    font-weight: 700;
    color: var(--text);

    /* Touch target */
    min-height: 44px;
}
.demo-btn:hover { background: #f0fdf4; border-color: #86efac; }

/* ── Sign-up link ──────────────────────────────────────────── */
.sign-up {
    text-align: center;
    margin-top: 22px;
    font-family: var(--font-body);
    font-size: 0.9rem;
    font-weight: 400;
    color: var(--muted);
}
.sign-up a {
    color: var(--green-deep);
    font-weight: 800;
    text-decoration: none;
}
.sign-up a:hover { text-decoration: underline; }


/* ════════════════════════════════════════════════════════════
   RESPONSIVE BREAKPOINTS
   Catatan: h1 & left-h1 sudah pakai clamp() → tidak perlu
   override font-size di setiap breakpoint, cukup layout.
   ════════════════════════════════════════════════════════════ */

/* ── Tablet landscape (768px – 1023px) ─────────────────────── */
@media (min-width: 768px) and (max-width: 1023px) {
    .left-panel  { width: 46%; padding: 36px 28px; }
    .logo-badge  { margin-bottom: 32px; }
    .right-panel { padding: 32px 24px; }
    .form-box    { max-width: 360px; }
    .pill        { font-size: 0.72rem; padding: 5px 11px; }
}

/* ── Mobile (< 768px): stack vertically ────────────────────── */
@media (max-width: 767px) {
    body {
        flex-direction: column;
        background: #f8fafc;
        height: auto;
        overflow-y: auto;
    }

    .left-panel {
        width: 100%;
        padding: 28px 20px 32px;
        border-radius: 0 0 28px 28px;
        flex-shrink: 0;
    }
    .left-panel::before { width: 160px; height: 160px; top: -50px; right: -50px; }
    .left-panel::after  { width: 120px; height: 120px; bottom: -40px; left: -40px; }

    .logo-badge  { margin-bottom: 24px; padding: 8px 16px; }
    .logo-name   { font-size: 1rem; }
    .pills       { display: none; }

    .right-panel { padding: 28px 16px 48px; align-items: flex-start; }
    .form-box    { max-width: 100%; }

    .demo-grid   { grid-template-columns: repeat(2, 1fr); }
}

/* ── Small mobile (< 480px) ─────────────────────────────────── */
@media (max-width: 479px) {
    .left-panel  { padding: 24px 16px 28px; border-radius: 0 0 22px 22px; }
    .right-panel { padding: 22px 14px 44px; }

    .row-check   { flex-direction: column; align-items: flex-start; gap: 6px; }

    .demo-grid   { grid-template-columns: 1fr; }
    .demo-btn    { display: flex; align-items: center; gap: 10px; padding: 12px 14px; text-align: left; }

    .finput      { font-size: 16px; } /* 16px → iOS tidak auto-zoom saat focus */
}
</style>
</head>

<body>

{{-- ═══ LEFT PANEL ═══════════════════════════════════════════════ --}}
<div class="left-panel">
    <div class="left-content">

        <div class="logo-badge">
            <div class="logo-icon">KC</div>
            <span class="logo-name">KirimCepat</span>
        </div>

        {{-- h1 → Sora via .left-h1 --}}
        <h1 class="left-h1">
            Satu Platform,<br>
            <span>Semua Kebutuhan</span><br>
            Pengirimanmu
        </h1>

        {{-- p → Nunito default body --}}
        <p class="left-p">
            Kirim barang, antar orang, dan pesan makanan favorit —
            cepat, mudah, harga transparan.
        </p>

        <div class="pills">
            <div class="pill">📦 Kirim Barang</div>
            <div class="pill">🛵 Antar Orang</div>
            <div class="pill">📍 Tracking Realtime</div>
        </div>

    </div>
</div>

{{-- ═══ RIGHT PANEL ════════════════════════════════════════════════ --}}
<div class="right-panel">
    <div class="form-box">

        <div class="form-head">
            {{-- h1 → Sora via .form-head h1 rule --}}
            <h1>Selamat Datang 👋</h1>
            {{-- p → Nunito --}}
            <p>Masuk ke akun Anda untuk melanjutkan</p>
        </div>

        @if($errors->any())
        <div class="msg-error">{{ $errors->first() }}</div>
        @endif

        @if(session('success'))
        <div class="msg-ok">{{ session('success') }}</div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="fgroup">
                {{-- Label → Nunito 800 uppercase via .flabel --}}
                <label class="flabel">Alamat Email</label>
                <div class="fwrap">
                    <span class="f-ico">📧</span>
                    {{-- Input → Nunito 500 via .finput --}}
                    <input type="email" name="email" value="{{ old('email') }}"
                           required class="finput" placeholder="nama@email.com"
                           autocomplete="email">
                </div>
            </div>

            <div class="fgroup">
                <label class="flabel">Password</label>
                <div class="fwrap">
                    <span class="f-ico">🔒</span>
                    <input type="password" name="password" id="loginPwd"
                           required class="finput" placeholder="Masukkan password"
                           autocomplete="current-password">
                    <button type="button" class="f-eye" onclick="togglePwd()" aria-label="Tampilkan password">👁</button>
                </div>
            </div>

            <div class="row-check">
                <label class="chk-wrap">
                    <input type="checkbox" name="remember" class="chk-box">
                    Ingat saya
                </label>
                <a href="#" class="forgot-link">Lupa password?</a>
            </div>

            {{-- Button → Nunito 800 via .btn-go --}}
            <button type="submit" class="btn-go">Masuk Sekarang</button>
        </form>

        <div class="or-line">ATAU COBA DEMO</div>

        <div class="demo-wrap">
            <div class="demo-head">Login Demo</div>
            <div class="demo-grid">
                <button class="demo-btn" onclick="fillDemo('customer@demo.com')">🧑 Customer</button>
                <button class="demo-btn" onclick="fillDemo('mitra@demo.com')">🛵 Mitra</button>
                <button class="demo-btn" onclick="fillDemo('admin@demo.com')">🔧 Admin</button>
            </div>
        </div>

        <p class="sign-up">
            Belum punya akun? <a href="{{ route('register') }}">Daftar Gratis →</a>
        </p>

    </div>
</div>

<script>
function togglePwd() {
    const inp = document.getElementById('loginPwd');
    inp.type = inp.type === 'password' ? 'text' : 'password';
}
function fillDemo(email) {
    document.querySelector('[name=email]').value = email;
    document.querySelector('[name=password]').value = 'password';
}
</script>

</body>
</html>