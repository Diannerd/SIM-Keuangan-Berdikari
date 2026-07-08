@extends('layouts.app')
@section('title', 'Edit Jenis Pembayaran')
@section('subtitle', 'Perbarui data jenis pembayaran')

@push('styles') @include('partials._form-style') @endpush

@section('content')
<div class="glass" style="padding:28px; max-width:720px;">
    <form method="POST" action="{{ route('jenis-pembayaran.update', $jenis) }}">
        @csrf @method('PUT')
        @include('jenis-pembayaran._form', ['jenis' => $jenis])
        <div class="d-flex gap-2 justify-content-end mt-4 pt-3" style="border-top:1px solid rgba(255,255,255,.08);">
            <a href="{{ route('jenis-pembayaran.index') }}" class="btn btn-outline-light rounded-pill px-4">Batal</a>
            <button type="submit" class="btn btn-gold px-4"><i class="bi bi-save me-1"></i>Perbarui</button>
        </div>
    </form>
</div>
@endsection
