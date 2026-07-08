<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Pembayaran</title>
    <style>
        * { font-family: DejaVu Sans, sans-serif; box-sizing:border-box; }
        body { margin:0; padding:20px; color:#1a2537; font-size:10px; }
        .header { border-bottom:2px solid #B89A60; padding-bottom:10px; margin-bottom:12px; }
        .school-name { font-size:16px; font-weight:bold; color:#091B31; }
        .school-tag { font-size:8px; color:#B89A60; font-style:italic; letter-spacing:1px; }
        .title { font-size:13px; font-weight:bold; text-align:center; margin:8px 0;
                 background:#091B31; color:#fff; padding:5px; letter-spacing:1px; }
        .meta { font-size:9px; color:#555; margin-bottom:10px; }
        table.data { width:100%; border-collapse:collapse; }
        table.data th { background:#091B31; color:#fff; padding:5px; text-align:left; font-size:8px; }
        table.data td { padding:5px; border-bottom:1px solid #eee; }
        table.data .num { text-align:right; }
        .total-row td { font-weight:bold; background:#f8f4ec; color:#091B31; font-size:11px; }
    </style>
</head>
<body>
    <div class="header">
        <div class="school-name">SMA BERDIKARI SCHOOL</div>
        <div class="school-tag">INSPIRING YOUNG MINDS</div>
    </div>

    <div class="title">LAPORAN PEMBAYARAN</div>

    <div class="meta">
        Dicetak: {{ now()->translatedFormat('d F Y H:i') }}
        @if(!empty($filters['dari']) || !empty($filters['sampai']))
            · Periode: {{ $filters['dari'] ?? '...' }} s/d {{ $filters['sampai'] ?? '...' }}
        @endif
        · Total Transaksi: {{ number_format($totalTransaksi, 0, ',', '.') }}
    </div>

    <table class="data">
        <thead>
            <tr>
                <th style="width:25px;">#</th>
                <th>No. Kwitansi</th>
                <th>Tanggal</th>
                <th>Siswa</th>
                <th>Kelas</th>
                <th>Metode</th>
                <th class="num">Total</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pembayaran as $i => $b)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $b->no_kwitansi }}</td>
                    <td>{{ optional($b->tanggal_bayar)->format('d/m/Y') }}</td>
                    <td>{{ $b->siswa->nama ?? '—' }} ({{ $b->siswa->nis ?? '-' }})</td>
                    <td>{{ $b->siswa->kelas->nama_kelas ?? '—' }}</td>
                    <td>{{ $b->metodePembayaran->nama ?? '—' }}</td>
                    <td class="num">Rp {{ number_format($b->total_bayar, 0, ',', '.') }}</td>
                    <td>{{ ucfirst($b->status) }}</td>
                </tr>
            @endforeach
            <tr class="total-row">
                <td colspan="6">TOTAL PEMASUKAN (Terverifikasi)</td>
                <td class="num">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</td>
                <td></td>
            </tr>
        </tbody>
    </table>
</body>
</html>
