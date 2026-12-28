@extends('admin.layout')
@section('judul', 'Dashboard')
@section('isi')
<style>
.ds-hero{border-radius:20px;padding:28px 30px;color:#fff;display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:16px;background:linear-gradient(120deg,#050f2e,#0b5cff);box-shadow:0 16px 36px rgba(11,92,255,.3)}
.ds-hero h2{color:#fff;font-weight:800;margin:0 0 4px}.ds-hero p{margin:0;opacity:.85}
.ds-jam{font-size:34px;font-weight:800;font-variant-numeric:tabular-nums}
.ds-baris{display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:18px;margin-top:20px}
.ds-kartu{display:flex;align-items:center;gap:16px;background:#fff;border-radius:18px;padding:20px;color:#1b2330;box-shadow:0 8px 24px rgba(31,45,61,.08);transition:transform .25s,box-shadow .25s}
a.ds-kartu:hover{transform:translateY(-5px);box-shadow:0 16px 32px rgba(11,92,255,.2);color:#1b2330}
.ds-ikon{width:52px;height:52px;border-radius:14px;display:flex;align-items:center;justify-content:center;font-size:26px;color:#fff;background:linear-gradient(135deg,#27a9e3,#0b5cff)}
.ds-angka{font-size:30px;font-weight:800;line-height:1}
.ds-tombol{display:flex;flex-wrap:wrap;gap:12px;margin-top:20px}.ds-tombol .btn{border-radius:30px;padding:10px 22px}
.ds-dua{display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:18px;margin-top:20px}
.ds-panel{background:#fff;border-radius:18px;padding:22px;box-shadow:0 8px 24px rgba(31,45,61,.08)}
.ds-panel h5{font-weight:800;margin-bottom:8px}
.ds-item{display:flex;align-items:center;gap:12px;padding:12px 0;border-top:1px solid #eef1f6}
.ds-item img{width:64px;height:42px;object-fit:cover;border-radius:8px}
.ds-item small{display:block;color:#8d97ad}
</style>

<div class="ds-hero">
  <div><h2>Halo, Ade</h2><p>Ini ringkasan portofolio Anda hari ini.</p></div>
  <div class="ds-jam" id="dsJam"></div>
</div>

<div class="ds-baris">
  <a class="ds-kartu" href="{{ route('admin.proyek.index') }}"><span class="ds-ikon"><i class="mdi mdi-folder"></i></span><div><div class="ds-angka">{{ $proyek }}</div>Total proyek</div></a>
  <a class="ds-kartu" href="{{ route('admin.pesan') }}"><span class="ds-ikon"><i class="mdi mdi-email"></i></span><div><div class="ds-angka">{{ $pesan }}</div>Pesan masuk</div></a>
  <a class="ds-kartu" href="{{ route('admin.pesan') }}"><span class="ds-ikon"><i class="mdi mdi-bell"></i></span><div><div class="ds-angka">{{ $hariIni }}</div>Pesan hari ini</div></a>
</div>

<div class="ds-tombol">
  <a class="btn btn-primary" href="{{ route('admin.proyek.create') }}">+ Tambah proyek</a>
  <a class="btn btn-outline-primary" href="{{ route('beranda') }}">Lihat website</a>
</div>

<div class="ds-dua">
  <div class="ds-panel">
    <h5>Pesan terbaru</h5>
    @forelse ($pesanBaru as $m)
      <div class="ds-item"><i class="mdi mdi-account-circle font-24"></i><div><b>{{ $m->nama }}</b><small>{{ \Illuminate\Support\Str::limit($m->pesan, 60) }}</small></div></div>
    @empty
      <div class="ds-item">Belum ada pesan masuk.</div>
    @endforelse
  </div>
  <div class="ds-panel">
    <h5>Proyek terbaru</h5>
    @forelse ($proyekBaru as $p)
      <div class="ds-item">
        @if (file_exists(public_path("proyek/{$p->slug}.jpg")))<img src="{{ asset("proyek/{$p->slug}.jpg") }}" alt="">@endif
        <div><b>{{ $p->judul }}</b><small>{{ $p->teknologi }}</small></div>
      </div>
    @empty
      <div class="ds-item">Belum ada proyek.</div>
    @endforelse
  </div>
</div>

<script>
(function () {
    var jam = document.getElementById('dsJam');
    function isi() { jam.textContent = new Date().toLocaleTimeString('id-ID'); }
    isi(); setInterval(isi, 1000);
})();
</script>
@endsection
<script src="{{ asset('js/notif-admin.js') }}"></script>
