@extends('layouts.app')

@section('title', 'Edit Siswa')
@section('subtitle', 'Perbarui data siswa')

@push('styles')
<style>
    .form-glass{
        background:rgba(255,255,255,.05); border:1px solid rgba(255,255,255,.14);
        color:#EAF0F7; border-radius:12px;
    }
    .form-glass:focus{
        background:rgba(255,255,255,.07); border-color:var(--gold);
        box-shadow:0 0 0 .2rem var(--gold-glow); color:#fff;
    }
    .form-glass::placeholder{ color:rgba(234,240,247,.4); }
    select.form-glass option{ background:#0D2644; color:#EAF0F7; }
    .form-label{ font-size:.82rem; font-weight:600; color:rgba(234,240,247,.75); margin-bottom:6px; }
    .req::after{ content:' *'; color:#ff8585; }
</style>
@endpush

@section('content')
<div class="glass" style="padding:28px; max-width:900px;">
    <form method="POST" action="{{ route('siswa.update', $siswa) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('siswa._form', ['siswa' => $siswa])

        <div class="d-flex gap-2 justify-content-end mt-4 pt-3" style="border-top:1px solid rgba(255,255,255,.08);">
            <a href="{{ route('siswa.index') }}" class="btn btn-outline-light rounded-pill px-4">Batal</a>
            <button type="submit" class="btn btn-gold px-4">
                <i class="bi bi-save me-1"></i>Perbarui
            </button>
        </div>
    </form>
</div>
@endsection
