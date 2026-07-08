@extends('layouts.app')

@section('title', 'Data Kelas')
@section('subtitle', 'Kelola data kelas SMA Berdikari School')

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

    .tingkat-badge{
        width:44px; height:44px; border-radius:12px;
        background:rgba(184,154,96,.18); color:var(--gold-lt);
        display:flex; align-items:center; justify-content:center;
        font-weight:800; font-size:1rem;
    }
    .count-badge{
        font-size:.72rem; font-weight:700; padding:4px 12px; border-radius:999px;
        background:rgba(90,160,255,.15); color:#7db4ff;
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

{{-- ===== Toolbar ===== --}}
<div class="glass toolbar mb-3">
    <form method="GET" action="{{ route('kelas.index') }}" class="row g-2 align-items-center">
        <div class="col-md-6">
            <div class="position-relative">
                <i class="bi bi-search position-absolute" style="left:14px; top:11px; color:rgba(234,240,247,.4);"></i>
                <input type="text" name="q" value="{{ $search }}"
                       class="form-control form-glass ps-5" placeholder="Cari nama kelas, wali, atau tingkat...">
            </div>
        </div>
        <div class="col-md-6 d-flex gap-2 justify-content-md-end">
            <button type="submit" class="btn btn-gold">
                <i class="bi bi-search me-1"></i>Cari
            </button>
            <a href="{{ route('kelas.create') }}" class="btn btn-gold">
                <i class="bi bi-plus-lg me-1"></i>Tambah Kelas
            </a>
        </div>
    </form>
</div>

{{-- ===== Tabel ===== --}}
<div class="glass" style="padding:22px;">
    <div class="table-responsive">
        <table class="table table-glass align-middle mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Tingkat</th>
                    <th>Nama Kelas</th>
                    <th>Wali Kelas</th>
                    <th class="text-center">Jumlah Siswa</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kelas as $i => $k)
                    <tr>
                        <td>{{ $kelas->firstItem() + $i }}</td>
                        <td><div class="tingkat-badge">{{ $k->tingkat }}</div></td>
                        <td class="fw-semibold">{{ $k->nama_kelas }}</td>
                        <td>{{ $k->wali_kelas ?? '—' }}</td>
                        <td class="text-center">
                            <span class="count-badge {{ $k->siswa_count == 0 ? 'zero' : '' }}">
                                <i class="bi bi-people-fill me-1"></i>{{ $k->siswa_count }}
                            </span>
                        </td>
                        <td class="text-end">
                            <a href="{{ route('kelas.edit', $k) }}" class="btn-icon" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <button type="button" class="btn-icon danger"
                                    title="Hapus"
                                    data-bs-toggle="modal"
                                    data-bs-target="#hapusModal"
                                    data-action="{{ route('kelas.destroy', $k) }}"
                                    data-nama="{{ $k->nama_kelas }}"
                                    data-count="{{ $k->siswa_count }}">
                                <i class="bi bi-trash"></i>
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5" style="color:rgba(234,240,247,.4);">
                            <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                            {{ $search ? 'Tidak ada kelas yang cocok dengan pencarian.' : 'Belum ada data kelas.' }}
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($kelas->hasPages())
        <div class="d-flex justify-content-between align-items-center mt-3 flex-wrap gap-2">
            <small style="color:rgba(234,240,247,.5);">
                Menampilkan {{ $kelas->firstItem() }}–{{ $kelas->lastItem() }}
                dari {{ $kelas->total() }} kelas
            </small>
            {{ $kelas->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>

{{-- ===== Modal Konfirmasi Hapus ===== --}}
<div class="modal fade" id="hapusModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content glass" style="background:var(--navy-panel);">
            <div class="modal-header border-0">
                <h5 class="modal-title text-light"><i class="bi bi-exclamation-triangle text-warning me-2"></i>Konfirmasi Hapus</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-light" id="hapusBody">
                Yakin ingin menghapus kelas <b id="hapusNama"></b>?
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-outline-light rounded-pill" data-bs-dismiss="modal">Batal</button>
                <form id="hapusForm" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger rounded-pill" id="hapusBtn">
                        <i class="bi bi-trash me-1"></i>Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    const hapusModal = document.getElementById('hapusModal');
    hapusModal.addEventListener('show.bs.modal', (e) => {
        const btn   = e.relatedTarget;
        const nama  = btn.getAttribute('data-nama');
        const count = parseInt(btn.getAttribute('data-count'));

        document.getElementById('hapusForm').action = btn.getAttribute('data-action');
        document.getElementById('hapusNama').textContent = nama;

        const body = document.getElementById('hapusBody');
        const hapusBtn = document.getElementById('hapusBtn');

        // Peringatan bila kelas masih punya siswa
        if (count > 0) {
            body.innerHTML = `Kelas <b>${nama}</b> masih memiliki <b>${count} siswa</b>. ` +
                `Kelas tidak dapat dihapus sebelum siswa dipindahkan.`;
            hapusBtn.style.display = 'none';
        } else {
            body.innerHTML = `Yakin ingin menghapus kelas <b>${nama}</b>? Tindakan ini tidak dapat dibatalkan.`;
            hapusBtn.style.display = 'inline-block';
        }
    });
</script>
@endpush
