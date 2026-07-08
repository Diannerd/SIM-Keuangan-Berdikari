@extends('layouts.app')

@section('title', 'Input Pembayaran')
@section('subtitle', 'Daftar transaksi pembayaran')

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
    .form-glass::placeholder{ color:rgba(234,240,247,.4); }
    select.form-glass option{ background:#0D2644; color:#EAF0F7; }

    .table-glass{ color:#EAF0F7; }
    .table-glass thead th{
        color:rgba(234,240,247,.55); font-size:.72rem; text-transform:uppercase;
        letter-spacing:.6px; border-color:rgba(255,255,255,.08); font-weight:700;
    }
    .table-glass tbody td{ border-color:rgba(255,255,255,.06); font-size:.88rem; vertical-align:middle; }
    .table-glass tbody tr:hover{ background:rgba(255,255,255,.03); }

    .badge-soft{ font-size:.68rem; font-weight:700; padding:4px 10px; border-radius:999px; }
    .badge-verif{ background:rgba(52,199,120,.15); color:#5fd99a; }
    .badge-pending{ background:rgba(255,193,7,.15); color:#ffd873; }
    .badge-batal{ background:rgba(255,99,99,.15); color:#ff8585; }

    .btn-icon{
        width:34px; height:34px; border-radius:10px; border:1px solid rgba(255,255,255,.12);
        background:rgba(255,255,255,.04); display:inline-flex; align-items:center;
        justify-content:center; color:#EAF0F7; transition:all .15s;
    }
    .btn-icon:hover{ background:rgba(255,255,255,.1); color:#fff; }
    .btn-icon.danger:hover{ background:rgba(255,99,99,.2); color:#ff8585; }
    .btn-icon.gold:hover{ background:rgba(184,154,96,.2); color:var(--gold-lt); }
</style>
@endpush

@section('content')
<div class="glass toolbar mb-3">
    <form method="GET" action="{{ route('pembayaran.index') }}" class="row g-2 align-items-center">
        <div class="col-md-5">
            <div class="position-relative">
                <i class="bi bi-search position-absolute" style="left:14px; top:11px; color:rgba(234,240,247,.4);"></i>
                <input type="text" name="q" value="{{ $search }}"
                       class="form-control form-glass ps-5"
                       placeholder="Cari no. kwitansi, nama siswa, atau NIS...">
            </div>
        </div>
        <div class="col-md-3">
            <select name="status" class="form-select form-glass">
                <option value="">Semua Status</option>
                <option value="terverifikasi" @selected(request('status')=='terverifikasi')>Terverifikasi</option>
                <option value="pending"       @selected(request('status')=='pending')>Pending</option>
                <option value="dibatalkan"    @selected(request('status')=='dibatalkan')>Dibatalkan</option>
            </select>
        </div>
        <div class="col-md-4 d-flex gap-2 justify-content-md-end">
            <button type="submit" class="btn btn-gold"><i class="bi bi-funnel me-1"></i>Filter</button>
            <a href="{{ route('pembayaran.create') }}" class="btn btn-gold">
                <i class="bi bi-plus-lg me-1"></i>Input Pembayaran
            </a>
        </div>
    </form>
</div>

<div class="glass" style="padding:22px;">
    <div class="table-responsive">
        <table class="table table-glass align-middle mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>No. Kwitansi</th>
                    <th>Siswa</th>
                    <th>Tanggal</th>
                    <th>Metode</th>
                    <th>Petugas</th>
                    <th class="text-end">Total</th>
                    <th class="text-center">Status</th>
                    <th class="text-end">Aksi</th>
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
                        <td>
                            <div class="fw-semibold">{{ $b->siswa->nama ?? '—' }}</div>
                            <small style="color:rgba(234,240,247,.45);">
                                {{ $b->siswa->nis ?? '' }} · {{ $b->siswa->kelas->nama_kelas ?? '' }}
                            </small>
                        </td>
                        <td>{{ optional($b->tanggal_bayar)->translatedFormat('d M Y') }}</td>
                        <td>{{ $b->metodePembayaran->nama ?? '—' }}</td>
                        <td style="color:rgba(234,240,247,.65);">{{ $b->user->name ?? '—' }}</td>
                        <td class="text-end fw-semibold">Rp {{ number_format($b->total_bayar, 0, ',', '.') }}</td>
                        <td class="text-center"><span class="badge-soft {{ $cls }}">{{ $txt }}</span></td>
                        <td class="text-end">
                            <a href="{{ route('pembayaran.kwitansi', $b) }}" target="_blank"
                               class="btn-icon gold" title="Cetak Kwitansi">
                                <i class="bi bi-printer"></i>
                            </a>
                            {{-- Tombol Edit & Hapus dikunci hanya untuk Admin --}}
                            @if(auth()->user()->isAdmin())
                                <a href="{{ route('pembayaran.edit', $b) }}" class="btn-icon" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <button type="button" class="btn-icon danger" title="Hapus"
                                        data-bs-toggle="modal" data-bs-target="#hapusModal"
                                        data-action="{{ route('pembayaran.destroy', $b) }}"
                                        data-nama="Pembayaran {{ $b->no_kwitansi }}" data-count="0">
                                    <i class="bi bi-trash"></i>
                                </button>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center py-5" style="color:rgba(234,240,247,.4);">
                            <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                            {{ $search ? 'Tidak ada pembayaran yang cocok.' : 'Belum ada pembayaran. Klik Input Pembayaran untuk memulai.' }}
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($pembayaran->hasPages())
        <div class="d-flex justify-content-between align-items-center mt-3 flex-wrap gap-2">
            <small style="color:rgba(234,240,247,.5);">
                Menampilkan {{ $pembayaran->firstItem() }}–{{ $pembayaran->lastItem() }}
                dari {{ $pembayaran->total() }} pembayaran
            </small>
            {{ $pembayaran->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>

@include('partials._hapus-modal', ['judul' => 'Hapus Pembayaran', 'entitas' => 'pembayaran'])
@endsection

@push('scripts')
@include('partials._hapus-script')
@endpush
