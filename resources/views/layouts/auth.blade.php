<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', 'SIM Keuangan') — Berdikari School</title>

{{-- Google Fonts --}}
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

{{-- Bootstrap 5 + Bootstrap Icons (CDN fallback — ganti dengan mix() setelah npm run build) --}}
<link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

<style>
/* ─── DESIGN TOKENS ───────────────────────────────────── */
:root{
    --navy-bg:    #091B31;
    --navy-panel: #0D2644;
    --gold:       #B89A60;
    --gold-lt:    #C9AC72;
    --gold-dk:    #9A7E48;
    --gold-glow:  rgba(184,154,96,.25);
    --w90:        rgba(255,255,255,.90);
    --w60:        rgba(255,255,255,.60);
    --w20:        rgba(255,255,255,.20);
    --w12:        rgba(255,255,255,.12);
    --w07:        rgba(255,255,255,.07);
    --w04:        rgba(255,255,255,.04);
    --err:        #E07070;
    --err-bg:     rgba(224,112,112,.12);
    --err-bd:     rgba(224,112,112,.30);
    --success:    #5CB47A;
    --r-pill:     999px;
    --r-card:     22px;
    --r-input:    12px;
    --ease-slide: cubic-bezier(0.77,0,0.175,1);
    --dur-slide:  0.72s;
}
*{ box-sizing:border-box; margin:0; padding:0; }
html,body{ height:100%; overflow:hidden; }
body{
    font-family:'Plus Jakarta Sans','Proxima Nova',sans-serif;
    background:var(--navy-bg);
}
*:focus-visible{ outline:2px solid var(--gold); outline-offset:2px; border-radius:6px; }
@media(prefers-reduced-motion:reduce){ *{ transition:none!important; animation:none!important; } }

/* ─── AUTH WRAPPER ────────────────────────────────────── */
.auth-wrap{
    position:relative; width:100vw; height:100vh;
    overflow:hidden; background:var(--navy-bg);
}

/* ─── LOGO / BRAND PANEL ──────────────────────────────── */
.logo-panel{
    position:absolute; top:0; left:0;
    width:52%; height:100%;
    background:var(--navy-panel);
    display:flex; align-items:center; justify-content:center;
    z-index:20;
    transition:left var(--dur-slide) var(--ease-slide);
    will-change:left;
}
.logo-panel::before{
    content:''; position:absolute; inset:0; pointer-events:none;
    background:
        radial-gradient(ellipse 60% 50% at 20% 85%,rgba(184,154,96,.13) 0%,transparent 70%),
        radial-gradient(ellipse 55% 45% at 80% 15%,rgba(9,27,49,.75) 0%,transparent 65%);
}
.logo-panel::after{
    content:''; position:absolute; inset:0; pointer-events:none;
    background-image:
        repeating-linear-gradient(0deg,transparent,transparent 59px,rgba(255,255,255,.022) 60px),
        repeating-linear-gradient(90deg,transparent,transparent 59px,rgba(255,255,255,.022) 60px);
}
.logo-content{
    position:relative; z-index:2;
    text-align:center; padding:2rem 3rem; max-width:400px;
}
.school-logo{
    width:min(340px,80%); height:auto;
    filter:drop-shadow(0 28px 48px rgba(0,0,0,.6));
}
.gold-divider{
    width:48px; height:2px; border-radius:2px;
    background:linear-gradient(90deg,transparent,var(--gold),transparent);
    margin:1.6rem auto .9rem;
}
.panel-tagline{
    font-size:.78rem; font-weight:700;
    letter-spacing:.18em; text-transform:uppercase; color:var(--gold-lt);
}
.panel-desc{ margin-top:.6rem; font-size:.88rem; line-height:1.7; color:var(--w60); }
.edge-glow{
    position:absolute; top:0; right:0; width:1px; height:100%;
    background:linear-gradient(180deg,transparent 0%,rgba(184,154,96,.35) 30%,rgba(184,154,96,.35) 70%,transparent 100%);
}

/* register mode → logo slides RIGHT */
.auth-wrap.reg-mode .logo-panel{ left:48%; }

/* ─── FORM WRAPPERS ───────────────────────────────────── */
.form-wrap{
    position:absolute; top:0; height:100%; width:48%;
    display:flex; align-items:center; justify-content:center;
    padding:1.5rem 2rem; overflow-y:auto; overflow-x:hidden;
    scrollbar-width:none; -ms-overflow-style:none;
}
.form-wrap::-webkit-scrollbar{ display:none; }

/* Login form — RIGHT side */
.login-wrap{
    right:0; opacity:1; pointer-events:all;
    transition:opacity .35s .25s, transform .45s .2s;
    transform:translateX(0);
}
.auth-wrap.reg-mode .login-wrap{
    opacity:0; pointer-events:none; transform:translateX(40px);
    transition:opacity .25s, transform .4s;
}

/* Register form — LEFT side */
.register-wrap{
    left:0; opacity:0; pointer-events:none;
    transform:translateX(-40px);
    transition:opacity .25s, transform .4s;
}
.auth-wrap.reg-mode .register-wrap{
    opacity:1; pointer-events:all; transform:translateX(0);
    transition:opacity .35s .28s, transform .45s .22s;
}

/* ─── FORM CARD ───────────────────────────────────────── */
.form-card{
    width:100%; max-width:400px;
    background:var(--w04); border:1px solid var(--w12);
    border-radius:var(--r-card); padding:2.4rem 2.2rem;
    backdrop-filter:blur(20px); -webkit-backdrop-filter:blur(20px);
    box-shadow:0 32px 64px -20px rgba(0,0,0,.75), inset 0 0 0 1px rgba(255,255,255,.06);
}
.register-card{
    padding:2rem 2.2rem;
    max-height:calc(100vh - 60px);
    overflow-y:auto; scrollbar-width:none;
}
.register-card::-webkit-scrollbar{ display:none; }

.card-title{ font-size:1.45rem; font-weight:800; color:#fff; margin-bottom:.35rem; line-height:1.2; }
.card-sub{ font-size:.84rem; color:var(--w60); line-height:1.55; margin-bottom:1.5rem; }
.gold-line{
    width:36px; height:3px; border-radius:2px;
    background:linear-gradient(90deg,var(--gold),var(--gold-lt)); margin-bottom:1.5rem;
}

/* ─── FIELDS ──────────────────────────────────────────── */
.field{ margin-bottom:1rem; }
.field-label{
    display:block; font-size:.72rem; font-weight:700;
    text-transform:uppercase; letter-spacing:.07em; color:var(--w60); margin-bottom:.42rem;
}
.input-wrap{ position:relative; }
.ico-left{
    position:absolute; left:14px; top:50%; transform:translateY(-50%);
    color:rgba(255,255,255,.32); font-size:.95rem; pointer-events:none;
}
.ico-right{
    position:absolute; right:13px; top:50%; transform:translateY(-50%);
    color:rgba(255,255,255,.32); font-size:.95rem;
    background:none; border:none; cursor:pointer; padding:0;
}
.ico-right:hover{ color:var(--gold-lt); }
.fi{
    width:100%; padding:.76rem 1rem .76rem 2.65rem;
    background:var(--w07); border:1px solid var(--w12);
    border-radius:var(--r-input); color:#fff; font-size:.88rem;
    transition:border-color .2s, background .2s, box-shadow .2s;
    font-family:inherit;
}
.fi.no-ico{ padding-left:1rem; }
.fi::placeholder{ color:rgba(255,255,255,.22); }
.fi:focus{
    outline:none; border-color:var(--gold);
    background:rgba(255,255,255,.10); box-shadow:0 0 0 3px var(--gold-glow);
}
.fi.is-invalid{ border-color:var(--err)!important; box-shadow:0 0 0 3px var(--err-bg)!important; }
input:-webkit-autofill{
    -webkit-box-shadow:0 0 0 1000px #0d2644 inset!important;
    -webkit-text-fill-color:#fff!important; caret-color:#fff;
}
select.fi{ padding-left:2.65rem; cursor:pointer; -webkit-appearance:none; appearance:none; }
.two-col{ display:grid; grid-template-columns:1fr 1fr; gap:.75rem; }

/* ─── STRENGTH BAR ────────────────────────────────────── */
.strength-wrap{ margin-top:.45rem; }
.strength-bar{ display:flex; gap:4px; margin-bottom:.3rem; }
.strength-bar span{
    flex:1; height:3px; border-radius:2px;
    background:rgba(255,255,255,.12); transition:background .3s;
}
.strength-bar span.weak{ background:var(--err); }
.strength-bar span.medium{ background:var(--gold); }
.strength-bar span.strong{ background:var(--success); }
.strength-hint{ font-size:.68rem; color:rgba(255,255,255,.32); }

/* ─── ERROR / ALERT ───────────────────────────────────── */
.error-msg{
    display:flex; align-items:center; gap:.55rem;
    background:var(--err-bg); border:1px solid var(--err-bd);
    border-radius:10px; padding:.62rem .95rem;
    color:var(--err); font-size:.82rem; font-weight:600;
    margin-bottom:1rem; opacity:0; pointer-events:none;
    transform:translateY(-6px); transition:opacity .3s, transform .3s;
}
.error-msg.show{ opacity:1; pointer-events:auto; transform:translateY(0); }
/* Laravel validation errors */
.validation-err{
    display:flex; flex-direction:column; gap:.3rem;
    background:var(--err-bg); border:1px solid var(--err-bd);
    border-radius:10px; padding:.7rem 1rem; margin-bottom:1rem;
}
.validation-err p{ font-size:.8rem; color:var(--err); font-weight:600; margin:0; }
.validation-err p i{ margin-right:.35rem; }

/* ─── NOTICE BOX ──────────────────────────────────────── */
.notice{
    display:flex; align-items:flex-start; gap:.6rem;
    background:rgba(184,154,96,.09); border:1px solid rgba(184,154,96,.22);
    border-radius:10px; padding:.65rem .9rem; margin-bottom:1.1rem;
}
.notice i{ color:var(--gold-lt); font-size:.95rem; margin-top:.05rem; flex-shrink:0; }
.notice p{ font-size:.76rem; color:var(--w60); line-height:1.5; margin:0; }
.notice strong{ color:var(--gold-lt); }

/* ─── ROW BETWEEN ─────────────────────────────────────── */
.row-btw{ display:flex; align-items:center; justify-content:space-between; margin-bottom:1.5rem; }
.chk-label{ display:flex; align-items:center; gap:.45rem; color:var(--w60); font-size:.82rem; cursor:pointer; }
.chk-label input{ accent-color:var(--gold); width:15px; height:15px; border-radius:4px; cursor:pointer; }
.link-gold{ color:var(--gold-lt); font-size:.82rem; font-weight:600; text-decoration:none; }
.link-gold:hover{ color:#fff; text-decoration:underline; }

/* ─── BUTTONS ─────────────────────────────────────────── */
.btn-gold{
    width:100%; border:none; cursor:pointer;
    padding:.86rem 1.4rem; border-radius:var(--r-pill);
    background:linear-gradient(135deg,var(--gold-lt) 0%,var(--gold) 60%,var(--gold-dk) 100%);
    color:var(--navy-bg); font-size:.91rem; font-weight:800; letter-spacing:.02em;
    display:flex; align-items:center; justify-content:center; gap:.5rem;
    position:relative; overflow:hidden;
    box-shadow:0 12px 28px -8px rgba(184,154,96,.55);
    transition:transform .15s, box-shadow .15s; font-family:inherit;
}
.btn-gold::before{
    content:''; position:absolute; inset:0;
    background:linear-gradient(115deg,rgba(255,255,255,.35),rgba(255,255,255,0) 45%);
}
.btn-gold:hover{ transform:translateY(-2px); box-shadow:0 18px 36px -8px rgba(184,154,96,.65); }
.btn-gold:active{ transform:translateY(0); }

.divider-or{
    display:flex; align-items:center; gap:.75rem;
    margin:1.3rem 0; color:rgba(255,255,255,.2); font-size:.76rem;
}
.divider-or::before,.divider-or::after{ content:''; flex:1; height:1px; background:var(--w12); }

.btn-ghost{
    width:100%; border:1px solid var(--w12); cursor:pointer;
    padding:.76rem 1.4rem; border-radius:var(--r-pill);
    background:var(--w07); color:#fff; font-size:.87rem; font-weight:600;
    display:flex; align-items:center; justify-content:center; gap:.5rem;
    transition:background .15s, border-color .15s; font-family:inherit;
}
.btn-ghost:hover{ background:rgba(255,255,255,.12); border-color:var(--w20); }

.footer-note{ margin-top:1.3rem; text-align:center; font-size:.8rem; color:var(--w60); }
.footer-note a{ color:var(--gold-lt); font-weight:700; text-decoration:none; cursor:pointer; }
.footer-note a:hover{ text-decoration:underline; }

/* ─── SHAKE ANIMATION ─────────────────────────────────── */
@keyframes shake{
    0%,100%{ transform:translateX(0); }
    15%{ transform:translateX(-11px); }
    30%{ transform:translateX(11px); }
    45%{ transform:translateX(-7px); }
    60%{ transform:translateX(7px); }
    75%{ transform:translateX(-3px); }
    90%{ transform:translateX(3px); }
}
.shake{ animation:shake .58s cubic-bezier(.36,.07,.19,.97) both; }

.copyright{
    position:absolute; bottom:14px; left:50%; transform:translateX(-50%);
    font-size:.67rem; color:rgba(255,255,255,.18);
    white-space:nowrap; z-index:30; pointer-events:none;
}

/* ─── MOBILE ──────────────────────────────────────────── */
@media(max-width:767px){
    .auth-wrap{ overflow-y:auto; height:auto; min-height:100vh; }
    .logo-panel{
        position:relative; width:100%; height:auto;
        left:0!important; padding:2rem 1.5rem 1.5rem;
    }
    .edge-glow{ display:none; }
    .school-logo{ width:min(240px,70vw); }
    .panel-tagline,.panel-desc,.gold-divider{ display:none; }
    .logo-content{ padding:1rem; }
    .form-wrap{
        position:relative; width:100%; height:auto;
        left:auto!important; right:auto!important;
        padding:1rem 1.25rem 2rem;
        opacity:1!important; pointer-events:all!important; transform:none!important;
        transition:none!important;
    }
    .register-wrap.mobile-hide,.login-wrap.mobile-hide{ display:none; }
    .two-col{ grid-template-columns:1fr; }
    .copyright{ position:static; transform:none; display:block; text-align:center; padding:.75rem 0 1rem; }
}
</style>
</head>
<body>

<div class="auth-wrap" id="authWrap">

    {{-- BRAND / LOGO PANEL --}}
    <div class="logo-panel" id="logoPanel">
        <div class="edge-glow"></div>
        <div class="logo-content">
            <img src="{{ asset('images/berdikari.png') }}"
                 alt="Berdikari School" class="school-logo">
            <div class="gold-divider"></div>
            <div class="panel-tagline">Sistem Informasi Keuangan</div>
            <p class="panel-desc">Platform pengelolaan keuangan terpadu untuk SMA Berdikari School.</p>
        </div>
    </div>

    {{-- FORM SLOTS (diisi oleh child view) --}}
    @yield('form-content')

    <div class="copyright">© {{ date('Y') }} Berdikari School — Inspiring Young Minds</div>
</div>

<script>
/* ─── PANEL SWITCH ────────────────────────────────────── */
const authWrap = document.getElementById('authWrap');

function goRegister(){
    authWrap.classList.add('reg-mode');
    if(window.innerWidth < 768){
        document.getElementById('loginWrap')?.classList.add('mobile-hide');
        document.getElementById('registerWrap')?.classList.remove('mobile-hide');
    }
}
function goLogin(){
    authWrap.classList.remove('reg-mode');
    if(window.innerWidth < 768){
        document.getElementById('registerWrap')?.classList.add('mobile-hide');
        document.getElementById('loginWrap')?.classList.remove('mobile-hide');
    }
}

/* ─── TOGGLE PASSWORD ─────────────────────────────────── */
function makeToggle(btnId, inputId, iconId){
    const btn  = document.getElementById(btnId);
    const inp  = document.getElementById(inputId);
    const icon = document.getElementById(iconId);
    if(!btn||!inp||!icon) return;
    btn.addEventListener('click',function(){
        const isPw = inp.type==='password';
        inp.type = isPw ? 'text' : 'password';
        icon.className = isPw ? 'bi bi-eye-slash' : 'bi bi-eye';
        this.setAttribute('aria-label', isPw ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
    });
}
makeToggle('lpwdToggle','lpwd','lpwdIcon');
makeToggle('rpwdToggle','rpwd','rpwdIcon');
makeToggle('rpwd2Toggle','rpwd2','rpwd2Icon');

/* ─── SHAKE UTILITY ───────────────────────────────────── */
function shake(el){ el.classList.remove('shake'); void el.offsetWidth; el.classList.add('shake'); }

/* ─── CLEAR ERROR ON INPUT ────────────────────────────── */
['lemail','lpwd'].forEach(id=>{
    document.getElementById(id)?.addEventListener('input',()=>{
        document.getElementById('loginErr')?.classList.remove('show');
    });
});

/* ─── PASSWORD STRENGTH ───────────────────────────────── */
function checkStrength(val){
    const bars = ['sb1','sb2','sb3','sb4'].map(id=>document.getElementById(id));
    const hint = document.getElementById('sHint');
    if(!bars[0]||!hint) return;
    let score=0;
    if(val.length>=8)           score++;
    if(/[A-Z]/.test(val))       score++;
    if(/[0-9]/.test(val))       score++;
    if(/[^A-Za-z0-9]/.test(val)) score++;
    const cls    = ['weak','weak','medium','strong'];
    const labels = [
        'Sangat lemah — tambah lebih banyak karakter',
        'Lemah — tambah huruf kapital atau angka',
        'Sedang — tambah simbol untuk lebih kuat',
        'Kuat — kata sandi sudah aman'
    ];
    bars.forEach((b,i)=>{ b.className = i<score ? cls[Math.min(score-1,3)] : ''; });
    hint.textContent = val.length===0
        ? 'Minimal 8 karakter, kombinasi huruf & angka'
        : (labels[Math.min(score-1,3)] || 'Terlalu pendek');
}

/* ─── AUTO-SHOW REGISTER PANEL if Laravel redirected with #register ── */
if(window.location.hash==='#register') goRegister();
</script>

@stack('scripts')
</body>
</html>
