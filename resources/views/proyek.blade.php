@extends('layout')
@section('judul', 'Proyek')
@push('gaya')
<style>
.hal{background:var(--bg);color:var(--teks);padding:36px 0 40px;min-height:100vh}
h1{font-size:clamp(2.2rem,5vw,3.4rem);font-weight:800} h1 em{font-style:normal;color:var(--blue)}
.redup{color:var(--redup);max-width:560px}
.grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(270px,1fr));gap:22px;margin-top:24px}
.kartu{display:flex;flex-direction:column;background:var(--kaca);border:1px solid var(--garis);border-radius:16px;overflow:hidden;color:var(--teks)}
.sampul{width:100%;height:150px;object-fit:cover;display:grid;place-items:center;font-size:52px;color:#fff;background:linear-gradient(135deg,#1f6bff,#0b1a45)}
.badan{padding:16px} .badan h2{font-size:18px} .badan small{color:var(--blue);font-weight:600}
</style>
@endpush

@section('isi')
<div class="hal"><div class="wrap">
  <h1>Proyek <em>Saya</em></h1>
  <p class="redup">Aplikasi web dan mobile yang saya kerjakan selama belajar. Pilih salah satu untuk melihat detailnya.</p>
  <div class="grid">
    @forelse ($projects as $p)
      <a class="kartu" href="{{ route('proyek.detail', $p) }}">
        @if (file_exists(public_path("proyek/{$p->slug}.jpg")))
          <img class="sampul" src="{{ asset("proyek/{$p->slug}.jpg") }}" alt="Tampilan {{ $p->judul }}">
        @else
          <span class="sampul"><i class="bi bi-{{ \Illuminate\Support\Str::contains($p->teknologi, ['Laravel', 'Next.js']) ? 'globe' : 'phone' }}"></i></span>
        @endif
        <div class="badan"><h2>{{ $p->judul }}</h2><small>{{ $p->teknologi }}</small><p>{{ $p->deskripsi }}</p></div>
      </a>
    @empty
      <p>Belum ada proyek. Tambahkan lewat halaman admin.</p>
    @endforelse
  </div>
</div></div>
@endsection