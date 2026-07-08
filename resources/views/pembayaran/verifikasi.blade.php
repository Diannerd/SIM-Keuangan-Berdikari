<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Kwitansi — Berdikari School</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        *{ font-family:'Plus Jakarta Sans',sans-serif; }
        body{ background:#091B31; color:#EAF0F7; min-height:100vh;
              display:flex; align-items:center; justify-content:center; padding:20px; }
        .card-verif{
            background:rgba(255,255,255,.04); border:1px solid rgba(255,255,255,.12);
            backdrop-filter:blur(20px); border-radius:22px; padding:32px;
            max-width:520px; width:100%;
        }
        .ic-status{ width:72px; height:72px; border-radius:50%; display:flex;
                    align-items:center; justify-content:center; font-size:2rem; margin:0 auto 16px; }
        .valid{ background:rgba(52,199,120,.15); color:#5fd99a; }
        .invalid{ background:rgba(255,99,99,.15); color:#ff8585; }
        .info-row{ display:flex; justify-content:space-between; padding:10px 0;
                   border-bottom:1px solid rgba(255,255,255,.06); font-size:.9rem; }
        .info-row .lbl{ color:rgba(234,240,247,.55); }
        .info-row b{ color:#fff; }
    </style>
</head>
<body>
<div class="card-verif text-center">
    @if($pembayaran && $pembayaran->status === 'terverifikasi')
        <div class="ic-status valid"><i class="bi bi-shield-check"></i></div>
        <h4 class="text-light mb-1">Kwitansi Sah</h4>
        <p style="color:rgba(234,240,247,.6);">Pembayaran telah diverifikasi oleh sistem SMA Berdikari School.</p>

        <div class="text-start mt-4">
            <div class="info-row"><span class="lbl">No. Kwitansi</span><b>{{ $pembayaran->no_kwitansi }}</b></div>
            <div class="info-row"><span class="lbl">Nama Siswa</span><b>{{ $pembayaran->siswa->nama }}</b></div>
            <div class="info-row"><span class="lbl">NIS</span><b>{{ $pembayaran->siswa->nis }}</b></div>
            <div class="info-row"><span class="lbl">Kelas</span><b>{{ $pembayaran->siswa->kelas->nama_kelas ?? '—' }}</b></div>
            <div class="info-row"><span class="lbl">Tanggal Bayar</span><b>{{ $pembayaran->tanggal_bayar->translatedFormat('d F Y') }}</b></div>
            <div class="info-row"><span class="lbl">Metode</span><b>{{ $pembayaran->metodePembayaran->nama ?? '—' }}</b></div>
            <div class="info-row"><span class="lbl">Total</span><b style="color:#C9AC72;">Rp {{ number_format($pembayaran->total_bayar, 0, ',', '.') }}</b></div>
        </div>
    @elseif($pembayaran && $pembayaran->status === 'dibatalkan')
        <div class="ic-status invalid"><i class="bi bi-x-octagon"></i></div>
        <h4 class="text-light mb-1">Kwitansi Dibatalkan</h4>
        <p style="color:rgba(234,240,247,.6);">Kwitansi {{ $no_kwitansi }} telah dibatalkan oleh sistem.</p>
    @else
        <div class="ic-status invalid"><i class="bi bi-x-circle"></i></div>
        <h4 class="text-light mb-1">Kwitansi Tidak Ditemukan</h4>
        <p style="color:rgba(234,240,247,.6);">Nomor kwitansi <b>{{ $no_kwitansi }}</b> tidak terdaftar dalam sistem.</p>
    @endif

    <div class="mt-4 pt-3" style="border-top:1px solid rgba(255,255,255,.08); font-size:.75rem; color:rgba(234,240,247,.4);">
        SMA Berdikari School — Sistem Informasi Keuangan
    </div>
</div>
</body>
</html>
