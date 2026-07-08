@extends('layouts.app')

@section('title', 'Metode Pembayaran')
@section('subtitle', 'Kelola metode pembayaran (Tunai, Transfer, QRIS)')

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

    .table-glass{ color:#EAF0F7; }
    .table-glass thead th{
        color:rgba(234,240,247,.55); font-size:.72rem; text-transform:uppercase;
        letter-spacing:.6px; border-color:rgba(255,255,255,.08); font-weight:700;
    }
    .table-glass tbody td{ border-color:rgba(255,255,255,.06); font-size:.88rem; vertical-align:middle; }
    .table-glass tbody tr:hover{ background:rgba(255,255,255,.03); }

    .count-badge{
        font-size:.72rem; font-weight:700; padding:4px 12px; border-radius:999px;
        background:rgba(52,199,120,.15); color:#5fd99a;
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
    <form method="GET" action="{{ route('metode-pembayaran.index') }}" class="row g-2 align-items-center">
        <div class="col-md-6">
            <div class="position-relative">
                <i class="bi bi-search position-absolute" style="left:14px; top:11px; color:rgba(234,240,247,.4);"></i>
                <input type="text" name="q" value="{{ $search }}"
                       class="form-control form-glass ps-5" placeholder="Cari metode pembayaran...">
            </div>
        </div>
        <div class="col-md-6 d-flex gap-2 justify-content-md-end">
            <button type="submit" class="btn btn-gold"><i class="bi bi-search me-1"></i>Cari</button>
            <a href="{{ route('metode-pembayaran.create') }}" class="btn btn-gold">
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
                    <th>Nama Metode</th>
                    <th>Keterangan</th>
                    <th class="text-center">Dipakai</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($metode as $i => $m)
                    <tr>
                        <td>{{ $metode->firstItem() + $i }}</td>
                        <td class="fw-semibold">{{ $m->nama }}</td>
                        <td style="color:rgba(234,240,247,.65);">{{ $m->keterangan ?? '—' }}</td>
                        <td class="text-center">
                            <span class="count-badge {{ $m->pembayaran_count == 0 ? 'zero' : '' }}">
                                <i class="bi bi-cash-coin me-1"></i>{{ $m->pembayaran_count }}
                            </span>
                        </td>
                        <td class="text-end">
                            <a href="{{ route('metode-pembayaran.edit', $m) }}" class="btn-icon" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <button type="button" class="btn-icon danger" title="Hapus"
                                    data-bs-toggle="modal" data-bs-target="#hapusModal"
                                    data-action="{{ route('metode-pembayaran.destroy', $m) }}"
                                    data-nama="{{ $m->nama }}" data-count="{{ $m->pembayaran_count }}">
                                <i class="bi bi-trash"></i>
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-5" style="color:rgba(234,240,247,.4);">
                            <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                            {{ $search ? 'Tidak ada data yang cocok.' : 'Belum ada metode pembayaran.' }}
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($metode->hasPages())
        <div class="d-flex justify-content-between align-items-center mt-3 flex-wrap gap-2">
            <small style="color:rgba(234,240,247,.5);">
                Menampilkan {{ $metode->firstItem() }}–{{ $metode->lastItem() }} dari {{ $metode->total() }} data
            </small>
            {{ $metode->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>

@include('partials._hapus-modal', ['judul' => 'Hapus Metode Pembayaran', 'entitas' => 'metode pembayaran'])
@endsection

@push('scripts')
@include('partials._hapus-script')
@endpush
