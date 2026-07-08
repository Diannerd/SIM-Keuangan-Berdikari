@extends('layouts.app')

@section('title', 'Input Pembayaran')
@section('subtitle', 'Buat transaksi pembayaran baru')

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
    select.form-glass option{ background:#0D2644; color:#EAF0F7; }
    .form-label{ font-size:.82rem; font-weight:600; color:rgba(234,240,247,.75); margin-bottom:6px; }
    .req::after{ content:' *'; color:#ff8585; }

    .section-title{
        font-weight:700; font-size:.95rem; color:#fff;
        display:flex; align-items:center; gap:8px; margin-bottom:14px;
    }
    .section-title .num{
        width:24px; height:24px; border-radius:50%;
        background:linear-gradient(135deg, var(--gold-lt), var(--gold-dk));
        color:#1a1205; display:flex; align-items:center; justify-content:center;
        font-size:.78rem; font-weight:800;
    }

    /* ===== Tagihan checkboxes ===== */
    .tagihan-item{
        display:flex; align-items:center; gap:12px;
        background:rgba(255,255,255,.04); border:1px solid rgba(255,255,255,.12);
        border-radius:14px; padding:12px 14px; margin-bottom:8px;
        cursor:pointer; transition:.18s;
    }
    .tagihan-item:hover{ border-color:var(--gold); background:rgba(255,255,255,.06); }
    .tagihan-item input[type=checkbox]{ width:18px; height:18px; accent-color:var(--gold); }
    .tagihan-item.checked{ border-color:var(--gold); background:rgba(184,154,96,.08); }
    .tag-info{ flex:1; }
    .tag-info b{ display:block; color:#fff; font-size:.9rem; }
    .tag-info small{ color:rgba(234,240,247,.5); font-size:.72rem; }
    .tag-nominal{ font-weight:700; color:var(--gold-lt); font-size:.9rem; }
    .tag-terlambat{ color:#ff8585 !important; }

    /* ===== Metode Picker (bergaya seperti gambar) ===== */
    .metode-row{
        display:flex; align-items:center; gap:14px;
        background:rgba(255,255,255,.04); border:1px solid rgba(255,255,255,.12);
        border-radius:14px; padding:10px 14px; margin-bottom:8px;
        transition:.18s;
    }
    .metode-row:hover{ border-color:rgba(184,154,96,.4); }
    .metode-cat-ic{
        width:38px; height:38px; border-radius:12px;
        background:linear-gradient(135deg, var(--gold-lt), var(--gold-dk));
        color:#1a1205; display:flex; align-items:center; justify-content:center;
        font-size:1.05rem; flex-shrink:0;
    }
    .metode-cat-name{
        font-weight:700; font-size:.85rem; width:110px; flex-shrink:0; color:#fff;
    }
    .metode-logos{ display:flex; flex-wrap:wrap; gap:6px; flex:1; }
    .logo-chip{
        display:inline-flex; align-items:center; gap:4px;
        background:#fff; border-radius:8px; padding:4px 8px;
        cursor:pointer; transition:.15s;
        border:2px solid transparent; user-select:none;
    }
    .logo-chip:hover{ transform:translateY(-1px); box-shadow:0 4px 12px rgba(0,0,0,.3); }
    .logo-chip.selected{
        border-color:var(--gold);
        box-shadow:0 0 0 3px rgba(184,154,96,.35);
    }
    .logo-chip img{
        height:18px; width:auto; max-width:60px; object-fit:contain;
        display:block;
    }
    .logo-chip span{
        font-weight:800; font-size:.72rem; color:#0D2644; letter-spacing:-.3px;
    }

    /* ===== Ringkasan ===== */
    .ringkasan{
        background:rgba(184,154,96,.08); border:1px solid rgba(184,154,96,.25);
        border-radius:16px; padding:18px;
    }
    .ringkasan-row{
        display:flex; justify-content:space-between; padding:6px 0;
        color:rgba(234,240,247,.75); font-size:.85rem;
    }
    .ringkasan-total{
        display:flex; justify-content:space-between; padding-top:12px;
        border-top:1px dashed rgba(184,154,96,.3); margin-top:8px;
    }
    .ringkasan-total b{ color:var(--gold-lt); font-size:1.15rem; }

    .empty-state{
        text-align:center; padding:30px 20px;
        color:rgba(234,240,247,.4); font-size:.85rem;
    }
</style>
@endpush

@section('content')
<form method="POST" action="{{ route('pembayaran.store') }}" enctype="multipart/form-data" id="formBayar">
    @csrf

    @if($errors->any())
        <div class="alert alert-danger glass border-0 text-light">
            <i class="bi bi-exclamation-triangle me-2"></i>
            <ul class="mb-0 mt-1">
                @foreach($errors->all() as $err) <li>{{ $err }}</li> @endforeach
            </ul>
        </div>
    @endif

    <div class="row g-3">
        {{-- ===== KOLOM KIRI: Pilih siswa & tagihan ===== --}}
        <div class="col-lg-7">
            <div class="glass" style="padding:24px; margin-bottom:16px;">
                <div class="section-title"><span class="num">1</span>Pilih Siswa</div>
                <select name="siswa_id" id="siswa_id" class="form-select form-glass">
                    <option value="">— Pilih Siswa —</option>
                    @foreach($daftarSiswa as $s)
                        <option value="{{ $s->id }}" @selected(old('siswa_id') == $s->id)>
                            {{ $s->nis }} — {{ $s->nama }} ({{ $s->kelas->nama_kelas ?? '' }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="glass" style="padding:24px;">
                <div class="section-title"><span class="num">2</span>Pilih Tagihan yang Dibayar</div>
                <div id="daftarTagihan">
                    <div class="empty-state">
                        <i class="bi bi-person-lines-fill fs-2 d-block mb-2"></i>
                        Pilih siswa terlebih dahulu untuk melihat tagihannya.
                    </div>
                </div>
            </div>
        </div>

        {{-- ===== KOLOM KANAN: Metode + bukti + ringkasan ===== --}}
        <div class="col-lg-5">
            <div class="glass" style="padding:24px; margin-bottom:16px;">
                <div class="section-title"><span class="num">3</span>Pilih Metode Pembayaran</div>

                @php
                    $catIcon = [
                        'Bank Transfer' => 'bi-bank2',
                        'Direct Debit'  => 'bi-arrow-left-right',
                        'E-Wallet'      => 'bi-phone',
                        'QRIS'          => 'bi-qr-code',
                        'Retail Outlet' => 'bi-shop',
                        'PayLater'      => 'bi-calendar-check',
                        'Credit Card'   => 'bi-credit-card-2-back',
                    ];
                @endphp

                <input type="hidden" name="metode_pembayaran_id" id="metode_pembayaran_id"
                       value="{{ old('metode_pembayaran_id') }}">

                @foreach($metodeGroup as $kategori => $items)
                    <div class="metode-row">
                        <div class="metode-cat-ic">
                            <i class="bi {{ $catIcon[$kategori] ?? 'bi-credit-card' }}"></i>
                        </div>
                        <div class="metode-cat-name">{{ $kategori }}</div>
                        <div class="metode-logos">
                            @foreach($items as $m)
                                <div class="logo-chip" data-id="{{ $m->id }}" data-nama="{{ $m->nama }}"
                                     title="{{ $m->nama }}">
                                    @if($m->logo)
                                        <img src="{{ asset('images/payments/'.$m->logo) }}" alt="{{ $m->nama }}">
                                    @else
                                        <span>{{ $m->nama }}</span>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
                <small style="color:rgba(234,240,247,.4);" id="metodeInfo">
                    <i class="bi bi-info-circle me-1"></i>Klik logo untuk memilih metode.
                </small>
            </div>

            <div class="glass" style="padding:24px; margin-bottom:16px;">
                <div class="section-title"><span class="num">4</span>Detail & Bukti</div>
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label req">Tanggal Bayar</label>
                        <input type="date" name="tanggal_bayar" class="form-control form-glass"
                               value="{{ old('tanggal_bayar', now()->format('Y-m-d')) }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Bukti Bayar (opsional)</label>
                        <input type="file" name="bukti_bayar" class="form-control form-glass" accept="image/*">
                        <small style="color:rgba(234,240,247,.4);">JPG/PNG, maks 2 MB.</small>
                    </div>
                </div>
            </div>

            <div class="ringkasan mb-3">
                <div class="fw-bold text-light mb-2">
                    <i class="bi bi-receipt me-1"></i>Ringkasan Pembayaran
                </div>
                <div class="ringkasan-row"><span>Tagihan Terpilih</span><span id="ringkJumlah">0</span></div>
                <div class="ringkasan-row"><span>Metode</span><span id="ringkMetode">—</span></div>
                <div class="ringkasan-total">
                    <b>Total</b>
                    <b>Rp <span id="ringkTotal">0</span></b>
                </div>
            </div>

            <div class="d-flex gap-2">
                <a href="{{ route('pembayaran.index') }}" class="btn btn-outline-light rounded-pill flex-grow-1">Batal</a>
                <button type="submit" class="btn btn-gold flex-grow-1" id="btnSimpan" disabled>
                    <i class="bi bi-check-circle me-1"></i>Simpan Pembayaran
                </button>
            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
    const siswaSel     = document.getElementById('siswa_id');
    const daftarTag    = document.getElementById('daftarTagihan');
    const metodeInput  = document.getElementById('metode_pembayaran_id');
    const metodeInfo   = document.getElementById('metodeInfo');
    const ringkJumlah  = document.getElementById('ringkJumlah');
    const ringkMetode  = document.getElementById('ringkMetode');
    const ringkTotal   = document.getElementById('ringkTotal');
    const btnSimpan    = document.getElementById('btnSimpan');

    const rupiah = (n) => new Intl.NumberFormat('id-ID').format(n);

    // ===== Load tagihan saat siswa dipilih =====
    siswaSel.addEventListener('change', async function () {
        const id = this.value;
        if (!id) {
            daftarTag.innerHTML = '<div class="empty-state"><i class="bi bi-person-lines-fill fs-2 d-block mb-2"></i>Pilih siswa terlebih dahulu.</div>';
            hitungTotal();
            return;
        }

        daftarTag.innerHTML = '<div class="empty-state"><i class="bi bi-hourglass-split fs-3 d-block mb-2"></i>Memuat tagihan...</div>';

        try {
            const url = "{{ url('/api/siswa') }}/" + id + "/tagihan";
            const res = await fetch(url, { headers: { 'Accept': 'application/json' } });
            const json = await res.json();

            if (!json.data || json.data.length === 0) {
                daftarTag.innerHTML = '<div class="empty-state"><i class="bi bi-check-circle fs-3 d-block mb-2 text-success"></i>Semua tagihan siswa ini sudah lunas.</div>';
                hitungTotal();
                return;
            }

            let html = '';
            json.data.forEach(t => {
                const periode = t.periode_bulan;
                const late = t.terlambat;
                html += `
                    <label class="tagihan-item">
                        <input type="checkbox" name="tagihan_ids[]" value="${t.id}"
                               data-nominal="${t.nominal}" onchange="hitungTotal()">
                        <div class="tag-info">
                            <b>${t.jenis_pembayaran}</b>
                            <small>Periode ${periode} · Jatuh tempo <span class="${late?'tag-terlambat':''}">${t.jatuh_tempo || '-'}</span> ${late?'· <b class="tag-terlambat">TERLAMBAT</b>':''}</small>
                        </div>
                        <div class="tag-nominal">Rp ${rupiah(t.nominal)}</div>
                    </label>`;
            });
            daftarTag.innerHTML = html;
        } catch (e) {
            daftarTag.innerHTML = '<div class="empty-state text-danger">Gagal memuat tagihan.</div>';
        }
    });

    // ===== Pilih metode pembayaran =====
    document.querySelectorAll('.logo-chip').forEach(chip => {
        chip.addEventListener('click', function () {
            document.querySelectorAll('.logo-chip').forEach(x => x.classList.remove('selected'));
            this.classList.add('selected');
            metodeInput.value = this.dataset.id;
            ringkMetode.textContent = this.dataset.nama;
            metodeInfo.innerHTML = '<i class="bi bi-check-circle text-success me-1"></i>Metode terpilih: <b>' + this.dataset.nama + '</b>';
            cekTombol();
        });
    });

    // ===== Highlight tagihan yang dicentang & hitung total =====
    window.hitungTotal = function () {
        const checked = document.querySelectorAll('input[name="tagihan_ids[]"]:checked');
        let total = 0;
        document.querySelectorAll('.tagihan-item').forEach(el => el.classList.remove('checked'));
        checked.forEach(c => {
            total += parseFloat(c.dataset.nominal);
            c.closest('.tagihan-item').classList.add('checked');
        });
        ringkJumlah.textContent = checked.length;
        ringkTotal.textContent = rupiah(total);
        cekTombol();
    };

    function cekTombol() {
        const punyaTagihan = document.querySelectorAll('input[name="tagihan_ids[]"]:checked').length > 0;
        const punyaMetode  = metodeInput.value !== '';
        const punyaSiswa   = siswaSel.value !== '';
        btnSimpan.disabled = !(punyaTagihan && punyaMetode && punyaSiswa);
    }

    // Trigger awal jika ada old value siswa
    if (siswaSel.value) siswaSel.dispatchEvent(new Event('change'));
</script>
@endpush
