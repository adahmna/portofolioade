@extends('layout')
@section('judul', 'Kontak')
@push('gaya')
<style>
.hal{background:var(--bg);color:var(--teks);padding:36px 0 40px;min-height:100vh}
h1{font-size:clamp(2.2rem,5vw,3.4rem);font-weight:800} h1 em{font-style:normal;color:var(--blue)}
.redup{color:var(--redup);max-width:520px}
.dua{display:grid;grid-template-columns:1fr 1.7fr;gap:22px;margin-top:24px}
.panel{background:var(--kaca);border:1px solid var(--garis);border-radius:18px;padding:22px}
.panel h2{font-size:20px;margin-bottom:14px} .panel h2 i,.info i{color:var(--blue);margin-right:10px}
.info{display:flex;align-items:center;margin-bottom:12px} .info i{font-size:22px}
.ikuti{display:flex;flex-wrap:wrap;gap:10px}
.ikuti a{display:inline-flex;gap:8px;align-items:center;border:1px solid var(--blue);border-radius:30px;padding:8px 16px;color:var(--blue);font-weight:600}
.form{display:grid;grid-template-columns:1fr 1fr;gap:12px}
.form input,.form textarea{width:100%;padding:12px;border-radius:10px;border:1px solid var(--garis);background:transparent;color:var(--teks);font:inherit}
.penuh{grid-column:1/-1} .form .btn{justify-content:center}
iframe{width:100%;height:220px;border:0;border-radius:12px}
@media(max-width:820px){.dua,.form{grid-template-columns:1fr}}
</style>
@endpush

@section('isi')
<div class="hal"><div class="wrap">
  <h1>Kontak <em>Saya</em></h1>
  <p class="redup">Jika ada pertanyaan, kolaborasi, atau sekadar ingin berkenalan, jangan ragu untuk menghubungi saya.</p>
  <div class="dua">
    <div class="panel">
      <h2><i class="bi bi-person-lines-fill"></i>Informasi Kontak</h2>
      <div class="info"><i class="bi bi-envelope-fill"></i><span>adety408@gmail.com</span></div>
      <div class="info"><i class="bi bi-whatsapp"></i><a href="https://wa.me/6281299597075" target="_blank" rel="noopener">0812-9959-7075</a></div>
      <div class="info"><i class="bi bi-geo-alt-fill"></i>Jakarta, Indonesia</div>
      <h2>Ikuti Saya</h2>
      <div class="ikuti">
        <a href="https://github.com/adahmna" aria-label="GitHub"><i class="bi bi-github"></i> GitHub</a>
        <a href="https://instagram.com/154spectre_" aria-label="Instagram"><i class="bi bi-instagram"></i> Instagram</a>
      </div>
    </div>
    <div class="panel">
      <h2><i class="bi bi-send-fill"></i>Kirim Pesan</h2>
      @if (session('sukses'))
        <dialog id="notif-sukses" style="border:0;border-radius:18px;padding:28px;max-width:360px;text-align:center;background:var(--bg);color:var(--teks);box-shadow:0 20px 60px rgba(0,0,0,.45)">
          <i class="bi bi-check-circle-fill" style="font-size:48px;color:#22c55e"></i>
          <p><b>Pesan Anda berhasil terkirim!</b><br>Tunggu jawaban Ade dari WhatsApp ya.</p>
          <form method="dialog"><button class="btn">Oke</button></form>
        </dialog>
        <script>document.getElementById('notif-sukses').showModal();</script>
      @endif
      @foreach ($errors->all() as $e)<p role="alert">{{ $e }}</p>@endforeach
      <form class="form" method="post" action="{{ route('kontak') }}">
        @csrf
        <input type="text" name="nama" placeholder="Nama Lengkap" value="{{ old('nama') }}" required>
        <input type="email" name="email" placeholder="Email Anda" value="{{ old('email') }}"
               pattern="[^@\s]+@[^@\s]+\.[^@\s]{2,}" title="Contoh: nama@gmail.com" required>
        <input class="penuh" type="tel" name="telepon" placeholder="Nomor Telepon (contoh: 081234567890)" value="{{ old('telepon') }}"
               inputmode="tel" maxlength="14" pattern="(\+62|62|0)8[0-9]{7,11}"
               title="Nomor HP Indonesia, contoh: 081234567890"
               oninput="this.value=this.value.replace(/[^0-9+]/g,'')" required>
        <textarea class="penuh" name="pesan" rows="5" placeholder="Pesan Anda..." required>{{ old('pesan') }}</textarea>
        <button class="btn penuh"><i class="bi bi-send-fill"></i> Kirim Pesan</button>
      </form>
    </div>
  </div>
  <div class="panel" style="margin-top:22px">
    <h2><i class="bi bi-geo-alt-fill"></i>Lokasi Saya</h2>
    <iframe title="Peta lokasi" loading="lazy" src="https://maps.google.com/maps?q=-6.2073542,106.8765372&z=17&output=embed"></iframe>
    <p><a href="https://maps.app.goo.gl/buz59NpFmcqTvFr56" target="_blank" rel="noopener">Lihat di Google Maps</a></p>
  </div>
</div></div>
@endsection