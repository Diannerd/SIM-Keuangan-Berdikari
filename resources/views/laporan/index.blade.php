@extends('layouts.app')

@section('title', 'Laporan Pembayaran')
@section('page-title', 'Laporan Pembayaran')
@section('page-sub', 'Rekap transaksi pembayaran SMA Berdikari School')

@push('styles')
<style>
    .toolbar{ padding:18px 20px; }
    .form-glass{
        background:rgba(255,255,255,.05); border:1px solid rgba(255,255,255,.14);
        color:#EAF0F7; border-radius:12px;
    }
    .form-glass:focus{
        background:rgba(255,255,255,.07); border-color:var(--gold);
        box-shadow:0 0 0 .2rem var(--gold-glow); color:#fff;
    }
    [data-theme="light"] .form-glass{ background:#fff; color:#0D2644; border-color:rgba(0,0,0,.12); }
    select.form-glass option{ background:#0D2644; color:#EAF0F7; }
    [data-theme="light"] select.form-glass option{ background:#fff; color:#0D2644; }

    .stat-card{ padding:20px 22px; }
    .stat-card .lbl{ font-size:.72rem; text-transform:uppercase; letter-spacing:.6px;
        color:var(--text-sub); font-weight:700; }
    .stat-card .val{ font-size:1.5rem; font-weight:800; color:var(--text-main); margin-top:6px; }
    .stat-card .ico{ width:44px; height:44px; border-radius:14px;
        background:linear-gradient(135deg,var(--gold-lt),var(--gold-dk)); color:#1a1205;
        display:flex; align-items:center; justify-content:center; font-size:1.2rem; }

    .table-glass{ color:var(--text-main); }
    .table-glass thead th{
        color:var(--text-sub); font-size:.72rem; text-transform:uppercase;
        letter-spacing:.6px; border-color:var(--glass-border); font-weight:700;
    }
    .table-glass tbody td{ border-color:var(--glass-border); font-size:.88rem; vertical-align:middle; }
    .table-glass tbody tr:hover{ background:var(--nav-hover-bg); }

    .badge-soft{ font-size:.68rem; font-weight:700; padding:4px 10px; border-radius:999px; }
    .badge-verif{ background:rgba(52,199,120,.15); color:#5fd99a; }
    .badge-pending{ background:rgba(255,193,7,.15); color:#ffd873; }
    .badge-batal{ background:rgba(255,99,99,.15); color:#ff8585; }
</style>
@endpush

@section('content')

{{-- ══ KARTU RINGKASAN ══════════════════════════════════ --}}
<div class="row g-3 mb-3">
    <div class="col-md-4">
        <div class="glass stat-card d-flex justify-content-between align-items-center">
            <div>
                <div class="lbl">Total Pemasukan</div>
                <div class="val">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</div>
            </div>
            <div class="ico"><i class="bi bi-cash-stack"></i></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="glass stat-card d-flex justify-content-between align-items-center">
            <div>
                <div class="lbl">Total Transaksi</div>
                <div class="val">{{ number_format($totalTransaksi, 0, ',', '.') }}</div>
            </div>
            <div class="ico"><i class="bi bi-receipt-cutoff"></i></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="glass stat-card d-flex justify-content-between align-items-center">
            <div>
                <div class="lbl">Jumlah Siswa</div>
                <div class="val">{{ number_format($totalSiswa, 0, ',', '.') }}</div>
            </div>
            <div class="ico"><i class="bi bi-people-fill"></i></div>
        </div>
    </div>
</div>

{{-- ══ FILTER ═══════════════════════════════════════════ --}}
<div class="glass toolbar mb-3">
    <form method="GET" action="{{ route('laporan.index') }}" class="row g-2 align-items-end">
        <div class="col-md-3">
            <label class="form-label mb-1" style="font-size:.75rem;color:var(--text-sub);">Cari</label>
            <input type="text" name="q" value="{{ $filters['q'] ?? '' }}"
                   class="form-control form-glass" placeholder="No. kwitansi / nama / NIS...">
        </div>
        <div class="col-md-2">
            <label class="form-label mb-1" style="font-size:.75rem;color:var(--text-sub);">Dari Tgl</label>
            <input type="date" name="dari" value="{{ $filters['dari'] ?? '' }}" class="form-control form-glass">
        </div>
        <div class="col-md-2">
            <label class="form-label mb-1" style="font-size:.75rem;color:var(--text-sub);">Sampai Tgl</label>
            <input type="date" name="sampai" value="{{ $filters['sampai'] ?? '' }}" class="form-control form-glass">
        </div>
        <div class="col-md-2">
            <label class="form-label mb-1" style="font-size:.75rem;color:var(--text-sub);">Kelas</label>
            <select name="kelas_id" class="form-select form-glass">
                <option value="">Semua</option>
                @foreach($daftarKelas as $k)
                    <option value="{{ $k->id }}" @selected(($filters['kelas_id'] ?? '')==$k->id)>{{ $k->nama_kelas }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label mb-1" style="font-size:.75rem;color:var(--text-sub);">Tahun Ajaran</label>
            <select name="tahun_ajaran_id" class="form-select form-glass">
                <option value="">Semua</option>
                @foreach($daftarTahun as $t)
                    <option value="{{ $t->id }}" @selected(($filters['tahun_ajaran_id'] ?? '')==$t->id)>{{ $t->nama }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label mb-1" style="font-size:.75rem;color:var(--text-sub);">Jenis Pembayaran</label>
            <select name="jenis_id" class="form-select form-glass">
                <option value="">Semua</option>
                @foreach($daftarJenis as $j)
                    <option value="{{ $j->id }}" @selected(($filters['jenis_id'] ?? '')==$j->id)>{{ $j->nama }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label mb-1" style="font-size:.75rem;color:var(--text-sub);">Status</label>
            <select name="status" class="form-select form-glass">
                <option value="">Semua Status</option>
                <option value="terverifikasi" @selected(($filters['status'] ?? '')=='terverifikasi')>Terverifikasi</option>
                <option value="pending"       @selected(($filters['status'] ?? '')=='pending')>Pending</option>
                <option value="dibatalkan"    @selected(($filters['status'] ?? '')=='dibatalkan')>Dibatalkan</option>
            </select>
        </div>
        <div class="col-md-6 d-flex gap-2">
            <button type="submit" class="btn btn-gold"><i class="bi bi-funnel me-1"></i>Terapkan</button>
            <a href="{{ route('laporan.index') }}" class="btn btn-gold" style="filter:grayscale(.3);">
                <i class="bi bi-arrow-counterclockwise me-1"></i>Reset
            </a>
            @if(auth()->user()->isAdmin())
                <div class="ms-auto d-flex gap-2">
                    <a href="{{ route('laporan.cetak-pdf', request()->query()) }}" target="_blank" class="btn btn-gold" style="background: linear-gradient(135deg, #99000D, #C8102E); color: #fff;">
                        <i class="bi bi-file-earmark-pdf me-1"></i>Export PDF
                    </a>
                    <a href="{{ route('laporan.cetak-excel', request()->query()) }}" class="btn btn-gold" style="background:#1D6F42; color:#fff;">
                        <i class="bi bi-file-earmark-spreadsheet me-1"></i>Export Excel
                    </a>
                </div>
            @endif
        </div>
    </form>
</div>

{{-- ══ GRAFIK PEMASUKAN ═════════════════════════════════ --}}
@if($chartData->isNotEmpty())
<div class="glass mb-3" style="padding:22px;">
    <h6 style="color:var(--text-main); font-weight:700;">Pemasukan per Bulan (Terverifikasi)</h6>
    <canvas id="chartPemasukan" height="90"></canvas>
</div>
@endif

{{-- ══ TABEL ════════════════════════════════════════════ --}}
<div class="glass" style="padding:22px;">
    <div class="table-responsive">
        <table class="table table-glass align-middle mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>No. Kwitansi</th>
                    <th>Tanggal</th>
                    <th>Siswa</th>
                    <th>Jenis Pembayaran</th>
                    <th>Metode</th>
                    <th class="text-end">Total</th>
                    <th class="text-center">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pembayaran as $i => $b)
                    @php
                        $map = [
                            'terverifikasi' => ['badge-verif', 'Terverifikasi'],
                            'pending'       => ['badge-pending', 'Pending'],
                            'dibatalkan'    => ['badge-batal', 'Dibatalkan'],
                        ];
                        [$cls, $txt] = $map[$b->status] ?? ['badge-pending', ucfirst($b->status)];
                    @endphp
                    <tr>
                        <td>{{ $pembayaran->firstItem() + $i }}</td>
                        <td class="fw-semibold">{{ $b->no_kwitansi }}</td>
                        <td>{{ optional($b->tanggal_bayar)->translatedFormat('d M Y') }}</td>
                        <td>
                            <div class="fw-semibold">{{ $b->siswa->nama ?? '—' }}</div>
                            <small style="color:var(--text-muted);">
                                {{ $b->siswa->nis ?? '' }} · {{ $b->siswa->kelas->nama_kelas ?? '' }}
                            </small>
                        </td>
                        <td>
                            @foreach($b->jenisPembayaran as $j)
                                <span class="badge-soft" style="background:rgba(184,154,96,.15);color:var(--gold-lt);">
                                    {{ $j->nama }}
                                </span>
                            @endforeach
                        </td>
                        <td>{{ $b->metodePembayaran->nama ?? '—' }}</td>
                        <td class="text-end fw-semibold">Rp {{ number_format($b->total_bayar, 0, ',', '.') }}</td>
                        <td class="text-center"><span class="badge-soft {{ $cls }}">{{ $txt }}</span></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-5" style="color:var(--text-muted);">
                            <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                            Tidak ada data pembayaran untuk filter ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($pembayaran->hasPages())
        <div class="d-flex justify-content-between align-items-center mt-3 flex-wrap gap-2">
            <small style="color:var(--text-muted);">
                Menampilkan {{ $pembayaran->firstItem() }}–{{ $pembayaran->lastItem() }}
                dari {{ $pembayaran->total() }} data
            </small>
            {{ $pembayaran->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection

@push('scripts')
@if($chartData->isNotEmpty())
<script>
    const ctx = document.getElementById('chartPemasukan');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: {!! $chartLabels->toJson() !!},
            datasets: [{
                label: 'Pemasukan (Rp)',
                data: {!! $chartData->toJson() !!},
                backgroundColor: 'rgba(184,154,96,.55)',
                borderColor: '#B89A60',
                borderWidth: 1,
                borderRadius: 6,
            }]
        },
        options: {
            plugins: { legend: { display: false } },
            scales: {
                y: {
                    ticks: { callback: v => 'Rp ' + v.toLocaleString('id-ID') },
                    grid: { color: 'rgba(128,128,128,.12)' }
                },
                x: { grid: { display: false } }
            }
        }
    });
</script>
@endif
@endpush
