<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Kwitansi {{ $pembayaran->no_kwitansi }}</title>
    <style>
        * { font-family: DejaVu Sans, sans-serif; box-sizing:border-box; }
        body { margin:0; padding:20px; color:#1a2537; font-size:11px; }
        .wrap { border:2px solid #B89A60; padding:20px; border-radius:8px; }
        .header { border-bottom:2px solid #B89A60; padding-bottom:14px; margin-bottom:14px; }
        .header table { width:100%; }
        .school-name { font-size:18px; font-weight:bold; color:#091B31; }
        .school-tag { font-size:9px; color:#B89A60; font-style:italic; letter-spacing:1px; }
        .school-addr { font-size:9px; color:#555; margin-top:3px; }
        .kw-title { font-size:14px; font-weight:bold; text-align:center; margin:14px 0 4px;
                    background:#091B31; color:#fff; padding:6px; letter-spacing:2px; }
        .kw-no { text-align:center; font-size:11px; color:#B89A60; font-weight:bold; margin-bottom:14px; }
        .info-table { width:100%; margin-bottom:12px; }
        .info-table td { padding:3px 0; font-size:10px; }
        .info-table td.lbl { color:#666; width:130px; }
        .detail-table { width:100%; border-collapse:collapse; margin:14px 0; font-size:10px; }
        .detail-table th { background:#091B31; color:#fff; padding:6px; text-align:left; font-size:9px; }
        .detail-table td { padding:6px; border-bottom:1px solid #eee; }
        .detail-table .num { text-align:right; }
        .total-row { background:#f8f4ec; }
        .total-row td { font-weight:bold; color:#091B31; font-size:12px; }
        .footer { margin-top:20px; }
        .footer table { width:100%; }
        .qr-box { text-align:center; }
        .qr-box img { width:100px; height:100px; }
        .qr-box p { font-size:8px; color:#666; margin:4px 0 0; }
        .sign-box { text-align:center; padding-top:14px; }
        .sign-line { border-top:1px solid #999; margin-top:40px; padding-top:4px; font-size:10px; }
        .stamp { color:#5fa855; font-weight:bold; font-size:10px; border:2px solid #5fa855;
                 display:inline-block; padding:3px 10px; transform:rotate(-4deg); border-radius:4px; }
    </style>
</head>
<body>
<div class="wrap">
    <div class="header">
        <table>
            <tr>
                <td style="width:60px;">
                    @if(file_exists(public_path('images/berdikari.png')))
                        <img src="{{ public_path('images/berdikari.png') }}" style="width:50px;">
                    @endif
                </td>
                <td>
                    <div class="school-name">SMA BERDIKARI SCHOOL</div>
                    <div class="school-tag">INSPIRING YOUNG MINDS</div>
                    <div class="school-addr">Jl. Contoh Alamat No. 1, Bandung · Telp: (022) 123-4567</div>
                </td>
            </tr>
        </table>
    </div>

    <div class="kw-title">KWITANSI PEMBAYARAN</div>
    <div class="kw-no">{{ $pembayaran->no_kwitansi }}</div>

    <table class="info-table">
        <tr>
            <td class="lbl">Nama Siswa</td>
            <td>: <b>{{ $pembayaran->siswa->nama }}</b></td>
            <td class="lbl">Tanggal</td>
            <td>: {{ $pembayaran->tanggal_bayar->translatedFormat('d F Y') }}</td>
        </tr>
        <tr>
            <td class="lbl">NIS</td>
            <td>: {{ $pembayaran->siswa->nis }}</td>
            <td class="lbl">Metode</td>
            <td>: {{ $pembayaran->metodePembayaran->nama ?? '—' }}</td>
        </tr>
        <tr>
            <td class="lbl">Kelas</td>
            <td>: {{ $pembayaran->siswa->kelas->nama_kelas ?? '—' }}</td>
            <td class="lbl">Petugas</td>
            <td>: {{ $pembayaran->user->name ?? '—' }}</td>
        </tr>
    </table>

    <table class="detail-table">
        <thead>
            <tr>
                <th style="width:30px;">#</th>
                <th>Jenis Pembayaran</th>
                <th class="num" style="width:120px;">Jumlah</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pembayaran->jenisPembayaran as $i => $j)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $j->nama }}</td>
                    <td class="num">Rp {{ number_format($j->pivot->jumlah, 0, ',', '.') }}</td>
                </tr>
            @endforeach
            <tr class="total-row">
                <td colspan="2">TOTAL</td>
                <td class="num">Rp {{ number_format($pembayaran->total_bayar, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    <div class="footer">
        <table>
            <tr>
                <td style="width:40%;" class="qr-box">
                    @if($pembayaran->qr_code && file_exists(storage_path('app/public/'.$pembayaran->qr_code)))
                        <img src="{{ storage_path('app/public/'.$pembayaran->qr_code) }}" alt="QR">
                    @endif
                    <p>Scan untuk verifikasi keaslian kwitansi</p>
                    @if($pembayaran->status === 'terverifikasi')
                        <span class="stamp">✓ LUNAS</span>
                    @endif
                </td>
                <td class="sign-box">
                    <div>Bandung, {{ $pembayaran->tanggal_bayar->translatedFormat('d F Y') }}</div>
                    <div>Petugas Keuangan,</div>
                    <div class="sign-line">{{ $pembayaran->user->name ?? '—' }}</div>
                </td>
            </tr>
        </table>
    </div>
</div>
</body>
</html>
