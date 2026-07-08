@extends('layouts.auth')
@section('title', 'Masuk')

@section('form-content')

{{-- ══ LOGIN FORM (kanan) ══════════════════════════════ --}}
<div class="form-wrap login-wrap" id="loginWrap">
    <div class="form-card">

        <h1 class="card-title">Selamat Datang</h1>
        <p class="card-sub">Masuk dengan akun resmi staf Berdikari School.</p>
        <div class="gold-line"></div>

        {{-- Error dari JS (wrong credentials saat submit) --}}
        <div class="error-msg" id="loginErr">
            <i class="bi bi-exclamation-circle-fill"></i>
            <span id="loginErrText">Email atau kata sandi salah!</span>
        </div>

        {{-- Error dari Laravel (session / validation) --}}
        @if ($errors->any())
            <div class="validation-err" id="laravelErrors">
                @foreach ($errors->all() as $error)
                    <p><i class="bi bi-x-circle-fill"></i>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        @if (session('status'))
            <div class="validation-err" style="border-color:rgba(92,180,122,.4);background:rgba(92,180,122,.1);">
                <p style="color:#5CB47A;"><i class="bi bi-check-circle-fill"></i>{{ session('status') }}</p>
            </div>
        @endif

        <form method="POST" action="{{ route('login.submit') }}" id="loginForm" novalidate>
            @csrf

            {{-- EMAIL --}}
            <div class="field">
                <label class="field-label" for="lemail">Email</label>
                <div class="input-wrap">
                    <i class="bi bi-envelope ico-left"></i>
                    <input id="lemail" name="email" type="email"
                           class="fi @error('email') is-invalid @enderror"
                           placeholder="nama@berdikarischool.sch.id"
                           value="{{ old('email') }}"
                           autocomplete="email" required>
                </div>
            </div>

            {{-- PASSWORD --}}
            <div class="field">
                <label class="field-label" for="lpwd">Kata Sandi</label>
                <div class="input-wrap">
                    <i class="bi bi-lock ico-left"></i>
                    <input id="lpwd" name="password" type="password"
                           class="fi @error('password') is-invalid @enderror"
                           placeholder="Minimal 8 karakter"
                           autocomplete="current-password" required>
                    <button type="button" class="ico-right" id="lpwdToggle" aria-label="Tampilkan kata sandi">
                        <i class="bi bi-eye" id="lpwdIcon"></i>
                    </button>
                </div>
            </div>

            {{-- REMEMBER & FORGOT --}}
            <div class="row-btw">
                <label class="chk-label">
                    <input type="checkbox" name="remember" id="remember"
                           {{ old('remember') ? 'checked' : '' }}>
                    Ingat saya
                </label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="link-gold">Lupa kata sandi?</a>
                @endif
            </div>

            {{-- SUBMIT --}}
            <button type="submit" class="btn-gold" id="loginBtn">
                <i class="bi bi-box-arrow-in-right"></i>
                <span>Masuk ke Sistem</span>
            </button>

        </form>

        <div class="divider-or">atau</div>

        <button type="button" class="btn-ghost" onclick="goRegister()">
            <i class="bi bi-person-plus"></i> Daftarkan Akun Baru
        </button>

        <p class="footer-note">
            Akun hanya dapat dibuat oleh Administrator.
        </p>

    </div>
</div>

{{-- ══ REGISTER FORM (kiri, tersembunyi saat login mode) ══ --}}
@include('auth.register-panel')

@endsection

@push('scripts')
<script>
/* Jika Laravel mengembalikan error auth → trigger shake */
@if ($errors->has('email'))
    window.addEventListener('DOMContentLoaded', () => {
        const btn = document.getElementById('loginBtn');
        if(btn) shake(btn);
    });
@endif
</script>
@endpush
