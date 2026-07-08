@extends('layouts.app')
@section('title', 'Edit Tagihan')
@section('subtitle', 'Perbarui data tagihan')

@push('styles') @include('partials._form-style') @endpush

@section('content')
<div class="glass" style="padding:28px; max-width:900px;">
    <form method="POST" action="{{ route('tagihan.update', $tagihan) }}">
        @csrf @method('PUT')
        @include('tagihan._form', ['tagihan' => $tagihan])
        <div class="d-flex gap-2 justify-content-end mt-4 pt-3" style="border-top:1px solid rgba(255,255,255,.08);">
            <a href="{{ route('tagihan.index') }}" class="btn btn-outline-light rounded-pill px-4">Batal</a>
            <button type="submit" class="btn btn-gold px-4"><i class="bi bi-save me-1"></i>Perbarui</button>
        </div>
    </form>
</div>
@endsection
