@extends('layouts.app')

@section('title', 'Dashboard Keuangan')
@section('page-title', 'Dashboard Keuangan')
@section('page-sub', 'Ringkasan keuangan SMA Berdikari School')

@push('styles')
<style>
    .stat-card{ padding:22px; position:relative; overflow:hidden; }
    .stat-card .ic{
        width:48px; height:48px; border-radius:14px;
        display:flex; align-items:center; justify-content:center;
        font-size:1.4rem; margin-bottom:14px;
    }
    .stat-card .label{ font-size:.8rem; color:rgba(234,240,247,.6); font-weight:600; }
    .stat-card .value{ font-size:1.7rem; font-weight:800; color:#fff; line-height:1.2; }
    .stat-card .sub{ font-size:.72rem; color:rgba(234,240,247,.45); margin-top:4px; }

    .ic-gold{ background:rgba(184,154,96,.18); color:var(--gold-lt); }
    .ic-green{ background:rgba(52,199,120,.15); color:#5fd99a; }
    .ic-blue{ background:rgba(90,160,255,.15); color:#7db4ff; }
    .ic-red{ background:rgba(255,99,99,.15); color:#ff8585; }

    .chart-card{ padding:22px; }
    .chart-card h6{ font-weight:700; color:#fff; margin-bottom:16px; }
    .chart-wrap{ position:relative; height:260px; }

    .table-glass{ color:#EAF0F7; }
    .table-glass thead th{
        color:rgba(234,240,247,.55); font-size:.72rem; text-transform:uppercase;
        letter-spacing:.6px; border-color:rgba(255,255,255,.08); font-weight:700;
    }
    .table-glass tbody td{ border-color:rgba(255,255,255,.06); font-size:.88rem; vertical-align:middle; }
    .badge-soft{ font-size:.68rem; font-weight:700; padding:4px 10px; border-radius:999px; }
    .badge-verif{ background:rgba(52,199,120,.15); color:#5fd99a; }
    .badge-pending{ background:rgba(255,193,7,.15); color:#ffd873; }
    .badge-batal{ background:rgba(255,99,99,.15); color:#ff8585; }

    /* ══ LIGHT MODE OVERRIDES ══ */
    [data-theme="light"] .stat-card .label { color: rgba(13,38,68,.55); }
    [data-theme="light"] .stat-card .value { color: #0D2644; }
    [data-theme="light"] .stat-card .sub { color: rgba(13,38,68,.40); }
    [data-theme="light"] .chart-card h6 { color: #0D2644; }
    [data-theme="light"] .table-glass { color: #0D2644; }
    [data-theme="light"] .table-glass thead th { color: rgba(13,38,68,.60) !important; border-color: rgba(13,38,68,.10) !important; }
    [data-theme="light"] .table-glass tbody td { border-color: rgba(13,38,68,.07) !important; color: #0D2644 !important; }
    [data-theme="light"] .table-glass td[colspan] { color: rgba(13,38,68,.35) !important; }
</style>
@endpush

@section('content')

{{-- ===== Kartu Statistik ===== --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="glass stat-card h-100">
            <div class="ic ic-blue"><i class="bi bi-people-fill"></i></div>
            <div class="label">Siswa Aktif</div>
            <div class="value">{{ number_format($totalSiswa, 0, ',', '.') }}</div>
            <div class="sub">Total siswa berstatus aktif</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="glass stat-card h-100">
            <div class="ic ic-green"><i class="bi bi-cash-stack"></i></div>
            <div class="label">Total Pemasukan</div>
            <div class="value">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</div>
            <div class="sub">Seluruh pembayaran terverifikasi</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="glass stat-card h-100">
            <div class="ic ic-gold"><i class="bi bi-calendar-check-fill"></i></div>
            <div class="label">Pemasukan Bulan Ini</div>
            <div class="value">Rp {{ number_format($pemasukanBulanIni, 0, ',', '.') }}</div>
            <div class="sub">{{ now()->translatedFormat('F Y') }}</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="glass stat-card h-100">
            <div class="ic ic-red"><i class="bi bi-exclamation-circle-fill"></i></div>
            <div class="label">Tagihan Belum Lunas</div>
            <div class="value">{{ number_format($tagihanBelumLunas, 0, ',', '.') }}</div>
            <div class="sub">Tunggakan Rp {{ number_format($nominalTunggakan, 0, ',', '.') }}</div>
        </div>
    </div>
</div>

{{-- ===== Grafik ===== --}}
<div class="row g-3 mb-4">
    <div class="col-lg-8">
        <div class="glass chart-card">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h6 class="mb-0"><i class="bi bi-graph-up-arrow me-2 text-warning"></i>Tren Pemasukan 6 Bulan Terakhir</h6>
                @if($pembayaranPending > 0)
                    <span class="badge-soft badge-pending">{{ $pembayaranPending }} menunggu verifikasi</span>
                @endif
            </div>
            <div class="chart-wrap">
                <canvas id="chartTren"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="glass chart-card">
            <h6><i class="bi bi-pie-chart-fill me-2 text-warning"></i>Komposisi per Jenis</h6>
            <div class="chart-wrap">
                <canvas id="chartKomposisi"></canvas>
            </div>
        </div>
    </div>
</div>

{{-- ===== Pembayaran Terbaru (maks 6 baris) ===== --}}
<div class="glass chart-card">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="mb-0"><i class="bi bi-clock-history me-2 text-warning"></i>Pembayaran Terbaru</h6>
        <a href="{{ route('pembayaran.index') }}" class="btn btn-gold btn-sm">
            Lihat Semua <i class="bi bi-arrow-right ms-1"></i>
        </a>
    </div>
    <div class="table-responsive">
        <table class="table table-glass align-middle mb-0">
            <thead>
                <tr>
                    <th>No. Kwitansi</th>
                    <th>Siswa</th>
                    <th>Tanggal</th>
                    <th>Metode</th>
                    <th class="text-end">Total</th>
                    <th class="text-center">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pembayaranTerbaru as $bayar)
                    <tr>
                        <td class="fw-semibold">{{ $bayar->no_kwitansi }}</td>
                        <td>{{ $bayar->siswa->nama ?? '—' }}</td>
                        <td>{{ optional($bayar->tanggal_bayar)->translatedFormat('d M Y') }}</td>
                        <td>{{ $bayar->metodePembayaran->nama ?? '—' }}</td>
                        <td class="text-end fw-semibold">Rp {{ number_format($bayar->total_bayar, 0, ',', '.') }}</td>
                        <td class="text-center">
                            @php
                                $map = [
                                    'terverifikasi' => ['badge-verif', 'Terverifikasi'],
                                    'pending'       => ['badge-pending', 'Pending'],
                                    'dibatalkan'    => ['badge-batal', 'Dibatalkan'],
                                ];
                                [$cls, $txt] = $map[$bayar->status] ?? ['badge-pending', ucfirst($bayar->status)];
                            @endphp
                            <span class="badge-soft {{ $cls }}">{{ $txt }}</span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4">
                            <i class="bi bi-inbox fs-3 d-block mb-2"></i>Belum ada data pembayaran
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection

@push('scripts')
<script>
    const isLight = () => document.documentElement.getAttribute('data-theme') === 'light';
    const gold     = '#C9AC72';
    const goldSoft = 'rgba(201,172,114,.15)';
    const gridCol  = () => isLight() ? 'rgba(13,38,68,.08)' : 'rgba(255,255,255,.06)';
    const tickCol  = () => isLight() ? 'rgba(13,38,68,.55)' : 'rgba(234,240,247,.6)';
    const rupiahShort = (v) => {
        if (v >= 1e9) return 'Rp ' + (v / 1e9).toFixed(1) + ' M';
        if (v >= 1e6) return 'Rp ' + (v / 1e6).toFixed(1) + ' jt';
        if (v >= 1e3) return 'Rp ' + (v / 1e3).toFixed(0) + ' rb';
        return 'Rp ' + v;
    };

    const ctxTren = document.getElementById('chartTren');
    const gradient = ctxTren.getContext('2d').createLinearGradient(0, 0, 0, 260);
    gradient.addColorStop(0, 'rgba(201,172,114,.35)');
    gradient.addColorStop(1, 'rgba(201,172,114,0)');

    const trenChart = new Chart(ctxTren, {
        type: 'line',
        data: {
            labels: @json($labelsTren),
            datasets: [{
                label: 'Pemasukan', data: @json($dataTren),
                borderColor: gold, backgroundColor: gradient, fill: true,
                tension: .38, borderWidth: 2.5,
                pointBackgroundColor: gold, pointRadius: 4, pointHoverRadius: 6,
            }]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: { legend: { display: false }, tooltip: { callbacks: { label: (c) => 'Rp ' + c.parsed.y.toLocaleString('id-ID') } } },
            scales: {
                y: { beginAtZero: true, grid: { color: gridCol() }, ticks: { color: tickCol(), callback: (v) => rupiahShort(v) } },
                x: { grid: { display: false }, ticks: { color: tickCol() } }
            }
        }
    });

    const ctxKom = document.getElementById('chartKomposisi');
    const komChart = new Chart(ctxKom, {
        type: 'doughnut',
        data: {
            labels: @json($labelsKomposisi),
            datasets: [{ data: @json($dataKomposisi), backgroundColor: ['#C9AC72','#7db4ff','#5fd99a','#ff8585','#b78cff','#ffd873'], borderColor: '#0D2644', borderWidth: 3 }]
        },
        options: {
            responsive: true, maintainAspectRatio: false, cutout: '62%',
            plugins: { legend: { position: 'bottom', labels: { color: tickCol(), boxWidth: 12, padding: 14, font: { size: 11 } } }, tooltip: { callbacks: { label: (c) => c.label + ': Rp ' + c.parsed.toLocaleString('id-ID') } } }
        }
    });

    new MutationObserver(() => {
        [trenChart, komChart].forEach(chart => {
            if (chart.config.type === 'line') {
                chart.options.scales.y.grid.color = gridCol();
                chart.options.scales.y.ticks.color = tickCol();
                chart.options.scales.x.ticks.color = tickCol();
            }
            if (chart.config.type === 'doughnut') {
                chart.options.plugins.legend.labels.color = tickCol();
            }
            chart.update();
        });
    }).observe(document.documentElement, { attributes: true, attributeFilter: ['data-theme'] });
</script>
@endpush
