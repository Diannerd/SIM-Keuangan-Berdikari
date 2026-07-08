@if($errors->any())
    <div class="alert alert-danger glass border-0 text-light">
        <i class="bi bi-exclamation-triangle me-2"></i>Periksa kembali isian berikut:
        <ul class="mb-0 mt-1">
            @foreach($errors->all() as $err) <li>{{ $err }}</li> @endforeach
        </ul>
    </div>
@endif

<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label req">Siswa</label>
        <select name="siswa_id" class="form-select form-glass">
            <option value="">— Pilih Siswa —</option>
            @foreach($daftarSiswa as $s)
                <option value="{{ $s->id }}" @selected(old('siswa_id', $tagihan->siswa_id ?? '') == $s->id)>
                    {{ $s->nis }} — {{ $s->nama }} ({{ $s->kelas->nama_kelas ?? '' }})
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
                    @selected(old('jenis_pembayaran_id', $tagihan->jenis_pembayaran_id ?? '') == $j->id)>
                    {{ $j->nama }} ({{ $j->tipe }})
                </option>
            @endforeach
        </select>
    </div>
    <div class="col-md-4">
        <label class="form-label req">Tahun Ajaran</label>
        <select name="tahun_ajaran_id" class="form-select form-glass">
            <option value="">— Pilih —</option>
            @foreach($daftarTahunAjaran as $ta)
                <option value="{{ $ta->id }}" @selected(old('tahun_ajaran_id', $tagihan->tahun_ajaran_id ?? '') == $ta->id)>
                    {{ $ta->nama }} @if($ta->status_aktif)(Aktif)@endif
                </option>
            @endforeach
        </select>
    </div>
    <div class="col-md-4">
        <label class="form-label req">Periode Bulan</label>
        <input type="month" name="periode_bulan" class="form-control form-glass"
               value="{{ old('periode_bulan', $tagihan->periode_bulan ?? now()->format('Y-m')) }}">
    </div>
    <div class="col-md-4">
        <label class="form-label req">Nominal (Rp)</label>
        <input type="number" name="nominal" class="form-control form-glass"
               value="{{ old('nominal', $tagihan->nominal ?? 0) }}" min="0" step="1000" id="nominalField">
    </div>
    <div class="col-md-4">
        <label class="form-label req">Jatuh Tempo</label>
        <input type="date" name="jatuh_tempo" class="form-control form-glass"
               value="{{ old('jatuh_tempo', isset($tagihan) ? optional($tagihan->jatuh_tempo)->format('Y-m-d') : now()->addDays(10)->format('Y-m-d')) }}">
    </div>
    <div class="col-md-4">
        <label class="form-label req">Status</label>
        <select name="status" class="form-select form-glass">
            @php $st = old('status', $tagihan->status ?? 'belum_lunas'); @endphp
            <option value="belum_lunas" @selected($st=='belum_lunas')>Belum Lunas</option>
            <option value="lunas" @selected($st=='lunas')>Lunas</option>
        </select>
    </div>
</div>

@push('scripts')
<script>
    // Auto-fill nominal saat jenis pembayaran dipilih
    document.getElementById('jenisBayar')?.addEventListener('change', function () {
        const nominal = this.selectedOptions[0]?.getAttribute('data-nominal');
        if (nominal && document.getElementById('nominalField').value == '0') {
            document.getElementById('nominalField').value = nominal;
        }
    });
</script>
@endpush
