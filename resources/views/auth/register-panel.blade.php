{{--
    Register panel — Di-include di dalam login.blade.php
    agar kedua panel (login + register) ada dalam satu DOM
    sehingga animasi sliding bisa bekerja.
--}}
<div class="form-wrap register-wrap" id="registerWrap">
    <div class="form-card register-card">

        <h1 class="card-title">Daftarkan Akun</h1>
        <p class="card-sub">Buat akun staf baru Berdikari School.</p>
        <div class="gold-line"></div>

        <div class="notice">
            <i class="bi bi-shield-lock-fill"></i>
            <p>
                <strong>Khusus Administrator.</strong>
                Halaman ini hanya untuk mendaftarkan akun petugas baru.
            </p>
        </div>

        {{-- Validation errors untuk register --}}
        @if ($errors->registerErrors->any())
            <div class="validation-err">
                @foreach ($errors->registerErrors->all() as $error)
                    <p><i class="bi bi-x-circle-fill"></i>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}" id="registerForm" novalidate>
            @csrf

            {{-- NAMA & TELEPON --}}
            <div class="two-col">
                <div class="field">
                    <label class="field-label" for="rname">Nama Lengkap</label>
                    <div class="input-wrap">
                        <i class="bi bi-person ico-left"></i>
                        <input id="rname" name="name" type="text"
                               class="fi @error('name') is-invalid @enderror"
                               placeholder="Nama lengkap"
                               value="{{ old('name') }}" required>
                    </div>
                </div>
                <div class="field">
                    <label class="field-label" for="rtelp">No. Telepon</label>
                    <div class="input-wrap">
                        <i class="bi bi-telephone ico-left"></i>
                        <input id="rtelp" name="no_telp" type="tel"
                               class="fi"
                               placeholder="08xx-xxxx-xxxx"
                               value="{{ old('no_telp') }}">
                    </div>
                </div>
            </div>

            {{-- EMAIL --}}
            <div class="field">
                <label class="field-label" for="remail">Email</label>
                <div class="input-wrap">
                    <i class="bi bi-envelope ico-left"></i>
                    <input id="remail" name="email" type="email"
                           class="fi @error('email', 'register') is-invalid @enderror"
                           placeholder="nama@berdikarischool.sch.id"
                           value="{{ old('email') }}" required>
                </div>
            </div>

            {{-- ROLE --}}
            <div class="field">
                <label class="field-label" for="rrole">Role / Jabatan</label>
                <div class="input-wrap">
                    <i class="bi bi-person-badge ico-left"></i>
                    <select id="rrole" name="role"
                            class="fi @error('role') is-invalid @enderror" required>
                        <option value="" disabled {{ old('role') ? '' : 'selected' }}>Pilih role</option>
                        <option value="admin"    {{ old('role')==='admin'    ? 'selected' : '' }}>Admin</option>
                        <option value="petugas"  {{ old('role')==='petugas'  ? 'selected' : '' }}>Petugas / Bendahara</option>
                    </select>
                    <i class="bi bi-chevron-down ico-right" style="pointer-events:none;"></i>
                </div>
            </div>

            {{-- PASSWORD --}}
            <div class="field">
                <label class="field-label" for="rpwd">Kata Sandi</label>
                <div class="input-wrap">
                    <i class="bi bi-lock ico-left"></i>
                    <input id="rpwd" name="password" type="password"
                           class="fi @error('password', 'register') is-invalid @enderror"
                           placeholder="Minimal 8 karakter"
                           oninput="checkStrength(this.value)"
                           autocomplete="new-password" required>
                    <button type="button" class="ico-right" id="rpwdToggle" aria-label="Tampilkan kata sandi">
                        <i class="bi bi-eye" id="rpwdIcon"></i>
                    </button>
                </div>
                <div class="strength-wrap">
                    <div class="strength-bar">
                        <span id="sb1"></span><span id="sb2"></span>
                        <span id="sb3"></span><span id="sb4"></span>
                    </div>
                    <div class="strength-hint" id="sHint">Minimal 8 karakter, kombinasi huruf &amp; angka</div>
                </div>
            </div>

            {{-- KONFIRMASI PASSWORD --}}
            <div class="field">
                <label class="field-label" for="rpwd2">Konfirmasi Kata Sandi</label>
                <div class="input-wrap">
                    <i class="bi bi-lock-fill ico-left"></i>
                    <input id="rpwd2" name="password_confirmation" type="password"
                           class="fi" placeholder="Ulangi kata sandi"
                           autocomplete="new-password" required>
                    <button type="button" class="ico-right" id="rpwd2Toggle" aria-label="Tampilkan kata sandi">
                        <i class="bi bi-eye" id="rpwd2Icon"></i>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn-gold" id="registerBtn">
                <i class="bi bi-person-check-fill"></i>
                <span>Buat Akun</span>
            </button>

        </form>

        <div class="divider-or">atau</div>

        <button type="button" class="btn-ghost" onclick="goLogin()">
            <i class="bi bi-arrow-left"></i> Kembali ke Masuk
        </button>

    </div>
</div>
