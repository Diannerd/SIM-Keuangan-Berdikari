@extends('layouts.app')
@section('title', 'Edit Metode Pembayaran')
@section('subtitle', 'Perbarui data metode pembayaran')

@push('styles') @include('partials._form-style') @endpush

@section('content')
<div class="glass" style="padding:28px; max-width:600px;">
    <form method="POST" action="{{ route('metode-pembayaran.update', $metode) }}">
        @csrf @method('PUT')
        @include('metode-pembayaran._form', ['metode' => $metode])
        <div class="d-flex gap-2 justify-content-end mt-4 pt-3" style="border-top:1px solid rgba(255,255,255,.08);">
            <a href="{{ route('metode-pembayaran.index') }}" class="btn btn-outline-light rounded-pill px-4">Batal</a>
            <button type="submit" class="btn btn-gold px-4"><i class="bi bi-save me-1"></i>Perbarui</button>
        </div>
    </form>
</div
