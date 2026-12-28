@extends('layout')
@push('gaya')
<style>
.heroBg{position:relative;overflow:hidden;background:linear-gradient(125deg,var(--bg) 52%,var(--bg2) 52%,var(--bg) 92%);color:var(--teks)}
.heroBg:before{content:"";position:absolute;width:190px;height:190px;left:-110px;top:35%;border:46px solid var(--blue);border-radius:50%}
.heroBg:after{content:"";position:absolute;width:56px;height:220px;right:3%;top:-60px;background:var(--blue);border-radius:40px;transform:rotate(40deg)}
.hero{display:grid;grid-template-columns:1fr 1fr;gap:16px;min-height:500px}
.teks{align-self:center;padding-top:30px;padding-bottom:30px;position:relative;z-index:2}
.halo{display:inline-block;background:var(--garis);border-radius:20px;padding:3px 14px;font-weight:600;color:var(--blue);margin:0 0 10px}
.halo:before{content:"● "}
.hero h1{font-size:clamp(2.6rem,6vw,4.6rem);font-weight:800;line-height:1.02}
.hero h1 span{display:block;color:var(--blue)}
.hero h3{font-size:19px;margin:18px 0 8px}
.teks p.ket{color:var(--redup);max-width:430px}
.btn.garis{background:transparent;color:var(--teks)}
.tombol{display:flex;flex-wrap:wrap;gap:16px;margin:22px 0}
.sosial{display:flex;gap:12px}
.sosial a{width:38px;height:38px;border-radius:50%;background:var(--garis);color:var(--teks);display:grid;place-items:center;font-size:18px}
.visual{position:relative;display:flex;align-items:flex-end;justify-content:center}
.visual .bidang{position:absolute;bottom:-20px;width:70%;height:84%;background:linear-gradient(150deg,#1f6bff,#0736b8);border-radius:40px;transform:skewX(-12deg)}
.foto{position:relative;max-width:100%;max-height:480px;display:block}
.apung{position:absolute;z-index:2;background:linear-gradient(140deg,#24407f,#0b1a45);color:#fff;border-radius:12px;padding:14px 20px;box-shadow:0 16px 30px rgba(5,15,46,.3);font:700 17px/1.45 Montserrat,sans-serif}
.kode{left:0;top:18%;font-size:28px}.moto{right:0;top:28%}
.gelap{background:var(--navy);padding-top:34px;padding-bottom:48px}
.judul{display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:12px;margin-bottom:18px}
h2{font-size:28px}h2 em{font-style:normal;color:#1f74ff}
.sub{margin:4px 0 14px;color:#a9bbe2}
.tiga{display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:24px}
.card{background:#0c1a46;border:1px solid #2450a8;border-radius:14px;overflow:hidden;color:#eaf2ff;position:relative}
.card[hidden]{display:none}
.gambar{display:block;width:100%;height:135px;object-fit:cover;background:linear-gradient(135deg,#1f6bff,#0b1a45)}
.label{position:absolute;top:12px;left:14px;background:var(--blue);border-radius:20px;padding:3px 12px;font-size:12px;font-weight:600}
.isi{padding:16px}.isi h3{font-size:16px;margin-bottom:4px}.isi p{margin:0;font-size:13px}
.card .isi.proyek{padding-right:64px}
.panah{position:absolute;right:16px;bottom:18px;width:36px;height:36px;border-radius:50%;background:var(--blue);color:#fff;display:grid;place-items:center}
.lihat{background:transparent}
section{scroll-margin-top:16px}
@media(max-width:1400px){.heroBg:before{display:none}}
@media(max-width:860px){.hero{grid-template-columns:1fr}.apung{display:none}}
</style>
@endpush
@section('isi')
<div class="heroBg">
  <div class="wrap hero">
    <div class="teks">
      <p class="halo">Hallo, saya</p>
      <h1>Ade Ahmad <span>Maulana</span></h1>
      <h3>Software Engineer</h3>
      <p class="ket">Saya membangun aplikasi web dan mobile dengan tampilan yang rapi dan mudah digunakan, serta senang mengubah kebutuhan sehari-hari menjadi solusi digital.</p>
      <div class="tombol">
        <a class="btn" href="#proyek">Lihat Proyek Saya <i class="bi bi-arrow-right"></i></a>
        <a class="btn garis" href="{{ route('kontak.halaman') }}">Hubungi Saya <i class="bi bi-envelope-fill"></i></a>
      </div>
      <div class="sosial">
        <a href="https://github.com/adahmna" aria-label="GitHub"><i class="bi bi-github"></i></a>
        <a href="https://instagram.com/154spectre_" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
        <a href="https://wa.me/6281299597075" target="_blank" rel="noopener" aria-label="WhatsApp"><i class="bi bi-whatsapp"></i></a>
        <a href="{{ route('admin.dashboard') }}" aria-label="Login admin" title="Login admin"><i class="bi bi-person-fill"></i></a>
      </div>
    </div>
    <div class="visual">
      <span class="bidang"></span>
      <span class="apung kode" aria-hidden="true">&lt;/&gt;</span>
      <span class="apung moto">Build<br>Innovate<br>Grow <i class="bi bi-graph-up-arrow"></i></span>
      @if (file_exists(public_path('foto.png')))
        <img class="foto" src="{{ asset('foto.png') }}" alt="Foto Ade Ahmad Maulana">
      @endif
    </div>
  </div>
</div>

<div class="gelap">
<section id="proyek" class="wrap">
  <div class="judul">
    <div><h2>Proyek Terbaik <em>Saya</em></h2><p class="sub">Beberapa proyek pilihan yang telah saya kerjakan dengan penuh dedikasi.</p></div>
    @if ($projects->count() > 3)
      <button type="button" class="btn lihat" onclick="document.querySelectorAll('.card[hidden]').forEach(c=>c.hidden=false);this.remove()">Lihat Semua Proyek <i class="bi bi-arrow-right"></i></button>
    @endif
  </div>
  <div class="tiga">
    @foreach ($projects as $p)
      <a class="card" href="{{ route('proyek.detail', $p) }}" @if ($loop->index >= 3) hidden @endif>
        @if (file_exists(public_path("proyek/{$p->slug}.jpg")))
          <img class="gambar" src="{{ asset("proyek/{$p->slug}.jpg") }}" alt="Tampilan {{ $p->judul }}">
        @else
          <span class="gambar"></span>
        @endif
        @php($web = \Illuminate\Support\Str::contains($p->teknologi, ['Laravel', 'Next.js']))
        <span class="label"><i class="bi bi-{{ $web ? 'globe' : 'phone' }}"></i> {{ $web ? 'Website' : 'Aplikasi' }}</span>
        <div class="isi proyek"><h3>{{ $p->judul }}</h3><p>{{ $p->deskripsi }}</p></div>
        <span class="panah"><i class="bi bi-arrow-right"></i></span>
      </a>
    @endforeach
  </div>
</section>

</div>
@endsection