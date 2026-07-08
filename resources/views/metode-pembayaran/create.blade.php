@extends('layouts.app')
@section('title', 'Tambah Metode Pembayaran')
@section('subtitle', 'Formulir metode pembayaran baru')

@push('styles') @include('partials._form-style') @endpush

@section('content')
<div class="glass" style="padding:28px; max-width:600px;">
    <form method="POST" action="{{ route('metode-pembayaran.store') }}">
        @csrf
        @include('metode-pembayaran._form', ['metode' => null])
        <div class="d-flex gap-2 justify-content-end mt-4 pt-3" style="border-top:1px solid rgba(255,255,255,.08);">
            <a href="{{ route('metode-pembayaran.index') }}" class="btn btn-outline-light rounded-pill px-4">Batal</a>
            <button type="submit" class="btn btn-gold px-4"><i class="bi bi-save me-1"></i>Simpan</button>
        </div>
    </form>
</div>
@endsection
