@extends('layouts.app')

@section('title', 'Tahun Ajaran')
@section('subtitle', 'Kelola periode tahun ajaran sekolah')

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

    .badge-soft{ font-size:.68rem; font-weight:700; padding:4px 10px; border-radius:999px; }
    .badge-aktif{ background:rgba(52,199,120,.15); color:#5fd99a; }
    .badge-nonaktif{ background:rgba(234,240,247,.08); color:rgba(234,240,247,.45); }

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
    <form method="GET" action="{{ route('tahun-ajaran.index') }}" class="row g-2 align-items-center">
        <div class="col-md-6">
            <div class="position-relative">
                <i class="bi bi-search position-absolute" style="left:14px; top:11px; color:rgba(234,240,247,.4);"></i>
                <input type="text" name="q" value="{{ $search }}"
                       class="form-control form-glass ps-5" placeholder="Cari tahun ajaran... (contoh: 2026)">
            </div>
        </div>
        <div class="col-md-6 d-flex gap-2 justify-content-md-end">
            <button type="submit" class="btn btn-gold"><i class="bi bi-search me-1"></i>Cari</button>
            <a href="{{ route('tahun-ajaran.create') }}" class="btn btn-gold">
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
                    <th>Periode</th>
                    <th class="text-center">Jumlah Siswa</th>
                    <th class="text-center">Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tahunAjaran as $i => $ta)
                    <tr>
                        <td>{{ $tahunAjaran->firstItem() + $i }}</td>
                        <td class="fw-semibold">{{ $ta->nama }}</td>
                        <td style="color:rgba(234,240,247,.7);">
                            {{ optional($ta->tanggal_mulai)->translatedFormat('d M Y') }}
                            &ndash;
                            {{ optional($ta->tanggal_selesai)->translatedFormat('d M Y') }}
                        </td>
                        <td class="text-center">{{ $ta->siswa_count }}</td>
                        <td class="text-center">
                            @if($ta->status_aktif)
                                <span class="badge-soft badge-aktif"><i class="bi bi-check-circle me-1"></i>Aktif</span>
                            @else
                                <span class="badge-soft badge-nonaktif">Nonaktif</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <a href="{{ route('tahun-ajaran.edit', $ta) }}" class="btn-icon" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <button type="button" class="btn-icon danger" title="Hapus"
                                    data-bs-toggle="modal" data-bs-target="#hapusModal"
                                    data-action="{{ route('tahun-ajaran.destroy', $ta) }}"
                                    data-nama="{{ $ta->nama }}" data-count="{{ $ta->siswa_count }}">
                                <i class="bi bi-trash"></i>
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5" style="color:rgba(234,240,247,.4);">
                            <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                            {{ $search ? 'Tidak ada data yang cocok.' : 'Belum ada tahun ajaran.' }}
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($tahunAjaran->hasPages())
        <div class="d-flex justify-content-between align-items-center mt-3 flex-wrap gap-2">
            <small style="color:rgba(234,240,247,.5);">
                Menampilkan {{ $tahunAjaran->firstItem() }}–{{ $tahunAjaran->lastItem() }} dari {{ $tahunAjaran->total() }} data
            </small>
            {{ $tahunAjaran->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>

@include('partials._hapus-modal', ['judul' => 'Hapus Tahun Ajaran', 'entitas' => 'tahun ajaran'])
@endsection

@push('scripts')
@include('partials._hapus-script')
@endpush
