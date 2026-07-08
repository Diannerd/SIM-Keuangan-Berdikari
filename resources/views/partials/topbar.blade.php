{{--
    partials/topbar.blade.php
    Letakkan file ini di: resources/views/partials/topbar.blade.php
--}}
<div class="topbar">

    {{-- ── Kiri: hamburger + judul halaman ── --}}
    <div class="d-flex align-items-center gap-3">
        <button class="icon-btn" id="sidebarToggle" title="Perkecil menu" aria-label="Toggle sidebar">
            <i class="bi bi-list"></i>
        </button>
        <div>
            <div class="topbar-title">@yield('page-title', 'Dashboard Keuangan')</div>
            <div class="topbar-sub">@yield('page-sub', 'Ringkasan keuangan SMA Berdikari School')</div>
        </div>
    </div>

    {{-- ── Kanan: toggle, notif, user ── --}}
    <div class="d-flex align-items-center gap-2">

        {{-- Tombol Dark/Light Mode ──────────────────────── --}}
        <button class="icon-btn"
                id="themeToggle"
                onclick="toggleTheme()"
                title="Beralih ke Mode Gelap"
                aria-label="Toggle tema">
            <i class="bi bi-moon-stars-fill" id="themeIcon"></i>
        </button>

        {{-- Notifikasi ── --}}
<div class="dropdown">
    <button class="icon-btn position-relative" type="button"
            data-bs-toggle="dropdown" aria-expanded="false" title="Notifikasi">
        <i class="bi bi-bell"></i>
        @if(($notifTagihan ?? collect())->isNotEmpty())
        <span style="
            position:absolute; top:6px; right:6px;
            min-width:16px; height:16px; padding:0 4px;
            border-radius:999px; background:#E07070; color:#fff;
            font-size:.6rem; font-weight:700; line-height:16px;
            border:2px solid var(--topbar-bg);">
            {{ $notifTagihan->count() }}
        </span>
        @endif
    </button>

    <ul class="dropdown-menu dropdown-menu-dark dropdown-menu-end mt-2 p-0"
        style="width:320px; max-height:400px; overflow-y:auto;">
        <li class="px-3 py-2 border-bottom" style="border-color:var(--glass-border)!important;">
            <b style="font-size:.85rem;">Tagihan Jatuh Tempo</b>
        </li>
        @forelse($notifTagihan ?? [] as $t)
            <li>
                <a class="dropdown-item py-2" href="{{ route('tagihan.index') }}">
                    <div class="d-flex align-items-start gap-2">
                        <i class="bi bi-exclamation-circle-fill" style="color:#E07070;"></i>
                        <div style="white-space:normal;">
                            <div style="font-size:.82rem; font-weight:600;">{{ $t->siswa->nama ?? '—' }}</div>
                            <small style="color:var(--text-sub);">
                                Rp {{ number_format($t->nominal, 0, ',', '.') }} ·
                                jatuh tempo {{ optional($t->jatuh_tempo)->translatedFormat('d M Y') }}
                            </small>
                        </div>
                    </div>
                </a>
            </li>
        @empty
            <li class="px-3 py-4 text-center" style="color:var(--text-muted); font-size:.82rem;">
                <i class="bi bi-check2-circle d-block mb-1 fs-4"></i>
                Tidak ada tagihan mendesak.
            </li>
        @endforelse
        <li class="border-top" style="border-color:var(--glass-border)!important;">
            <a class="dropdown-item text-center py-2" href="{{ route('tagihan.index') }}"
               style="font-size:.8rem; color:var(--gold-dk);">
                Lihat semua tagihan →
            </a>
        </li>
    </ul>
</div>

        {{-- User chip / dropdown ────────────────────────── --}}
        <div class="dropdown">
            <button class="d-flex align-items-center gap-2 border-0 bg-transparent p-0"
                    type="button"
                    data-bs-toggle="dropdown"
                    aria-expanded="false"
                    style="cursor:pointer;">
                <div class="avatar">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
                <div class="text-start d-none d-md-block" style="line-height:1.25;">
                    <div style="font-size:.88rem; font-weight:700; color:var(--text-main);">
                        {{ auth()->user()->name }}
                    </div>
                    <span class="role-badge">{{ ucfirst(auth()->user()->role) }}</span>
                </div>
                <i class="bi bi-chevron-down ms-1"
                   style="font-size:.75rem; color:var(--text-muted);"></i>
            </button>

            <ul class="dropdown-menu dropdown-menu-dark dropdown-menu-end mt-2">
                <li>
                    <a class="dropdown-item d-flex align-items-center gap-2" href="{{ route('profile.edit') }}">
                        <i class="bi bi-person-circle"></i> Profil Saya
                    </a>
                </li>
                @if(auth()->user()->isAdmin())
                <li>
                    <a class="dropdown-item d-flex align-items-center gap-2" href="{{ route('users.index') }}">
                        <i class="bi bi-gear"></i> Pengaturan
                    </a>
                </li>
                @endif
                <li><hr class="dropdown-divider" style="border-color:var(--glass-border);"></li>
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                                class="dropdown-item d-flex align-items-center gap-2 text-danger">
                            <i class="bi bi-box-arrow-right"></i> Keluar
                        </button>
                    </form>
                </li>
            </ul>
        </div>

    </div>
</div>
