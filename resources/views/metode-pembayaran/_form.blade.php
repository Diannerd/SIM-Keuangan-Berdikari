@if($errors->any())
    <div class="alert alert-danger glass border-0 text-light">
        <i class="bi bi-exclamation-triangle me-2"></i>Periksa kembali isian berikut:
        <ul class="mb-0 mt-1">
            @foreach($errors->all() as $err) <li>{{ $err }}</li> @endforeach
        </ul>
    </div>
@endif

<div class="row g-3">
    <div class="col-12">
        <label class="form-label req">Nama Metode</label>
        <input type="text" name="nama" class="form-control form-glass"
               value="{{ old('nama', $metode->nama ?? '') }}"
               placeholder="Contoh: Tunai, Transfer Bank, QRIS">
    </div>
    <div class="col-md-6">
        <label class="form-label req">Kategori</label>
        <select name="kategori" class="form-select form-glass">
            @php $kt = old('kategori', $metode->kategori ?? 'Bank Transfer'); @endphp
            @foreach(['Bank Transfer','Direct Debit','E-Wallet','QRIS','Retail Outlet','PayLater','Credit Card','Lainnya'] as $k)
                <option value="{{ $k }}" @selected($kt==$k)>{{ $k }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-6">
        <label class="form-label">Nama File Logo</label>
        <input type="text" name="logo" class="form-control form-glass"
               value="{{ old('logo', $metode->logo ?? '') }}"
               placeholder="Contoh: bca.png (opsional)">
        <small style="color:rgba(234,240,247,.4);">File harus ada di public/images/payments/</small>
    </div>
    <div class="col-12">
        <label class="form-label">Keterangan</label>
        <textarea name="keterangan" rows="2" class="form-control form-glass"
                  placeholder="Detail metode (nomor rekening, dll)">{{ old('keterangan', $metode->keterangan ?? '') }}</textarea>
    </div>
</div>
