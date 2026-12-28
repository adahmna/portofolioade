@extends('layout')
@section('judul', 'Keahlian')
@push('gaya')
<style>
.ahli{background:linear-gradient(125deg,var(--bg) 55%,var(--bg2) 55%,var(--bg) 90%);color:var(--teks);padding:36px 0 40px;min-height:100vh}
.kepala{display:grid;grid-template-columns:1.3fr 1fr;gap:24px;align-items:center}
.halo{display:inline-block;background:var(--garis);border-radius:20px;padding:4px 14px;font-weight:600;margin:0 0 12px}
.halo:before{content:"● ";color:var(--blue)}
h1{font-size:clamp(2.1rem,4.2vw,3.2rem);font-weight:800}
h1 em{font-style:normal;color:var(--blue)}
.redup{color:var(--redup);max-width:520px}
.hias{position:relative;text-align:center;color:var(--blue);min-height:220px}
.hias>i{font-size:210px;line-height:1}
.hias span{position:absolute;background:linear-gradient(140deg,#1f6bff,#0b2a80);color:#fff;border-radius:14px;padding:8px 16px;font-size:30px;transform:rotate(-8deg)}
.dua{display:grid;grid-template-columns:1fr 1.3fr;gap:24px;margin-top:28px}
.panel{background:var(--kaca);border:1px solid var(--garis);border-radius:20px;padding:24px}
.panel h2{font-size:20px;margin-bottom:16px}
h2 i{color:var(--blue);margin-right:10px}
.skill{display:grid;grid-template-columns:1fr 1fr;gap:16px 28px}
.skill>div{display:flex;gap:12px;align-items:center;font-weight:600;font-size:13px}
.skill>div>i{font-size:32px}
.skill span{flex:1}
.bar{display:block;height:7px;background:var(--garis);border-radius:8px}
.bar u{display:block;height:100%;background:var(--blue);border-radius:8px}
.alat{display:grid;grid-template-columns:repeat(auto-fit,minmax(170px,1fr));gap:12px}
.alat div{border:1px solid var(--garis);border-radius:14px;padding:14px 4px;text-align:center;font-weight:600;font-size:12px}
.alat i{display:block;font-size:38px;margin-bottom:6px}
[data-theme=dark] .devicon-github-original{color:#fff}
@media(max-width:900px){.kepala,.dua{grid-template-columns:1fr}.hias{display:none}}
@media(max-width:520px){.skill{grid-template-columns:1fr}}
</style>
@endpush

@section('isi')
<div class="ahli">
<div class="wrap">
  <div class="kepala">
    <div>
      <p class="halo">Kemampuan Saya</p>
      <h1>Keahlian &amp;<br>Teknologi yang <em>Saya Kuasai</em></h1>
      <p class="redup">Keahlian yang saya miliki untuk berkontribusi dalam lingkungan kerja yang dinamis.</p>
    </div>
    <div class="hias" aria-hidden="true">
      <i class="bi bi-laptop"></i>
      <span style="left:0;top:0"><i class="bi bi-gear-fill"></i></span>
      <span style="left:4%;bottom:0"><i class="bi bi-terminal"></i></span>
      <span style="right:0;top:42%"><i class="bi bi-code-slash"></i></span>
    </div>
  </div>

  <div class="panel" style="margin-top:28px">
    <h2><i class="bi bi-bar-chart-fill"></i>Keahlian Utama</h2>
    <div class="alat">
      @foreach ([['code-slash','Web Dev','Membuat website dengan Laravel dan MySQL.'],['phone','App Dev','Membangun aplikasi mobile dengan Flutter.'],['palette-fill','UI/UX Designer','Merancang antarmuka yang responsif dan mudah dipakai.'],['file-earmark-word-fill','Microsoft Office','Mengolah dokumen, data, dan presentasi.'],['translate','Bahasa Inggris','Mampu berbahasa Inggris untuk belajar dan bekerja.']] as [$i,$nama,$ket])
        <div><i class="bi bi-{{ $i }}"></i>{{ $nama }}<p style="font-weight:400;margin:6px 8px 0">{{ $ket }}</p></div>
      @endforeach
    </div>
    @if (file_exists(public_path('cv.pdf')))
      <a class="btn" style="margin-top:20px" href="{{ asset('cv.pdf') }}" download>Download CV <i class="bi bi-download"></i></a>
    @endif
  </div>
</div>
</div>
@endsection