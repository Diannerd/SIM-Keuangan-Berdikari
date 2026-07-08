@if($errors->any())
    <div class="alert alert-danger glass border-0 text-light">
        <i class="bi bi-exclamation-triangle me-2"></i>Periksa kembali isian berikut:
        <ul class="mb-0 mt-1">
            @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="row g-3">
    <div class="col-md-4">
        <label class="form-label req">Tingkat</label>
        <select name="tingkat" class="form-select form-glass">
            @php $tk = old('tingkat', $kelas->tingkat ?? ''); @endphp
            <option value="">— Pilih —</option>
            <option value="10" @selected($tk==10)>10 (X)</option>
            <option value="11" @selected($tk==11)>11 (XI)</option>
            <option value="12" @selected($tk==12)>12 (XII)</option>
        </select>
    </div>
    <div class="col-md-8">
        <label class="form-label req">Nama Kelas</label>
        <input type="text" name="nama_kelas" class="form-control form-glass"
               value="{{ old('nama_kelas', $kelas->nama_kelas ?? '') }}"
               placeholder="Contoh: X-A, XI IPA 1, XII-MIPA-2">
    </div>
    <div class="col-12">
        <label class="form-label">Wali Kelas</label>
        <input type="text" name="wali_kelas" class="form-control form-glass"
               value="{{ old('wali_kelas', $kelas->wali_kelas ?? '') }}"
               placeholder="Nama wali kelas">
    </div>
</div>
