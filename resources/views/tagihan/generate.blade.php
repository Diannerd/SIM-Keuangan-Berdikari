@extends('layouts.app')
@section('title', 'Generate Tagihan Massal')
@section('subtitle', 'Buat tagihan untuk seluruh siswa dalam satu kelas sekaligus')

@push('styles')
<style>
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
    .form-label{ font-size:.82rem; font-weight:600; color:rgba(234,240,247,.75); margin-bottom:6px; }
    .req::after{ content:' *'; color:#ff8585; }
</style>
@endpush

@section('content')
<div class="glass" style="padding:28px; max-width:720px;">
    <div class="d-flex align-items-center gap-2 mb-4">
        <div class="ic-nav" style="width:40px;height:40px;border-radius:12px;background:rgba(184,154,96,.18);display:flex;align-items:center;justify-content:center;">
            <i class="bi bi-lightning-charge-fill" style="color:var(--gold-lt);"></i>
        </div>
        <div>
            <h5 class="text-light mb-0">Generate Tagihan Massal</h5>
            <small style="color:rgba(234,240,247,.5);">Tagihan akan dibuat untuk semua siswa aktif di kelas yang dipilih</small>
        </div>
    </div>

    @if($errors->any())
        <div class="alert alert-danger glass border-0 text-light">
            <i class="bi bi-exclamation-triangle me-2"></i>Periksa kembali isian berikut:
            <ul class="mb-0 mt-1">
                @foreach($errors->all() as $err) <li>{{ $err }}</li> @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('tagihan.store-massal') }}">
        @csrf
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label req">Kelas</label>
                <select name="kelas_id" class="form-select form-glass">
                    <option value="">— Pilih Kelas —</option>
                    @foreach($daftarKelas as $k)
                        <option value="{{ $k->id }}" @selected(old('kelas_id') == $k->id)>
                            {{ $k->nama_kelas }} (Tingkat {{ $k->tingkat }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label req">Jenis Pembayaran</label>
                <select name="jenis_pembayaran_id" class="form-select form-glass" id="jenisBayar">
                    <option value="">— Pilih Jenis —</option>
                    @foreach($daftarJenis as $j)
                        <option value="{{ $j->id }}" data-nominal="{{ $j->nominal_default }}"
                            @selected(old('jenis_pembayaran_id') == $j->id)>
                            {{ $j->nama }} (Rp {{ number_format($j->nominal_default, 0, ',', '.') }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label req">Tahun Ajaran</label>
                <select name="tahun_ajaran_id" class="form-select form-glass">
                    <option value="">— Pilih —</option>
                    @foreach($daftarTahunAjaran as $ta)
                        <option value="{{ $ta->id }}" @selected(old('tahun_ajaran_id') == $ta->id || $ta->status_aktif)>
                            {{ $ta->nama }} @if($ta->status_aktif)(Aktif)@endif
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label req">Periode Bulan</label>
                <input type="month" name="periode_bulan" class="form-control form-glass"
                       value="{{ old('periode_bulan', now()->format('Y-m')) }}">
            </div>
            <div class="col-md-6">
                <label class="form-label req">Nominal per Siswa (Rp)</label>
                <input type="number" name="nominal" class="form-control form-glass"
                       value="{{ old('nominal', 0) }}" min="0" step="1000" id="nominalField">
            </div>
            <div class="col-md-6">
                <label class="form-label req">Jatuh Tempo</label>
                <input type="date" name="jatuh_tempo" class="form-control form-glass"
                       value="{{ old('jatuh_tempo', now()->addDays(10)->format('Y-m-d')) }}">
            </div>
        </div>

        <div class="alert alert-info glass border-0 text-light mt-3">
            <i class="bi bi-info-circle me-2"></i>
            <b>Perhatian:</b> Sistem akan membuat tagihan untuk <b>setiap siswa berstatus aktif</b>
            di kelas yang dipilih. Siswa yang sudah memiliki tagihan serupa (jenis + periode yang sama) akan
            <b>dilewati</b> untuk menghindari duplikasi.
        </div>

        <div class="d-flex gap-2 justify-content-end mt-3 pt-3" style="border-top:1px solid rgba(255,255,255,.08);">
            <a href="{{ route('tagihan.index') }}" class="btn btn-outline-light rounded-pill px-4">Batal</a>
            <button type="submit" class="btn btn-gold px-4">
                <i class="bi bi-lightning-charge-fill me-1"></i>Generate Tagihan
            </button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    // Auto-fill nominal saat jenis pembayaran dipilih
    document.getElementById('jenisBayar')?.addEventListener('change', function () {
        const nominal = this.selectedOptions[0]?.getAttribute('data-nominal');
        if (nominal) {
            document.getElementById('nominalField').value = nominal;
        }
    });
</script>
@endpush
