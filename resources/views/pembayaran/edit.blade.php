@extends('layouts.app')
@section('title', 'Edit Pembayaran')
@section('subtitle', 'Perbarui status atau metode pembayaran')

@push('styles') @include('partials._form-style') @endpush

@section('content')
<div class="glass" style="padding:28px; max-width:640px;">
    <div class="mb-3 p-3" style="background:rgba(184,154,96,.08); border-radius:12px;">
        <small style="color:rgba(234,240,247,.5);">No. Kwitansi</small>
        <div class="fw-bold text-light">{{ $pembayaran->no_kwitansi }}</div>
        <small style="color:rgba(234,240,247,.5);">
            {{ $pembayaran->siswa->nama }} · Rp {{ number_format($pembayaran->total_bayar, 0, ',', '.') }}
        </small>
    </div>

    <form method="POST" action="{{ route('pembayaran.update', $pembayaran) }}">
        @csrf @method('PUT')

        <div class="row g-3">
            <div class="col-12">
                <label class="form-label req">Metode Pembayaran</label>
                <select name="metode_pembayaran_id" class="form-select form-glass">
                    @foreach($metodeGroup as $kategori => $items)
                        <optgroup label="{{ $kategori }}">
                            @foreach($items as $m)
                                <option value="{{ $m->id }}" @selected($pembayaran->metode_pembayaran_id == $m->id)>
                                    {{ $m->nama }}
                                </option>
                            @endforeach
                        </optgroup>
                    @endforeach
                </select>
            </div>
            <div class="col-12">
                <label class="form-label req">Status</label>
                <select name="status" class="form-select form-glass">
                    <option value="terverifikasi" @selected($pembayaran->status=='terverifikasi')>Terverifikasi</option>
                    <option value="pending"       @selected($pembayaran->status=='pending')>Pending</option>
                    <option value="dibatalkan"    @selected($pembayaran->status=='dibatalkan')>Dibatalkan</option>
                </select>
                <small style="color:rgba(234,240,247,.4);">Mengubah status menjadi Dibatalkan akan mengembalikan tagihan ke Belum Lunas.</small>
            </div>
        </div>

        <div class="d-flex gap-2 justify-content-end mt-4 pt-3" style="border-top:1px solid rgba(255,255,255,.08);">
            <a href="{{ route('pembayaran.index') }}" class="btn btn-outline-light rounded-pill px-4">Batal</a>
            <button type="submit" class="btn btn-gold px-4"><i class="bi bi-save me-1"></i>Perbarui</button>
        </div>
    </form>
</div>
@endsection
