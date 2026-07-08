@php
    $isAdmin = auth()->user()->isAdmin();
@endphp
<aside class="sidebar">
    <div class="brand">
        <img src="{{ asset('images/berdikari.png') }}" alt="Berdikari">
        <div class="txt">
            <b>Berdikari School</b>
            <small>Inspiring Young Minds</small>
        </div>
    </div>

    <a href="{{ route('dashboard') }}"
       data-title="Dashboard Keuangan"
       class="nav-link-c {{ request()->routeIs('dashboard') ? 'active' : '' }}">
        <i class="bi bi-grid-1x2-fill"></i> <span>Dashboard Keuangan</span>
    </a>

    <div class="nav-label">Data Master</div>
    <a href="{{ route('siswa.index') }}"
       data-title="Data Siswa"
       class="nav-link-c {{ request()->routeIs('siswa.*') ? 'active' : '' }}">
        <i class="bi bi-people-fill"></i> <span>Data Siswa</span>
    </a>
    <a href="{{ route('kelas.index') }}"
       data-title="Data Kelas"
       class="nav-link-c {{ request()->routeIs('kelas.*') ? 'active' : '' }}">
        <i class="bi bi-door-open-fill"></i> <span>Data Kelas</span>
    </a>
    <a href="{{ route('jenis-pembayaran.index') }}"
       data-title="Jenis Pembayaran"
       class="nav-link-c {{ request()->routeIs('jenis-pembayaran.*') ? 'active' : '' }}">
        <i class="bi bi-tags-fill"></i> <span>Jenis Pembayaran</span>
    </a>
    <a href="{{ route('tahun-ajaran.index') }}"
       data-title="Tahun Ajaran"
       class="nav-link-c {{ request()->routeIs('tahun-ajaran.*') ? 'active' : '' }}">
        <i class="bi bi-calendar-range-fill"></i> <span>Tahun Ajaran</span>
    </a>
    <a href="{{ route('metode-pembayaran.index') }}"
       data-title="Metode Pembayaran"
       class="nav-link-c {{ request()->routeIs('metode-pembayaran.*') ? 'active' : '' }}">
        <i class="bi bi-credit-card-2-front-fill"></i> <span>Metode Pembayaran</span>
    </a>

    <div class="nav-label">Keuangan</div>
    <a href="{{ route('tagihan.index') }}"
       data-title="Kelola Tagihan"
       class="nav-link-c {{ request()->routeIs('tagihan.*') ? 'active' : '' }}">
        <i class="bi bi-receipt"></i> <span>Kelola Tagihan</span>
    </a>
    <a href="{{ route('pembayaran.index') }}"
       data-title="Input Pembayaran"
       class="nav-link-c {{ request()->routeIs('pembayaran.*') ? 'active' : '' }}">
        <i class="bi bi-cash-coin"></i> <span>Input Pembayaran</span>
    </a>

    <div class="nav-label">Laporan</div>
    <a href="{{ route('laporan.index') }}"
       data-title="Laporan Pembayaran"
       class="nav-link-c {{ request()->routeIs('laporan.*') ? 'active' : '' }}">
        <i class="bi bi-file-earmark-bar-graph-fill"></i> <span>Laporan Pembayaran</span>
    </a>

    @if($isAdmin)
        <div class="nav-label">Pengaturan</div>
        <a href="{{ route('users.index') }}"
           data-title="Kelola Pengguna"
           class="nav-link-c {{ request()->routeIs('users.*') ? 'active' : '' }}">
            <i class="bi bi-person-gear"></i> <span>Kelola Pengguna</span>
        </a>
        <a href="{{ route('activity-log.index') }}"
           data-title="Log Aktivitas"
           class="nav-link-c {{ request()->routeIs('activity-log.*') ? 'active' : '' }}">
            <i class="bi bi-clock-history"></i> <span>Log Aktivitas</span>
        </a>
    @endif
</aside>
