<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>403 — Akses Ditolak | Berdikari School</title>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<style>
:root{ --navy:#091B31; --gold:#B89A60; --gold-lt:#C9AC72; }
*{ box-sizing:border-box; margin:0; padding:0; }
body{
    font-family:'Plus Jakarta Sans',sans-serif;
    background:var(--navy); color:#fff;
    min-height:100vh; display:flex;
    align-items:center; justify-content:center;
    text-align:center; padding:2rem;
}
.icon-wrap{
    width:90px; height:90px; border-radius:50%;
    background:rgba(184,154,96,.12);
    border:2px solid rgba(184,154,96,.3);
    display:flex; align-items:center; justify-content:center;
    margin:0 auto 1.5rem; font-size:2.5rem; color:var(--gold);
}
h1{ font-size:4rem; font-weight:800; color:var(--gold); line-height:1; }
h2{ font-size:1.2rem; font-weight:700; margin:.5rem 0 1rem; }
p{ font-size:.9rem; color:rgba(255,255,255,.55); max-width:380px; margin:0 auto 2rem; line-height:1.7; }
.btn-back{
    display:inline-flex; align-items:center; gap:.5rem;
    padding:.8rem 1.8rem; border-radius:999px; border:none;
    background:linear-gradient(135deg,var(--gold-lt),var(--gold));
    color:var(--navy); font-weight:800; font-size:.9rem;
    text-decoration:none; cursor:pointer;
    box-shadow:0 10px 24px -8px rgba(184,154,96,.5);
}
.btn-back:hover{ opacity:.9; color:var(--navy); }
</style>
</head>
<body>
<div>
    <div class="icon-wrap"><i class="bi bi-shield-lock-fill"></i></div>
    <h1>403</h1>
    <h2>Akses Ditolak</h2>
    <p>Anda tidak memiliki izin untuk mengakses halaman ini. Hubungi Administrator jika Anda merasa ini adalah kesalahan.</p>
    <a href="{{ url()->previous() !== url()->current() ? url()->previous() : route('dashboard') }}" class="btn-back">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>
</body>
</html>
