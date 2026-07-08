@if($errors->any())
    <div class="alert alert-danger glass border-0 text-light">
        <i class="bi bi-exclamation-triangle me-2"></i>Periksa kembali isian berikut:
        <ul class="mb-0 mt-1">
            @foreach($errors->all() as $err) <li>{{ $err }}</li> @endforeach
        </ul>
    </div>
@endif

<div class="row g-3">
    <div class="col-md-8">
        <label class="form-label req">Nama Jenis Pembayaran</label>
        <input type="text" name="nama" class="form-control form-glass"
               value="{{ old('nama', $jenis->nama ?? '') }}"
               placeholder="Contoh: SPP, Uang Gedung, Seragam">
    </div>
    <div class="col-md-4">
        <label class="form-label req">Tipe</label>
        <select name="tipe" class="form-select form-glass">
            @php $tp = old('tipe', $jenis->tipe ?? 'wajib'); @endphp
            <option value="wajib"    @selected($tp=='wajib')>Wajib</option>
            <option value="opsional" @selected($tp=='opsional')>Opsional</option>
        </select>
    </div>
    <div class="col-md-6">
        <label class="form-label req">Nominal Default</label>
        <div class="input-group">
            <span class="input-group-text form-glass border-end-0">Rp</span>
            <input type="number" name="nominal_default" class="form-control form-glass"
                   value="{{ old('nominal_default', $jenis->nominal_default ?? 0) }}"
                   min="0" step="1000" placeholder="0">
        </div>
        <small style="color:rgba(234,240,247,.4);">Nominal awal yang akan diusulkan saat membuat tagihan.</small>
    </div>
    <div class="col-12">
        <label class="form-label">Keterangan</label>
        <textarea name="keterangan" rows="2" class="form-control form-glass"
                  placeholder="Keterangan tambahan (opsional)">{{ old('keterangan', $jenis->keterangan ?? '') }}</textarea>
    </div>
</div>
