@extends('admin.layout')
@section('isi')
<a href="{{ route('admin.proyek.index') }}" class="btn btn-outline-secondary mb-3">
  <i class="mdi mdi-arrow-left"></i> Kembali
</a>
<h1>{{ $project->exists ? 'Edit proyek' : 'Tambah proyek' }}</h1>
<form class="card card-body" method="post" enctype="multipart/form-data" action="{{ $project->exists ? route('admin.proyek.update', $project) : route('admin.proyek.store') }}">
  @csrf
  @if ($project->exists) @method('PUT') @endif
  <label>Nama Proyek<input class="form-control" name="judul" value="{{ old('judul', $project->judul) }}" required></label>
  <label>Deskripsi<textarea class="form-control" name="deskripsi" rows="5" required>{{ old('deskripsi', $project->deskripsi) }}</textarea></label>
  <label>Gambar (JPG, maks. 2 MB)<input class="form-control" type="file" name="gambar" accept=".jpg,.jpeg"></label>
  <button class="btn btn-primary">Simpan</button>
</form>
@endsection