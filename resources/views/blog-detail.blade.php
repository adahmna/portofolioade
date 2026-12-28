@extends('layout')
@section('judul', $a->judul)
@push('gaya')
<style>
.hal{background:var(--bg);color:var(--teks);padding:36px 0 60px;min-height:100vh}
.baca{max-width:720px;margin:0 auto}
.baca h1{font-size:clamp(1.8rem,4vw,2.8rem);font-weight:800;margin:10px 0 18px}
.baca small{color:var(--redup)} .baca a{color:var(--blue);font-weight:600;text-decoration:none}
.baca img{width:100%;border-radius:16px;margin-bottom:22px}
.teksArtikel{line-height:1.8;overflow-wrap:break-word}
</style>
@endpush

@section('isi')
<div class="hal"><div class="wrap"><article class="baca">
  <a href="{{ url('/blog') }}">Kembali ke Blog</a>
  <h1>{{ $a->judul }}</h1>
  <p><small>{{ $a->kategori }}, {{ $a->tanggal->locale('id')->translatedFormat('j F Y') }}</small></p>
  @if ($a->gambar)<img src="{{ asset('img/blog/' . $a->gambar) }}" alt="{{ $a->judul }}">@endif
  <div class="teksArtikel">{!! nl2br(e($a->isi)) !!}</div>
</article></div></div>
@endsection