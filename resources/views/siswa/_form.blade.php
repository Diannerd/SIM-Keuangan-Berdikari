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
    <div class="col-md-6">
        <label class="form-label req">NIS</label>
        <input type="text" name="nis" class="form-control form-glass"
               value="{{ old('nis', $siswa->nis ?? '') }}" placeholder="Contoh: 2026001">
    </div>
    <div class="col-md-6">
        <label class="form-label req">Nama Lengkap</label>
        <input type="text" name="nama" class="form-control form-glass"
               value="{{ old('nama', $siswa->nama ?? '') }}" placeholder="Nama siswa">
    </div>

    <div class="col-md-6">
        <label class="form-label req">Kelas</label>
        <select name="kelas_id" class="form-select form-glass">
            <option value="">— Pilih Kelas —</option>
            @foreach($daftarKelas as $k)
                <option value="{{ $k->id }}" @selected(old('kelas_id', $siswa->kelas_id ?? '') == $k->id)>
                    {{ $k->nama_kelas }} (Tingkat {{ $k->tingkat }})
                </option>
            @endforeach
        </select>
    </div>
    <div class="col-md-6">
        <label class="form-label req">Tahun Ajaran</label>
        <select name="tahun_ajaran_id" class="form-select form-glass">
            <option value="">— Pilih Tahun Ajaran —</option>
            @foreach($daftarTahunAjaran as $ta)
                <option value="{{ $ta->id }}" @selected(old('tahun_ajaran_id', $siswa->tahun_ajaran_id ?? '') == $ta->id)>
                    {{ $ta->nama }} @if($ta->status_aktif) (Aktif) @endif
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-6">
        <label class="form-label">Nama Orang Tua / Wali</label>
        <input type="text" name="nama_ortu" class="form-control form-glass"
               value="{{ old('nama_ortu', $siswa->nama_ortu ?? '') }}" placeholder="Nama orang tua">
    </div>
    <div class="col-md-6">
        <label class="form-label">No. Telepon Orang Tua</label>
        <input type="text" name="no_telp_ortu" class="form-control form-glass"
               value="{{ old('no_telp_ortu', $siswa->no_telp_ortu ?? '') }}" placeholder="08xxxxxxxxxx">
    </div>

    <div class="col-md-8">
        <label class="form-label">Alamat</label>
        <textarea name="alamat" rows="2" class="form-control form-glass"
                  placeholder="Alamat lengkap">{{ old('alamat', $siswa->alamat ?? '') }}</textarea>
    </div>
    <div class="col-md-4">
        <label class="form-label req">Status</label>
        <select name="status" class="form-select form-glass">
            @php $st = old('status', $siswa->status ?? 'aktif'); @endphp
            <option value="aktif"  @selected($st=='aktif')>Aktif</option>
            <option value="lulus"  @selected($st=='lulus')>Lulus</option>
            <option value="pindah" @selected($st=='pindah')>Pindah</option>
        </select>
    </div>

    <div class="col-md-6">
        <label class="form-label">Foto Siswa</label>
        <input type="file" name="foto" class="form-control form-glass" accept="image/*">
        <small style="color:rgba(234,240,247,.4);">Format JPG/PNG, maks 2 MB.</small>
        @if(!empty($siswa?->foto))
            <div class="mt-2 d-flex align-items-center gap-2">
                <img src="{{ asset('storage/'.$siswa->foto) }}"
                     style="width:52px;height:52px;border-radius:10px;object-fit:cover;">
                <small style="color:rgba(234,240,247,.5);">Foto saat ini — unggah baru untuk mengganti.</small>
            </div>
        @endif
    </div>
</div>
