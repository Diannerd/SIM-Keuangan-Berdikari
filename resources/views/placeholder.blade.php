@extends('layouts.app')

@section('title', $judul ?? 'Segera Hadir')
@section('subtitle', 'Modul ini sedang dalam pengembangan')

@section('content')
<div class="glass text-center" style="padding:60px 30px;">
    <i class="bi bi-tools" style="font-size:3rem; color:var(--gold-lt);"></i>
    <h4 class="mt-3 text-light">{{ $judul ?? 'Segera Hadir' }}</h4>
    <p style="color:rgba(234,240,247,.5); max-width:400px; margin:0 auto;">
        Modul ini sedang dalam tahap pengembangan dan akan segera tersedia.
    </p>
    <a href="{{ route('dashboard') }}" class="btn btn-gold mt-4">
        <i class="bi bi-arrow-left me-1"></i>Kembali ke Dashboard
    </a>
</div>
@endsection
