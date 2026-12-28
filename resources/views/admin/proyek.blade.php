@extends('admin.layout')
@section('isi')
<div class="atas"><h1>Kelola proyek</h1><a class="btn btn-primary" href="{{ route('admin.proyek.create') }}">+ Tambah proyek</a></div>
<div class="card card-body table-responsive">
<table class="table">
<tr><th>No</th><th>Gambar</th><th>Nama Proyek</th><th>Deskripsi</th><th>Aksi</th></tr>
@foreach ($projects as $p)
<tr>
  <td>{{ $loop->iteration }}</td>
  <td>@if (file_exists(public_path("proyek/{$p->slug}.jpg")))<img class="thumb" src="{{ asset("proyek/{$p->slug}.jpg") }}" alt="">@else<span class="thumb"></span>@endif</td>
  <td>{{ $p->judul }}</td><td>{{ \Illuminate\Support\Str::limit($p->deskripsi, 80) }}</td>
  <td style="white-space:nowrap"><a class="btn btn-info btn-sm" href="{{ route('admin.proyek.edit', $p) }}" aria-label="Edit"><i class="mdi mdi-pencil"></i></a>
  <form class="aksi" method="post" action="{{ route('admin.proyek.destroy', $p) }}" onsubmit="return confirm('Hapus proyek ini?')">@csrf @method('DELETE')<button class="btn btn-danger btn-sm" aria-label="Hapus"><i class="mdi mdi-delete"></i></button></form></td>
</tr>
@endforeach
</table>
<p>Total {{ $projects->count() }} data</p>
</div>
@endsection