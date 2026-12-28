@extends('admin.layout')
@section('judul', 'Blog')
@section('isi')
<h1>Kelola blog</h1>
<a href="{{ route('admin.blog.create') }}" class="btn btn-primary">+ Tambah artikel</a>
<div class="card"><div class="card-body">
  <table class="table">
    <thead><tr><th>Judul</th><th>Kategori</th><th>Tanggal</th><th>Aksi</th></tr></thead>
    <tbody>
      @forelse ($artikel as $a)
        <tr>
          <td>{{ $a->judul }}</td>
          <td>{{ $a->kategori }}</td>
          <td>{{ $a->tanggal->format('d-m-Y') }}</td>
          <td style="white-space:nowrap">
            <a href="{{ route('admin.blog.edit', $a->id) }}" class="btn btn-primary btn-sm">Ubah</a>
            <form method="post" action="{{ route('admin.blog.destroy', $a->id) }}" style="display:inline" onsubmit="return confirm('Hapus artikel ini?')">
              @csrf @method('DELETE')
              <button class="btn btn-danger btn-sm">Hapus</button>
            </form>
          </td>
        </tr>
      @empty
        <tr><td colspan="4">Belum ada artikel.</td></tr>
      @endforelse
    </tbody>
  </table>
</div></div>
@endsection