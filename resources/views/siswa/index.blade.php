@extends('layouts.app')

@section('title', 'Data Siswa')
@section('subtitle', 'Kelola data siswa SMA Berdikari School')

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

    .avatar-sm{
        width:38px; height:38px; border-radius:50%; object-fit:cover;
        background:linear-gradient(135deg,var(--gold-lt),var(--gold-dk));
        display:flex; align-items:center; justify-content:center;
        font-weight:800; color:#1a1205; font-size:.85rem;
    }
    .badge-soft{ font-size:.68rem; font-weight:700; padding:4px 10px; border-radius:999px; }
    .badge-aktif{ background:rgba(52,199,120,.15); color:#5fd99a; }
    .badge-lulus{ background:rgba(90,160,255,.15); color:#7db4ff; }
    .badge-pindah{ background:rgba(255,193,7,.15); color:#ffd873; }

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

{{-- ===== Toolbar: search + filter + tombol tambah ===== --}}
<div class="glass toolbar mb-3">
    <form method="GET" action="{{ route('siswa.index') }}" class="row g-2 align-items-center">
        <div class="col-md-4">
            <div class="position-relative">
                <i class="bi bi-search position-absolute" style="left:14px; top:11px; color:rgba(234,240,247,.4);"></i>
                <input type="text" name="q" value="{{ $search }}"
                       class="form-control form-glass ps-5" placeholder="Cari nama atau NIS...">
            </div>
        </div>
        <div class="col-md-3">
            <select name="kelas_id" class="form-select form-glass">
                <option value="">Semua Kelas</option>
                @foreach($daftarKelas as $k)
                    <option value="{{ $k->id }}" @selected(request('kelas_id') == $k->id)>
                        {{ $k->nama_kelas }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <select name="status" class="form-select form-glass">
                <option value="">Semua Status</option>
                <option value="aktif"  @selected(request('status')=='aktif')>Aktif</option>
                <option value="lulus"  @selected(request('status')=='lulus')>Lulus</option>
                <option value="pindah" @selected(request('status')=='pindah')>Pindah</option>
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-gold flex-grow-1">
                <i class="bi bi-funnel me-1"></i>Filter
            </button>
            <a href="{{ route('siswa.create') }}" class="btn btn-gold flex-grow-1">
                <i class="bi bi-plus-lg me-1"></i>Tambah
            </a>
        </div>
    </form>
</div>

{{-- ===== Tabel ===== --}}
<div class="glass chart-card" style="padding:22px;">
    <div class="table-responsive">
        <table class="table table-glass align-middle mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Siswa</th>
                    <th>NIS</th>
                    <th>Kelas</th>
                    <th>Tahun Ajaran</th>
                    <th>Orang Tua</th>
                    <th class="text-center">Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($siswa as $i => $s)
                    <tr>
                        <td>{{ $siswa->firstItem() + $i }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                @if($s->foto)
                                    <img src="{{ asset('storage/'.$s->foto) }}" class="avatar-sm" alt="">
                                @else
                                    <span class="avatar-sm">{{ strtoupper(mb_substr($s->nama,0,1)) }}</span>
                                @endif
                                <span class="fw-semibold">{{ $s->nama }}</span>
                            </div>
                        </td>
                        <td>{{ $s->nis }}</td>
                        <td>{{ $s->kelas->nama_kelas ?? '—' }}</td>
                        <td>{{ $s->tahunAjaran->nama ?? '—' }}</td>
                        <td>
                            {{ $s->nama_ortu ?? '—' }}
                            @if($s->no_telp_ortu)
                                <div class="small" style="color:rgba(234,240,247,.45);">
                                    <i class="bi bi-telephone me-1"></i>{{ $s->no_telp_ortu }}
                                </div>
                            @endif
                        </td>
                        <td class="text-center">
                            @php
                                $map = [
                                    'aktif'  => ['badge-aktif','Aktif'],
                                    'lulus'  => ['badge-lulus','Lulus'],
                                    'pindah' => ['badge-pindah','Pindah'],
                                ];
                                [$cls,$txt] = $map[$s->status] ?? ['badge-aktif', ucfirst($s->status)];
                            @endphp
                            <span class="badge-soft {{ $cls }}">{{ $txt }}</span>
                        </td>
                        <td class="text-end">
                            {{-- Tombol Edit & Hapus dikunci hanya untuk Admin --}}
                            @if(auth()->user()->isAdmin())
                                <a href="{{ route('siswa.edit', $s) }}" class="btn-icon" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <button type="button" class="btn-icon danger"
                                        title="Hapus"
                                        data-bs-toggle="modal"
                                        data-bs-target="#hapusModal"
                                        data-action="{{ route('siswa.destroy', $s) }}"
                                        data-nama="{{ $s->nama }}">
                                    <i class="bi bi-trash"></i>
                                </button>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-5" style="color:rgba(234,240,247,.4);">
                            <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                            {{ $search ? 'Tidak ada siswa yang cocok dengan pencarian.' : 'Belum ada data siswa.' }}
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- ===== Pagination ===== --}}
    @if($siswa->hasPages())
        <div class="d-flex justify-content-between align-items-center mt-3 flex-wrap gap-2">
            <small style="color:rgba(234,240,247,.5);">
                Menampilkan {{ $siswa->firstItem() }}–{{ $siswa->lastItem() }}
                dari {{ $siswa->total() }} siswa
            </small>
            {{ $siswa->links('pagination::bootstrap-5') }}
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
            <div class="modal-body text-light">
                Yakin ingin menghapus data siswa <b id="hapusNama"></b>?
                Tindakan ini tidak dapat dibatalkan.
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-outline-light rounded-pill" data-bs-dismiss="modal">Batal</button>
                <form id="hapusForm" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger rounded-pill">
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
        const btn = e.relatedTarget;
        document.getElementById('hapusForm').action = btn.getAttribute('data-action');
        document.getElementById('hapusNama').textContent = btn.getAttribute('data-nama');
    });
</script>
@endpush
