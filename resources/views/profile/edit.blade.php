@extends('layouts.app')

@section('title', 'Profil Saya')
@section('page-title', 'Profil Saya')
@section('page-sub', 'Kelola informasi akun dan keamanan Anda')

@push('styles') @include('partials._form-style') @endpush

@section('content')
<div class="row g-3" style="max-width:900px;">

    {{-- ══ Kartu Info Akun ══ --}}
    <div class="col-lg-4">
        <div class="glass p-4 text-center">
            <div class="avatar mx-auto mb-3" style="width:90px; height:90px; font-size:2rem;">
                @if($user->foto)
                    <img src="{{ asset('storage/'.$user->foto) }}" alt="Foto"
                         style="width:100%; height:100%; border-radius:50%; object-fit:cover;">
                @else
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                @endif
            </div>
            <h5 class="mb-1" style="color:var(--text-main); font-weight:700;">{{ $user->name }}</h5>
            <span class="role-badge">{{ ucfirst($user->role) }}</span>
            <hr style="border-color:var(--glass-border);">
            <div class="text-start" style="font-size:.85rem; color:var(--text-sub);">
                <div class="mb-2"><i class="bi bi-envelope me-2"></i>{{ $user->email }}</div>
                <div><i class="bi bi-telephone me-2"></i>{{ $user->no_telp ?? 'Belum diisi' }}</div>
            </div>
        </div>
    </div>

    {{-- ══ Form Edit ══ --}}
    <div class="col-lg-8">
        {{-- Tab sederhana --}}
        <div class="glass p-4">
            <ul class="nav nav-pills mb-4 gap-2" id="profilTab">
                <li class="nav-item">
                    <button class="nav-link active" data-bs-toggle="pill" data-bs-target="#tab-info" type="button">
                        <i class="bi bi-person me-1"></i>Informasi Akun
                    </button>
                </li>
                <li class="nav-item">
                    <button class="nav-link" data-bs-toggle="pill" data-bs-target="#tab-pw" type="button">
                        <i class="bi bi-shield-lock me-1"></i>Ganti Password
                    </button>
                </li>
            </ul>

            <div class="tab-content">
                {{-- ── Tab: Informasi Akun ── --}}
                <div class="tab-pane fade show active" id="tab-info">
                    <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                        @csrf @method('PUT')
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label req">Nama Lengkap</label>
                                <input type="text" name="name" class="form-control form-glass"
                                       value="{{ old('name', $user->name) }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label req">Email</label>
                                <input type="email" name="email" class="form-control form-glass"
                                       value="{{ old('email', $user->email) }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">No. Telepon</label>
                                <input type="text" name="no_telp" class="form-control form-glass"
                                       value="{{ old('no_telp', $user->no_telp) }}" placeholder="0812xxxx">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Foto Profil</label>
                                <input type="file" name="foto" class="form-control form-glass" accept="image/*">
                            </div>
                        </div>
                        <div class="d-flex justify-content-end mt-4">
                            <button type="submit" class="btn btn-gold px-4">
                                <i class="bi bi-save me-1"></i>Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>

                {{-- ── Tab: Ganti Password ── --}}
                <div class="tab-pane fade" id="tab-pw">
                    <form method="POST" action="{{ route('profile.password') }}">
                        @csrf @method('PUT')
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label req">Password Lama</label>
                                <input type="password" name="password_lama" class="form-control form-glass" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label req">Password Baru</label>
                                <input type="password" name="password" class="form-control form-glass" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label req">Konfirmasi Password Baru</label>
                                <input type="password" name="password_confirmation" class="form-control form-glass" required>
                            </div>
                        </div>
                        <div class="d-flex justify-content-end mt-4">
                            <button type="submit" class="btn btn-gold px-4">
                                <i class="bi bi-shield-check me-1"></i>Ganti Password
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Buka tab password otomatis jika ada error/pesan dari sisi password --}}
@if(session('tab') === 'password' || $errors->has('password_lama') || $errors->has('password'))
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const tabPw = document.querySelector('[data-bs-target="#tab-pw"]');
        if (tabPw) new bootstrap.Tab(tabPw).show();
    });
</script>
@endif
@endsection
