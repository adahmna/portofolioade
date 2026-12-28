@extends('layout')
@section('judul', 'Tentang Saya')
@push('gaya')
<style>
.tentang{background:var(--bg);color:var(--teks);padding-top:36px;padding-bottom:40px;min-height:100vh}
.atasan{display:grid;grid-template-columns:1fr 1.45fr 210px;gap:32px;align-items:center}
.bingkai{position:relative;align-self:stretch;min-height:440px;border-radius:24px;background:linear-gradient(150deg,#1f6bff,#0736b8);display:flex;align-items:flex-end;justify-content:center}
.bingkai img{max-width:100%;max-height:460px;display:block;border-radius:0 0 24px 24px}
.cincin{position:absolute;left:-7%;right:-7%;bottom:20%;height:80px;border:4px solid #9cc4ff;border-top-color:transparent;border-radius:50%;transform:rotate(-9deg)}
.tag{position:absolute;left:-18px;top:14%;background:#0b1a45;color:#fff;border-radius:12px;padding:12px 16px;font-weight:600;display:flex;gap:10px;align-items:center}
.halo{display:inline-block;background:var(--garis);border-radius:20px;padding:4px 14px;font-weight:600;margin:0 0 12px}
.halo:before{content:"● ";color:var(--blue)}
h1{font-size:clamp(2rem,3.6vw,2.9rem);font-weight:800}
h1 em,h2 em{font-style:normal;color:var(--blue)}
.cerita{color:var(--redup)}
.data{display:grid;grid-template-columns:1fr 1fr;border:1px solid var(--garis);border-radius:14px;background:var(--kaca);margin:0 0 22px}
.data div{display:flex;gap:12px;align-items:center;padding:12px;font-size:13px}
.data i,.angka i{font-size:22px;color:var(--blue)}
.data b{display:block}
.aksi{display:flex;flex-wrap:wrap;gap:22px;align-items:center}
.aksi .porto{color:var(--teks);font-weight:600}
.porto i{color:var(--blue);font-size:30px;vertical-align:middle;margin-right:8px}
.angka{display:grid;gap:18px}
.angka div{display:flex;gap:16px;align-items:center;background:var(--kaca);border:1px solid var(--garis);border-radius:18px;padding:20px 18px;line-height:1.3;font-size:13px}
.angka b{display:block;font:800 26px Montserrat,sans-serif}
.keahlian{display:grid;grid-template-columns:280px 1fr;gap:24px;align-items:center;margin-top:36px;background:var(--kaca);border:1px solid var(--garis);border-radius:22px;padding:26px}
.ikon{display:grid;grid-template-columns:repeat(auto-fit,minmax(130px,1fr));gap:12px}
.ikon div{border:1px solid var(--garis);border-radius:14px;padding:14px 4px;text-align:center;font-weight:600;font-size:13px}
.ikon i{display:block;font-size:38px;margin-bottom:6px}
.riwayat{display:grid;grid-template-columns:1.4fr 1fr;gap:22px;margin-top:36px}
.kotak{background:var(--kaca);border:1px solid var(--garis);border-radius:22px;padding:24px}
.kotak h3{font-size:15px;margin-top:18px}.kotak .cerita{margin:2px 0}
@media(max-width:980px){.riwayat{grid-template-columns:1fr}.atasan,.keahlian{grid-template-columns:1fr}.angka{grid-template-columns:repeat(auto-fit,minmax(180px,1fr))}.tag{left:10px}.cincin{left:0;right:0}}
@media(max-width:520px){.data{grid-template-columns:1fr}}
</style>
@endpush

@section('isi')
<div class="tentang">
<div class="wrap">
  <div class="atasan">
    <div class="bingkai">
      @if (file_exists(public_path('foto.png')))
        <img src="{{ asset('foto.png') }}" alt="Foto Ade Ahmad Maulana">
      @endif
      <span class="cincin"></span>
      <span class="tag"><i class="bi bi-code-slash"></i> Software<br>Engineer</span>
    </div>

    <div>
      <p class="halo">Tentang Saya</p>
      <h1>Mengenal Lebih Dekat dengan <em>Saya</em></h1>
      <p class="cerita">Saya seorang Software Engineer yang berfokus pada pengembangan web dan aplikasi mobile, sekaligus menempuh pendidikan Sistem Informasi di Universitas Bina Sarana Informatika.</p>
      <p class="cerita">Saya juga tertarik pada desain UI/UX. Pengalaman kerja di bidang jasa dan manufaktur membiasakan saya bekerja disiplin, teliti, dan kompak dalam tim.</p>
      <div class="data">
        @foreach ([['person-fill','Nama Lengkap','Ade Ahmad Maulana'],['envelope-fill','Email','adety408@gmail.com'],['mortarboard-fill','Universitas','Universitas Bina Sarana Informatika'],['geo-alt-fill','Program Studi','Sistem Informasi']] as [$i,$label,$nilai])
          <div><i class="bi bi-{{ $i }}"></i><span>{{ $label }}<b>{{ $nilai }}</b></span></div>
        @endforeach
      </div>
      <div class="aksi">
        @if (file_exists(public_path('cv.pdf')))
          <a class="btn" href="{{ asset('cv.pdf') }}" download>Download CV <i class="bi bi-download"></i></a>
        @endif
        <a class="porto" href="{{ route('beranda') }}#proyek"><i class="bi bi-play-circle-fill"></i>Lihat Portofolio Saya</a>
      </div>
    </div>

    <div class="angka">
      @foreach ([['briefcase-fill','2','Pengalaman Kerja'],['folder-fill',$jumlah,'Proyek'],['trophy-fill','100%','Semangat Belajar']] as [$i,$angka,$label])
        <div><i class="bi bi-{{ $i }}"></i><span><b>{{ $angka }}</b>{{ $label }}</span></div>
      @endforeach
    </div>
  </div>


  <div class="riwayat">
    <div class="kotak">
      <h2>Pengalaman <em>Kerja</em></h2>
      <h3>Operator Produksi, PT Panasonic Manufacturing Indonesia</h3>
      <p class="cerita">2020 – 2021</p>
      <ul>
        <li>Melakukan inspeksi kualitas produk selama proses produksi</li>
        <li>Menyortir dan memisahkan produk cacat atau tidak memenuhi standar</li>
        <li>Memastikan produk akhir sesuai dengan standar kualitas yang ditetapkan</li>
      </ul>
      <h3>Office Boy, PT Kencana Zavira</h3>
      <p class="cerita">2023 – 2024</p>
      <ul><li>Mendukung kelancaran operasional dan kebersihan lingkungan kerja sehari-hari</li></ul>
    </div>
    <div class="kotak">
      <h2><em>Pendidikan</em></h2>
      <h3>Sistem Informasi, Universitas Bina Sarana Informatika</h3>
      <p class="cerita">Sedang ditempuh</p>
      <h3>Teknik Pendingin Tata Udara, SMKN 5 Jakarta</h3>
      <p class="cerita">2019 – 2022</p>
    </div>
  </div>

  <section class="keahlian">
    <div>
      <h2>Keahlian <em>Saya</em></h2>
      <p class="cerita">Beberapa keahlian yang saya kuasai dalam bidang pengembangan teknologi.</p>
    </div>
    <div class="ikon">
      @foreach ([['code-slash','Web Dev','Membuat website dengan Laravel dan MySQL.'],['phone','App Dev','Membangun aplikasi mobile dengan Flutter.'],['palette-fill','UI/UX Designer','Merancang antarmuka yang responsif dan mudah dipakai.'],['file-earmark-word-fill','Microsoft Office','Mengolah dokumen, data, dan presentasi.'],['translate','Bahasa Inggris','Mampu berbahasa Inggris untuk belajar dan bekerja.']] as [$i,$nama,$ket])
        <div><i class="bi bi-{{ $i }}"></i>{{ $nama }}<p style="font-weight:400;margin:6px 8px 0">{{ $ket }}</p></div>
      @endforeach
    </div>
  </section>
</div>
</div>
@endsection