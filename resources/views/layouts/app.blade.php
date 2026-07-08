<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — Berdikari Keuangan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">

    <style>
        /* ══════════════════════════════════════════════════
           LIGHT MODE — default
           ══════════════════════════════════════════════════ */
        :root,
        [data-theme="light"] {
            --gold:           #B89A60;
            --gold-lt:        #C9AC72;
            --gold-dk:        #9A7E48;
            --gold-glow:      rgba(184,154,96,.35);

            --body-bg:        #F0F4F8;
            --sidebar-bg:     #FFFFFF;
            --topbar-bg:      rgba(255,255,255,.97);
            --topbar-border:  rgba(0,0,0,.08);

            --text-main:      #0D2644;
            --text-sub:       #1A3A5F;
            --text-muted:     rgba(13,38,68,.5);
            --nav-label:      rgba(13,38,68,.45);
            --nav-text:       #1A3A5F;
            --nav-hover-text: #0D2644;
            --sidebar-border: rgba(0,0,0,.07);

            --glass-bg:       #FFFFFF;
            --glass-border:   rgba(0,0,0,.08);
            --glass-shadow:   0 2px 16px rgba(0,0,0,.06);

            --icon-btn-bg:    rgba(13,38,68,.05);
            --icon-btn-bd:    rgba(13,38,68,.10);
            --icon-btn-color: rgba(13,38,68,.55);
        }

        /* ══════════════════════════════════════════════════
           DARK MODE
           ══════════════════════════════════════════════════ */
        [data-theme="dark"] {
            --body-bg:        #091B31;
            --sidebar-bg:     #0D2644;
            --topbar-bg:      rgba(9,27,49,.85);
            --topbar-border:  rgba(255,255,255,.08);

            --text-main:      #EAF0F7;
            --text-sub:       rgba(234,240,247,.65);
            --text-muted:     rgba(234,240,247,.38);
            --nav-label:      rgba(234,240,247,.42);
            --nav-text:       rgba(234,240,247,.82);
            --nav-hover-bg:   rgba(255,255,255,.05);
            --nav-hover-text: #FFFFFF;
            --sidebar-border: rgba(255,255,255,.08);

            --glass-bg:       rgba(255,255,255,.04);
            --glass-border:   rgba(255,255,255,.12);
            --glass-shadow:   0 4px 24px rgba(0,0,0,.35);

            --icon-btn-bg:    rgba(255,255,255,.04);
            --icon-btn-bd:    rgba(255,255,255,.12);
            --icon-btn-color: rgba(234,240,247,.70);
        }

        [data-theme="light"] .glass {
            color: var(--text-main) !important;
        }
        [data-theme="light"] .glass p,
        [data-theme="light"] .glass h3,
        [data-theme="light"] .glass h4,
        [data-theme="light"] .glass h5,
        [data-theme="light"] .glass small,
        [data-theme="light"] .glass span {
            color: var(--text-main) !important;
            opacity: 1 !important;
        }
        [data-theme="light"] .glass .text-muted,
        [data-theme="light"] .glass small {
            color: var(--text-sub) !important;
        }

        /* ══════════════════════════════════════════════════
           TRANSITIONS — smooth saat ganti mode & collapse
           ══════════════════════════════════════════════════ */
        body, .sidebar, .topbar, .glass, .nav-link-c,
        .icon-btn, .brand, .avatar {
            transition: background .3s ease, color .3s ease,
                        border-color .3s ease, box-shadow .3s ease,
                        width .25s ease, padding .25s ease;
        }

        /* ══════════════════════════════════════════════════
           BASE
           ══════════════════════════════════════════════════ */
        * { font-family: 'Plus Jakarta Sans', sans-serif; }

        body {
            margin: 0;
            background: var(--body-bg);
            color: var(--text-main);
            min-height: 100vh;
        }

        [data-theme="dark"] body {
            background:
                radial-gradient(1200px 600px at 80% -10%, rgba(184,154,96,.10), transparent 60%),
                var(--body-bg);
        }

        /* ══════════════════════════════════════════════════
           GLASS CARD
           ══════════════════════════════════════════════════ */
        .glass {
            background: var(--glass-bg);
            border: 1px solid var(--glass-border);
            box-shadow: var(--glass-shadow);
            border-radius: 22px;
        }
        [data-theme="dark"] .glass {
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
        }

        /* ══════════════════════════════════════════════════
           LAYOUT SHELL
           ══════════════════════════════════════════════════ */
        .layout { display: flex; }

        /* ══════════════════════════════════════════════════
           SIDEBAR
           ══════════════════════════════════════════════════ */
        .sidebar {
            width: 270px; flex-shrink: 0;
            background: var(--sidebar-bg);
            border-right: 1px solid var(--sidebar-border);
            padding: 22px 16px;
            position: sticky; top: 0; height: 100vh;
            overflow-y: auto;
            box-shadow: 2px 0 16px rgba(0,0,0,.06);
        }
        [data-theme="dark"] .sidebar {
            box-shadow: 2px 0 16px rgba(0,0,0,.3);
        }
        .sidebar::-webkit-scrollbar { width: 5px; }
        .sidebar::-webkit-scrollbar-thumb {
            background: rgba(184,154,96,.3); border-radius: 10px;
        }

        .brand {
            display: flex; align-items: center; gap: 12px;
            padding: 6px 10px 18px; margin-bottom: 10px;
            border-bottom: 1px solid var(--sidebar-border);
        }
        .brand img { width: 42px; height: 42px; object-fit: contain; }
        .brand .txt b {
            display: block; font-weight: 800; font-size: .98rem;
            color: var(--text-main);
        }
        .brand .txt small { color: var(--gold-lt); font-size: .72rem; letter-spacing: .5px; }

        .nav-label {
            font-size: .68rem; text-transform: uppercase; letter-spacing: 1.4px;
            color: var(--nav-label); margin: 18px 12px 8px; font-weight: 700;
            display: block;
        }
        .nav-link-c {
            display: flex; align-items: center; gap: 12px;
            padding: 11px 14px; border-radius: 14px;
            color: var(--nav-text); text-decoration: none;
            font-size: .9rem; font-weight: 600;
        }
        .nav-link-c i { font-size: 1.05rem; width: 20px; text-align: center; }
        .nav-link-c:hover {
            background: var(--nav-hover-bg);
            color: var(--nav-hover-text);
        }
        .nav-link-c.active {
            background: linear-gradient(135deg, var(--gold-lt), var(--gold-dk));
            color: #1a1205;
            box-shadow: 0 6px 18px var(--gold-glow);
            position: relative; overflow: hidden;
        }
        .nav-link-c.active::before {
            content: '';
            position: absolute; inset: 0;
            background: linear-gradient(115deg, rgba(255,255,255,.25), transparent 45%);
        }
        .nav-link-c.active i,
        .nav-link-c.active span { position: relative; z-index: 1; }

        /* ══════════════════════════════════════════════════
           MAIN & TOPBAR
           ══════════════════════════════════════════════════ */
        .main { flex: 1; display: flex; flex-direction: column; min-width: 0; }
        .content { padding: 26px 30px; }

        .topbar {
            display: flex; align-items: center; justify-content: space-between;
            padding: 16px 30px;
            border-bottom: 1px solid var(--topbar-border);
            background: var(--topbar-bg);
            backdrop-filter: blur(12px);
            position: sticky; top: 0; z-index: 20;
        }
        .topbar-title { font-weight: 800; color: var(--text-main); font-size: 1rem; }
        .topbar-sub { font-size: .78rem; color: var(--text-sub); }

        .role-badge {
            font-size: .7rem; font-weight: 700; padding: 3px 10px;
            border-radius: 999px;
            background: rgba(184,154,96,.18);
            color: var(--gold-lt);
            border: 1px solid rgba(184,154,96,.35);
        }
        [data-theme="light"] .role-badge {
            background: rgba(184,154,96,.15);
            color: var(--gold-dk);
        }

        .avatar {
            width: 38px; height: 38px; border-radius: 50%;
            background: linear-gradient(135deg, var(--gold-lt), var(--gold-dk));
            display: flex; align-items: center; justify-content: center;
            font-weight: 800; color: #1a1205; font-size: .88rem;
        }

        .icon-btn {
            width: 38px; height: 38px; border-radius: 12px;
            border: 1px solid var(--icon-btn-bd);
            background: var(--icon-btn-bg);
            color: var(--icon-btn-color);
            display: flex; align-items: center; justify-content: center;
            cursor: pointer; font-size: 1rem;
        }
        .icon-btn:hover {
            border-color: var(--gold);
            color: var(--gold);
            background: rgba(184,154,96,.08);
        }

        #themeToggle { transition: transform .3s ease, color .2s, border-color .2s, background .2s; }
        #themeToggle:hover { transform: rotate(20deg); }

        .dropdown-menu-dark {
            background: var(--sidebar-bg);
            border: 1px solid var(--glass-border);
            box-shadow: var(--glass-shadow);
        }
        .dropdown-menu-dark .dropdown-item {
            color: var(--text-sub);
        }
        .dropdown-menu-dark .dropdown-item:hover {
            background: var(--nav-hover-bg);
            color: var(--nav-hover-text);
        }
        .dropdown-menu-dark .dropdown-item.text-danger:hover {
            background: rgba(224,112,112,.10);
        }

        .toolbar {
            display: flex;
            align-items: center;
            min-height: 65px;
            padding: 12px 20px !important;
        }

        .toolbar .row {
            margin: 0;
            width: 100%;
        }

        .btn-gold {
            background: linear-gradient(135deg, var(--gold-lt), var(--gold-dk));
            border: none; color: #1a1205; font-weight: 700;
            border-radius: 999px; padding: 9px 20px;
            box-shadow: 0 6px 18px var(--gold-glow);
            transition: filter .15s ease, transform .15s;
            position: relative; overflow: hidden;
        }
        .btn-gold::before {
            content: ''; position: absolute; inset: 0;
            background: linear-gradient(115deg, rgba(255,255,255,.3), transparent 45%);
        }
        .btn-gold:hover { filter: brightness(1.07); color: #1a1205; transform: translateY(-1px); }

        [data-theme="light"] .alert-success.glass {
            background: rgba(21,122,74,.10) !important;
            border-color: rgba(21,122,74,.25) !important;
            color: #157A4A !important;
        }
        [data-theme="light"] .alert-danger.glass {
            background: rgba(224,112,112,.10) !important;
            border-color: rgba(224,112,112,.25) !important;
            color: #C05050 !important;
        }

        @media (max-width: 768px) {
            .sidebar {
                position: fixed; z-index: 50;
                transform: translateX(-100%);
                transition: .3s ease;
            }
            .sidebar.open { transform: translateX(0); }
            .content { padding: 16px; }
        }

        /* ══════════════════════════════════════════════════
           OVERRIDE GLOBAL LIGHT MODE
           ══════════════════════════════════════════════════ */
        [data-theme="light"] .form-glass {
            background: #FFFFFF !important;
            border: 1px solid rgba(13, 38, 68, 0.15) !important;
            color: #0D2644 !important;
        }
        [data-theme="light"] .form-glass:focus {
            background: #FFFFFF !important;
            border-color: var(--gold) !important;
            color: #0D2644 !important;
            box-shadow: 0 0 0 .2rem var(--gold-glow) !important;
        }
        [data-theme="light"] .form-glass::placeholder {
            color: rgba(13, 38, 68, 0.45) !important;
        }
        [data-theme="light"] select.form-glass option {
            background: #FFFFFF !important;
            color: #0D2644 !important;
        }
        [data-theme="light"] .form-label {
            color: #1A3A5F !important;
        }
        [data-theme="light"] .table-glass {
            color: #0D2644 !important;
        }
        [data-theme="light"] .table-glass thead th {
            color: rgba(13, 38, 68, 0.6) !important;
            border-color: rgba(0, 0, 0, 0.08) !important;
        }
        [data-theme="light"] .table-glass tbody td {
            color: #0D2644 !important;
            border-color: rgba(0, 0, 0, 0.05) !important;
        }
        [data-theme="light"] .table-glass tbody tr:hover {
            background: rgba(13, 38, 68, 0.03) !important;
        }
        [data-theme="light"] [style*="color:rgba(234,240,247"] {
            color: rgba(13, 38, 68, 0.5) !important;
        }
        [data-theme="light"] [style*="color:#EAF0F7"] {
            color: #0D2644 !important;
        }
        [data-theme="light"] .badge-soft {
            border: 1px solid rgba(0, 0, 0, 0.05);
        }

        /* ══════════════════════════════════════════════════
           SIDEBAR COLLAPSED (icon-only) — desktop
           ══════════════════════════════════════════════════ */
        body.sidebar-collapsed .sidebar {
            width: 82px;
            padding: 22px 12px;
        }
        body.sidebar-collapsed .sidebar .brand .txt,
        body.sidebar-collapsed .sidebar .nav-label,
        body.sidebar-collapsed .sidebar .nav-link-c span {
            display: none;
        }
        body.sidebar-collapsed .sidebar .nav-link-c {
            justify-content: center;
            padding: 11px 0;
            position: relative;
        }
        body.sidebar-collapsed .sidebar .brand {
            justify-content: center;
        }
        body.sidebar-collapsed .sidebar .nav-link-c::after {
            content: attr(data-title);
            position: absolute; left: 72px; top: 50%;
            transform: translateY(-50%);
            background: var(--sidebar-bg);
            color: var(--text-main);
            border: 1px solid var(--glass-border);
            box-shadow: var(--glass-shadow);
            padding: 6px 12px; border-radius: 8px;
            font-size: .8rem; white-space: nowrap;
            opacity: 0; pointer-events: none;
            transition: opacity .15s; z-index: 60;
        }
        body.sidebar-collapsed .sidebar .nav-link-c:hover::after {
            opacity: 1;
        }

        /* ══════════════════════════════════════════════════
           FIX 1 — Ikon aksi TERLIHAT di LIGHT MODE
           Menyasar .btn-icon di semua level & mengabaikan style lokal
           ══════════════════════════════════════════════════ */
        [data-theme="light"] .btn-icon,
        [data-theme="light"] a.btn-icon,
        [data-theme="light"] button.btn-icon {
            color: #0D2644 !important;
            border-color: rgba(13,38,68,.18) !important;
            background: rgba(13,38,68,.04) !important;
        }
        [data-theme="light"] .btn-icon i,
        [data-theme="light"] .btn-icon .bi {
            color: inherit !important;
        }
        [data-theme="light"] .btn-icon:hover {
            background: rgba(184,154,96,.18) !important;
            border-color: var(--gold) !important;
            color: var(--gold-dk) !important;
        }
        [data-theme="light"] .btn-icon.danger,
        [data-theme="light"] button.btn-icon.danger {
            color: #C05050 !important;
            border-color: rgba(224,112,112,.25) !important;
            background: rgba(224,112,112,.06) !important;
        }
        [data-theme="light"] .btn-icon.danger:hover {
            background: rgba(224,112,112,.18) !important;
            border-color: #E07070 !important;
            color: #8B2E2E !important;
        }
        [data-theme="light"] .btn-icon.gold {
            color: var(--gold-dk) !important;
            border-color: rgba(184,154,96,.35) !important;
            background: rgba(184,154,96,.10) !important;
        }

        /* ══════════════════════════════════════════════════
           FIX 2 — Tabel DARK MODE menyatu dengan latar navy
           Hilangkan pembungkus putih, biarkan latar body tembus
           ══════════════════════════════════════════════════ */
        [data-theme="dark"] .glass:has(> .table-responsive),
        [data-theme="dark"] .glass:has(> div > table.table-glass),
        [data-theme="dark"] .glass:has(> table.table-glass) {
            background: transparent !important;
            border-color: rgba(184,154,96,.25) !important;
            box-shadow: none !important;
            backdrop-filter: none !important;
            -webkit-backdrop-filter: none !important;
        }
        [data-theme="dark"] .table-glass {
            background: transparent !important;
        }
        [data-theme="dark"] .table-glass thead th {
            color: var(--gold-lt) !important;
            background: transparent !important;
            border-color: rgba(184,154,96,.4) !important;
            border-bottom-width: 2px !important;
        }
        [data-theme="dark"] .table-glass tbody td {
            background: transparent !important;
            border-color: rgba(184,154,96,.18) !important;
        }
        [data-theme="dark"] .table-glass tbody tr:hover td {
            background: rgba(184,154,96,.06) !important;
        }
    </style>
    @stack('styles')
</head>
<body>
<div class="layout">
    @include('partials.sidebar')

    <div class="main">
        @include('partials.topbar')

        <div class="content">
            @if(session('success'))
                <div class="alert alert-success glass border-0">
                    <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger glass border-0">
                    <i class="bi bi-exclamation-triangle me-2"></i>{{ session('error') }}
                </div>
            @endif

            @yield('content')
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>

<script>
/* ══ DARK / LIGHT MODE TOGGLE ═════════════════════════════ */
const html       = document.documentElement;
const themeIcon  = document.getElementById('themeIcon');
const toggleBtn  = document.getElementById('themeToggle');

const saved = localStorage.getItem('berdikari-theme') || 'light';
applyTheme(saved, false);

function applyTheme(theme, animate = true) {
    if (!animate) {
        html.style.transition = 'none';
        requestAnimationFrame(() => { html.style.transition = ''; });
    }
    html.setAttribute('data-theme', theme);
    localStorage.setItem('berdikari-theme', theme);
    updateIcon(theme);
}

function updateIcon(theme) {
    if (!themeIcon) return;
    if (theme === 'dark') {
        themeIcon.className = 'bi bi-sun-fill';
        if (toggleBtn) toggleBtn.title = 'Beralih ke Mode Terang';
    } else {
        themeIcon.className = 'bi bi-moon-stars-fill';
        if (toggleBtn) toggleBtn.title = 'Beralih ke Mode Gelap';
    }
}

function toggleTheme() {
    const current = html.getAttribute('data-theme');
    applyTheme(current === 'dark' ? 'light' : 'dark');
}

/* ══ SIDEBAR TOGGLE ═════════════════════════════════════ */
const sidebarToggle = document.getElementById('sidebarToggle');
const sidebar = document.querySelector('.sidebar');

if (localStorage.getItem('berdikari-sidebar') === 'collapsed') {
    document.body.classList.add('sidebar-collapsed');
}

if (sidebarToggle && sidebar) {
    sidebarToggle.addEventListener('click', () => {
        if (window.innerWidth <= 768) {
            sidebar.classList.toggle('open');
        } else {
            document.body.classList.toggle('sidebar-collapsed');
            localStorage.setItem(
                'berdikari-sidebar',
                document.body.classList.contains('sidebar-collapsed') ? 'collapsed' : 'expanded'
            );
        }
    });
}

/* ══ AUTO-HIDE ALERTS ══════════════════════════════════════ */
document.querySelectorAll('.alert').forEach(el => {
    setTimeout(() => {
        el.style.transition = 'opacity .5s';
        el.style.opacity = '0';
        setTimeout(() => el.remove(), 500);
    }, 4000);
});
</script>
@stack('scripts')
</body>
</html>
