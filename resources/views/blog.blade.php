@extends('layout')
@section('judul', 'Blog')
@push('gaya')
<style>
.hal{background:var(--bg);color:var(--teks);padding:36px 0 40px;min-height:100vh}
.hal h1{font-size:clamp(2.2rem,5vw,3.4rem);font-weight:800} .hal h1 em{font-style:normal;color:var(--blue)}
.redup{color:var(--redup);max-width:520px}
.alat{display:flex;flex-wrap:wrap;gap:12px;justify-content:space-between;align-items:center;margin:22px 0}
.filter{display:flex;flex-wrap:wrap;gap:10px}
.filter button{border:1px solid var(--garis);background:var(--kaca);color:var(--teks);border-radius:30px;padding:9px 18px;font:600 13px Inter,sans-serif;cursor:pointer;white-space:nowrap}
.filter button.aktif{background:var(--blue);color:#fff}
#cari{width:260px;padding:10px 16px;border-radius:30px;border:1px solid var(--garis);background:var(--kaca);color:var(--teks)}
.daftar{display:grid;grid-template-columns:repeat(auto-fill,minmax(270px,1fr));gap:20px}
.pos{display:flex;flex-direction:column;background:var(--kaca);border:1px solid var(--garis);border-radius:16px;overflow:hidden;color:var(--teks);text-decoration:none}
.pos[hidden]{display:none}
.sampul{height:160px;width:100%;object-fit:cover;display:grid;place-items:center;font-size:56px;color:#fff;background:linear-gradient(135deg,#0b5cff,#06102b)}
.pos .dalam{padding:16px;display:flex;flex-direction:column;flex:1}
.pos h2{font-size:17px;margin:6px 0} .pos small{color:var(--redup)}
.lanjut{margin-top:auto;color:var(--blue);font-weight:600}
.kosong{text-align:center;padding:40px 0;color:var(--redup)}
@media(max-width:640px){
  .alat{flex-direction:column;align-items:stretch}
  .filter{flex-wrap:nowrap;overflow-x:auto;padding-bottom:6px}
  #cari{width:100%}
}
</style>
@endpush

@section('isi')
<div class="hal"><div class="wrap">
  <h1>Blog Terbaru <em>Saya</em></h1>
  <p class="redup">Berbagi pengetahuan, pengalaman, dan tips seputar pengembangan web, teknologi, dan dunia IT.</p>
  <div class="alat">
    <div class="filter">
      @foreach (array_merge(['Semua'], $kategori) as $k)
        <button type="button" class="{{ $loop->first ? 'aktif' : '' }}" data-k="{{ $k }}">{{ $k }}</button>
      @endforeach
    </div>
    <input type="search" id="cari" placeholder="Cari artikel..." aria-label="Cari artikel">
  </div>
  <div class="daftar">
    @foreach ($artikel as $a)
      <a class="pos" data-k="{{ $a->kategori }}" href="{{ route('blog.detail', $a->slug) }}">
        @if ($a->gambar)
          <img class="sampul" src="{{ asset('img/blog/' . $a->gambar) }}" alt="{{ $a->judul }}">
        @else
          <div class="sampul"><i class="bi bi-journal-text"></i></div>
        @endif
        <div class="dalam">
          <small>{{ $a->kategori }}, {{ $a->tanggal->locale('id')->translatedFormat('j F Y') }}</small>
          <h2>{{ $a->judul }}</h2>
          <p>{{ $a->ringkas }}</p>
          <span class="lanjut">Baca Selengkapnya</span>
        </div>
      </a>
    @endforeach
  </div>
  <p class="kosong" id="kosong" @if ($artikel->count()) hidden @endif>Artikel tidak ditemukan.</p>
</div></div>
<script>
(function(){
  var pilih='Semua', cari=document.getElementById('cari'), kosong=document.getElementById('kosong');
  function saring(){
    var tampil=0;
    document.querySelectorAll('.pos').forEach(function(p){
      p.hidden=(pilih!=='Semua'&&p.dataset.k!==pilih)||!p.textContent.toLowerCase().includes(cari.value.toLowerCase());
      if(!p.hidden) tampil++;
    });
    kosong.hidden=tampil>0;
  }
  document.querySelectorAll('.filter button').forEach(function(b){
    b.onclick=function(){
      document.querySelector('.filter .aktif').classList.remove('aktif');
      b.classList.add('aktif'); pilih=b.dataset.k; saring();
    };
  });
  cari.oninput=saring;
})();
</script>
<style id="CHIP-GESER">
@media (max-width: 820px) {
    .hal .alat { flex-direction: column !important; align-items: stretch !important; }
    .hal .filter {
        display: flex !important; flex-wrap: nowrap !important;
        overflow-x: auto !important; width: 100% !important; min-width: 0 !important;
        padding-bottom: 6px; scrollbar-width: none;
        -webkit-overflow-scrolling: touch; cursor: grab; user-select: none;
    }
    .hal .filter::-webkit-scrollbar { display: none; }
    .hal .filter button { flex: 0 0 auto !important; }
    .hal #cari { width: 100% !important; }
}
</style>
<script>
(function () {
    var f = document.querySelector('.hal .filter');
    if (!f) return;
    var tekan = false, awal = 0, posisi = 0, geser = false;
    f.addEventListener('pointerdown', function (e) {
        geser = false;
        if (e.pointerType !== 'mouse') return;
        tekan = true; awal = e.clientX; posisi = f.scrollLeft;
    });
    window.addEventListener('pointermove', function (e) {
        if (!tekan) return;
        if (Math.abs(e.clientX - awal) > 5) geser = true;
        f.scrollLeft = posisi - (e.clientX - awal);
    });
    window.addEventListener('pointerup', function () { tekan = false; });
    f.addEventListener('click', function (e) {
        if (geser) { e.stopPropagation(); e.preventDefault(); return; }
        var b = e.target.closest('button');
        if (b) f.scrollTo({ left: b.offsetLeft - f.offsetLeft - (f.clientWidth - b.offsetWidth) / 2, behavior: 'smooth' });
    }, true);
})();
</script>
@endsection