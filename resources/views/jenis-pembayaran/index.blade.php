@extends('layouts.app')

@section('title', 'Jenis Pembayaran')
@section('subtitle', 'Kelola jenis pembayaran (SPP, uang gedung, seragam, dll)')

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
    .badge-wajib{ background:rgba(255,99,99,.15); color:#ff8585; }
    .badge-opsional{ background:rgba(90,160,255,.15); color:#7db4ff; }
    .count-badge{
        font-size:.72rem; font-weight:700; padding:4px 12px; border-radius:999px;
        background:rgba(184,154,96,.15); color:var(--gold-lt);
    }
    .count-badge.zero{ background:rgba(234,240,247,.08); color:rgba(234,240,247,.45); }

    .btn-icon{
        width:34px; height:34px; border-radius:10px; border:1px solid rgba(255,255,255,.12);
        background:rgba(255,255,255,.04); display:inline-flex; align-items:center;
        justify-content:center; color:#EAF0F7; transition:all .15s;
    }
    .btn-icon:hover{ background:rgba(255,255,255,.1); color:#fff; }
    .btn-icon.danger:hover{ background:rgba(255,99,99,.2); color:#ff8585; }
</style>
@endpush

@section('content')
<div class="glass toolbar mb-3">
    <form method="GET" action="{{ route('jenis-pembayaran.index') }}" class="row g-2 align-items-center">
        <div class="col-md-5">
            <div class="position-relative">
                <i class="bi bi-search position-absolute" style="left:14px; top:11px; color:rgba(234,240,247,.4);"></i>
                <input type="text" name="q" value="{{ $search }}"
                       class="form-control form-glass ps-5" placeholder="Cari jenis pembayaran...">
            </div>
        </div>
        <div class="col-md-3">
            <select name="tipe" class="form-select form-glass">
                <option value="">Semua Tipe</option>
                <option value="wajib"    @selected(request('tipe')=='wajib')>Wajib</option>
                <option value="opsional" @selected(request('tipe')=='opsional')>Opsional</option>
            </select>
        </div>
        <div class="col-md-4 d-flex gap-2 justify-content-md-end">
            <button type="submit" class="btn btn-gold"><i class="bi bi-funnel me-1"></i>Filter</button>
            <a href="{{ route('jenis-pembayaran.create') }}" class="btn btn-gold">
                <i class="bi bi-plus-lg me-1"></i>Tambah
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
                    <th>Nama</th>
                    <th>Tipe</th>
                    <th class="text-end">Nominal Default</th>
                    <th>Keterangan</th>
                    <th class="text-center">Dipakai</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($jenis as $i => $j)
                    <tr>
                        <td>{{ $jenis->firstItem() + $i }}</td>
                        <td class="fw-semibold">{{ $j->nama }}</td>
                        <td>
                            <span class="badge-soft {{ $j->tipe=='wajib' ? 'badge-wajib' : 'badge-opsional' }}">
                                {{ ucfirst($j->tipe) }}
                            </span>
                        </td>
                        <td class="text-end fw-semibold">Rp {{ number_format($j->nominal_default, 0, ',', '.') }}</td>
                        <td style="color:rgba(234,240,247,.65);">{{ $j->keterangan ?? '—' }}</td>
                        <td class="text-center">
                            <span class="count-badge {{ $j->tagihan_count == 0 ? 'zero' : '' }}">
                                <i class="bi bi-receipt me-1"></i>{{ $j->tagihan_count }}
                            </span>
                        </td>
                        <td class="text-end">
                            <a href="{{ route('jenis-pembayaran.edit', $j) }}" class="btn-icon" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <button type="button" class="btn-icon danger" title="Hapus"
                                    data-bs-toggle="modal" data-bs-target="#hapusModal"
                                    data-action="{{ route('jenis-pembayaran.destroy', $j) }}"
                                    data-nama="{{ $j->nama }}" data-count="{{ $j->tagihan_count }}">
                                <i class="bi bi-trash"></i>
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-5" style="color:rgba(234,240,247,.4);">
                            <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                            {{ $search ? 'Tidak ada data yang cocok.' : 'Belum ada jenis pembayaran.' }}
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($jenis->hasPages())
        <div class="d-flex justify-content-between align-items-center mt-3 flex-wrap gap-2">
            <small style="color:rgba(234,240,247,.5);">
                Menampilkan {{ $jenis->firstItem() }}–{{ $jenis->lastItem() }} dari {{ $jenis->total() }} data
            </small>
            {{ $jenis->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>

@include('partials._hapus-modal', ['judul' => 'Hapus Jenis Pembayaran', 'entitas' => 'jenis pembayaran'])
@endsection

@push('scripts')
@include('partials._hapus-script')
@endpush
