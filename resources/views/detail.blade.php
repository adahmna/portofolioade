@extends('layout')
@section('judul', $project->judul)
@section('isi')
<div style="background:var(--bg);color:var(--teks);min-height:70vh;padding:36px 0">
  <div class="wrap">
    <a href="{{ route('proyek') }}"><i class="bi bi-arrow-left"></i> Kembali ke proyek</a>
    <h1 style="margin:20px 0 8px">{{ $project->judul }}</h1>
    <p style="color:var(--blue);font-weight:600">{{ $project->teknologi }}</p>
    @if (file_exists(public_path("proyek/{$project->slug}.jpg")))
      <img src="{{ asset("proyek/{$project->slug}.jpg") }}" alt="Tampilan {{ $project->judul }}" style="max-width:100%;border-radius:14px">
    @endif
    <p style="max-width:640px">{{ $project->deskripsi }}</p>
  </div>
</div>
@endsection