@extends('admin.layout')
@section('judul', 'Blog')
@section('isi')
<h1>{{ $a->exists ? 'Ubah artikel' : 'Tambah artikel' }}</h1>
<div class="card"><div class="card-body">
  <form method="post" enctype="multipart/form-data" action="{{ $a->exists ? route('admin.blog.update', $a->id) : route('admin.blog.store') }}">
    @csrf
    @if ($a->exists) @method('PUT') @endif
    <div class="form-group"><label>Judul</label><input name="judul" class="form-control" value="{{ old('judul', $a->judul) }}" required></div>
    <div class="form-group"><label>Kategori</label>
      <select name="kategori" class="form-control">
        @foreach (\App\Models\BlogArtikel::KATEGORI as $k)
          <option @selected(old('kategori', $a->kategori) === $k)>{{ $k }}</option>
        @endforeach
      </select>
    </div>
    <div class="form-group"><label>Tanggal</label><input type="date" name="tanggal" class="form-control" value="{{ old('tanggal', optional($a->tanggal)->format('Y-m-d')) }}" required></div>
    <div class="form-group"><label>Ringkasan</label><input name="ringkas" maxlength="300" class="form-control" value="{{ old('ringkas', $a->ringkas) }}" required></div>
    <div class="form-group"><label>Isi artikel</label><textarea name="isi" rows="10" class="form-control" required>{{ old('isi', $a->isi) }}</textarea></div>
    <div class="form-group"><label>Gambar sampul (boleh kosong, maksimal 2 MB)</label><input type="file" name="gambar" accept=".jpg,.jpeg,.png,.webp" class="form-control-file"></div>
    <button class="btn btn-primary">Simpan</button>
    <a href="{{ route('admin.blog.index') }}" class="btn btn-secondary">Batal</a>
  </form>
</div></div>
@endsection