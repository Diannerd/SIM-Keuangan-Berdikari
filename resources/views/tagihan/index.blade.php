@extends('layouts.app')

@section('title', 'Kelola Tagihan')
@section('subtitle', 'Daftar tagihan SPP & pembayaran lainnya')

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
    .badge-terlambat{ background:rgba(255,99,99,.15); color:#ff8585; }
    .badge-belum{ background:rgba(255,193,7,.15); color:#ffd873; }
    .badge-lunas{ background:rgba(52,199,120,.15); color:#5fd99a; }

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

{{-- ===== Toolbar: Filter lengkap ===== --}}
<div class="glass toolbar mb-3">
    <form method="GET" action="{{ route('tagihan.index') }}" class="row g-2 align-items-end">
        <div class="col-lg-3 col-md-6">
            <input type="text" name="q" value="{{ $search }}" class="form-control form-glass"
                   placeholder="Cari nama siswa, NIS, atau jenis...">
        </div>
        <div class="col-lg-2 col-md-4">
            <select name="kelas_id" class="form-select form-glass">
                <option value="">Semua Kelas</option>
                @foreach($daftarKelas as $k)
                    <option value="{{ $k->id }}" @selected(request('kelas_id') == $k->id)>{{ $k->nama_kelas }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-lg-2 col-md-4">
            <select name="jenis_id" class="form-select form-glass">
                <option value="">Semua Jenis</option>
                @foreach($daftarJenis as $j)
                    <option value="{{ $j->id }}" @selected(request('jenis_id') == $j->id)>{{ $j->nama }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-lg-2 col-md-3">
            <select name="status" class="form-select form-glass">
                <option value="">Semua Status</option>
                <option value="belum_lunas" @selected(request('status')=='belum_lunas')>Belum Lunas</option>
                <option value="lunas" @selected(request('status')=='lunas')>Lunas</option>
            </select>
        </div>
        <div class="col-lg-3 col-md-5 d-flex gap-2">
            <input type="month" name="periode" value="{{ request('periode') }}" class="form-control form-glass">
            <button type="submit" class="btn btn-gold"><i class="bi bi-funnel me-1"></i>Filter</button>
        </div>
    </form>
    <div class="d-flex gap-2 mt-2">
        <a href="{{ route('tagihan.create') }}" class="btn btn-gold">
            <i class="bi bi-plus-lg me-1"></i>Tambah Tagihan
        </a>
        <a href="{{ route('tagihan.generate') }}" class="btn btn-gold">
            <i class="bi bi-lightning-charge-fill me-1"></i>Generate Massal
        </a>
    </div>
</div>

{{-- ===== Tabel ===== --}}
<div class="glass" style="padding:22px;">
    <div class="table-responsive">
        <table class="table table-glass align-middle mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Siswa</th>
                    <th>Jenis</th>
                    <th>Periode</th>
                    <th class="text-end">Nominal</th>
                    <th>Jatuh Tempo</th>
                    <th class="text-center">Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tagihan as $i => $t)
                    @php
                        $terlambat = $t->status === 'belum_lunas' && $t->jatuh_tempo && $t->jatuh_tempo->isPast();
                        $statusClass = $t->status === 'lunas' ? 'badge-lunas'
                            : ($terlambat ? 'badge-terlambat' : 'badge-belum');
                        $statusLabel = $terlambat ? 'Terlambat'
                            : ($t->status === 'lunas' ? 'Lunas' : 'Belum');
                    @endphp
                    <tr>
                        <td>{{ $tagihan->firstItem() + $i }}</td>
                        <td>
                            <div class="fw-semibold">{{ $t->siswa->nama ?? '—' }}</div>
                            <small style="color:rgba(234,240,247,.45);">{{ $t->siswa->nis ?? '' }}
                                · {{ $t->siswa->kelas->nama_kelas ?? '' }}</small>
                        </td>
                        <td>{{ $t->jenisPembayaran->nama ?? '—' }}</td>
                        <td>{{ \Carbon\Carbon::createFromFormat('Y-m', $t->periode_bulan)?->translatedFormat('M Y') }}</td>
                        <td class="text-end fw-semibold">Rp {{ number_format($t->nominal, 0, ',', '.') }}</td>
                        <td>
                            <span @if($terlambat) class="text-danger" @endif>
                                {{ optional($t->jatuh_tempo)->translatedFormat('d M Y') }}
                            </span>
                        </td>
                        <td class="text-center">
                            <span class="badge-soft {{ $statusClass }}">{{ $statusLabel }}</span>
                        </td>
                        <td class="text-end">
                            {{-- Tombol Edit & Hapus dikunci hanya untuk Admin --}}
                            @if(auth()->user()->isAdmin())
                                <a href="{{ route('tagihan.edit', $t) }}" class="btn-icon" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                @if($t->status !== 'lunas')
                                    <button type="button" class="btn-icon danger" title="Hapus"
                                            data-bs-toggle="modal" data-bs-target="#hapusModal"
                                            data-action="{{ route('tagihan.destroy', $t) }}"
                                            data-nama="Tagihan {{ $t->siswa->nama ?? '' }} — {{ $t->jenisPembayaran->nama ?? '' }}"
                                            data-count="0">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                @endif
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-5" style="color:rgba(234,240,247,.4);">
                            <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                            {{ $search || request('kelas_id') || request('status') ? 'Tidak ada tagihan yang cocok dengan filter.' : 'Belum ada data tagihan. Klik Generate Massal untuk memulai.' }}
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($tagihan->hasPages())
        <div class="d-flex justify-content-between align-items-center mt-3 flex-wrap gap-2">
            <small style="color:rgba(234,240,247,.5);">
                Menampilkan {{ $tagihan->firstItem() }}–{{ $tagihan->lastItem() }} dari {{ $tagihan->total() }} tagihan
            </small>
            {{ $tagihan->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>

@include('partials._hapus-modal', ['judul' => 'Hapus Tagihan', 'entitas' => 'tagihan'])
@endsection

@push('scripts')
@include('partials._hapus-script')
@endpush
