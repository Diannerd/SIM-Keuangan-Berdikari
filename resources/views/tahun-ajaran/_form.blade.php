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
        <label class="form-label req">Nama Tahun Ajaran</label>
        <input type="text" name="nama" class="form-control form-glass"
               value="{{ old('nama', $ta->nama ?? '') }}" placeholder="Contoh: 2026/2027">
    </div>
    <div class="col-md-6">
        <label class="form-label req">Tanggal Mulai</label>
        <input type="date" name="tanggal_mulai" class="form-control form-glass"
               value="{{ old('tanggal_mulai', isset($ta) ? optional($ta->tanggal_mulai)->format('Y-m-d') : '') }}">
    </div>
    <div class="col-md-6">
        <label class="form-label req">Tanggal Selesai</label>
        <input type="date" name="tanggal_selesai" class="form-control form-glass"
               value="{{ old('tanggal_selesai', isset($ta) ? optional($ta->tanggal_selesai)->format('Y-m-d') : '') }}">
    </div>
    <div class="col-12">
        <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" role="switch"
                   id="status_aktif" name="status_aktif" value="1"
                   @checked(old('status_aktif', $ta->status_aktif ?? false))>
            <label class="form-check-label" for="status_aktif" style="color:rgba(234,240,247,.8);">
                Jadikan tahun ajaran aktif
            </label>
        </div>
        <small style="color:rgba(234,240,247,.4);">
            Hanya boleh ada satu tahun ajaran aktif. Mengaktifkan ini otomatis menonaktifkan yang lain.
        </small>
    </div>
</div>
