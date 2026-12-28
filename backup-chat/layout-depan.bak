<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('judul', 'Ade Ahmad Maulana')</title>
<link rel="icon" href="{{ asset('favicon.svg') }}?v=2" type="image/svg+xml">
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.min.css') }}">
<link rel="stylesheet" href="{{ asset('vendor/devicon/devicon.min.css') }}">
<script>
// Tema otomatis sesuai jam perangkat (zona waktu di mana pun): 06.00-17.59 terang, selain itu gelap
function aturTema(){
  var t=new Date().getHours(); t=(t>=6&&t<18)?'light':'dark';
  // pilihan manual berlaku sampai pergantian pagi/malam berikutnya
  try{var m=JSON.parse(localStorage.getItem('tema-manual')); if(m&&Date.now()<m.sampai) t=m.tema}catch(e){}
  document.documentElement.dataset.theme=t;
}
aturTema();
</script>
<style>
:root{--bg:#eaf1ff;--bg2:#cfdfff;--teks:#06102b;--redup:#3d4a6b;--kaca:rgba(255,255,255,.7);--garis:#c9d9fb;--blue:#0b5cff;--navy:#050f2e}
[data-theme=dark]{--bg:#0a1538;--bg2:#10245c;--teks:#f2f6ff;--redup:#b3c2e8;--kaca:rgba(16,32,80,.75);--garis:#27438a}
*{box-sizing:border-box}html{scroll-behavior:smooth}
body{margin:0;background:var(--navy);color:#eaf2ff;font:15px/1.6 Inter,system-ui,sans-serif}
h1,h2,h3{font-family:Montserrat,sans-serif;line-height:1.15;margin:0}
a{color:#4d8dff;text-decoration:none}
.wrap{max-width:1140px;margin:auto;padding-left:24px;padding-right:24px}
.atas{background:var(--bg);color:var(--teks);padding:14px 16px 0}
nav{max-width:1180px;margin:auto;display:flex;align-items:center;gap:6px;padding:8px 14px;background:var(--kaca);border:1px solid var(--garis);border-radius:40px}
nav a,.menuBtn,.tema{color:var(--teks);font-weight:600;font-size:14px}
.logo{display:flex;align-items:center;gap:10px;margin-right:auto;font:800 17px Montserrat,sans-serif}
.logo b{font-size:32px;line-height:1;color:var(--blue);font-style:italic}
.menu{display:flex;gap:4px;margin-right:auto}
.menu a{padding:8px 14px;border-radius:30px;white-space:nowrap}
.menu a i{margin-right:6px}
.menu a:hover{background:var(--garis)}
.menu a.aktif{background:var(--blue);color:#fff}
.tema,.menuBtn{background:none;border:1px solid var(--garis);border-radius:30px;padding:6px 14px;cursor:pointer}
.menuBtn{display:none}
.btn{display:inline-flex;align-items:center;gap:12px;padding:11px 22px;border-radius:30px;background:var(--blue);color:#fff;border:1px solid var(--blue);font:600 14px Inter,sans-serif;cursor:pointer}
nav .btn{color:#fff}
a:focus-visible,button:focus-visible{outline:3px solid #55b8ff;outline-offset:2px}
@media(max-width:1100px){
 .menuBtn{display:block}
 nav{flex-wrap:wrap;border-radius:24px}
 .menu{display:none;order:9;width:100%;flex-direction:column}
 .menu.buka{display:flex}
}
/* HP: nama disembunyikan, hanya logo A */
@media(max-width:600px){.logo{font-size:0;gap:0}.logo b{font-size:32px}.unduh{padding:8px 12px}.unduh span{display:none}}
@media(prefers-reduced-motion:reduce){html{scroll-behavior:auto}}
</style>
@stack('gaya')
</head>
<body>
<header class="atas">
<nav>
  <a class="logo" href="{{ route('beranda') }}" aria-label="Ade Ahmad Maulana"><b>A</b>Ade Ahmad Maulana</a>
  <div class="menu" id="menu">
    <a class="{{ request()->routeIs('beranda') ? 'aktif' : '' }}" href="{{ route('beranda') }}"><i class="bi bi-house-door-fill"></i>Beranda</a>
    <a class="{{ request()->routeIs('tentang') ? 'aktif' : '' }}" href="{{ route('tentang') }}"><i class="bi bi-person-fill"></i>Tentang Saya</a>
    <a class="{{ request()->routeIs('proyek*') ? 'aktif' : '' }}" href="{{ route('proyek') }}"><i class="bi bi-grid-fill"></i>Proyek</a>
    <a class="{{ request()->routeIs('keahlian') ? 'aktif' : '' }}" href="{{ route('keahlian') }}"><i class="bi bi-code-slash"></i>Keahlian</a>
    <a class="{{ request()->routeIs('blog') ? 'aktif' : '' }}" href="{{ route('blog') }}"><i class="bi bi-file-text-fill"></i>Blog</a>
    <a class="{{ request()->routeIs('kontak.halaman') ? 'aktif' : '' }}" href="{{ route('kontak.halaman') }}"><i class="bi bi-envelope-fill"></i>Kontak</a>
  </div>
  <button type="button" class="tema" id="tema" aria-label="Ganti tema"><i class="bi bi-brightness-high"></i></button>
  @if (file_exists(public_path('cv.pdf')))
    <a class="btn unduh" href="{{ asset('cv.pdf') }}" download="CV_Ade_Ahmad_Maulana.pdf" aria-label="Download CV"><span>Download CV</span><i class="bi bi-download"></i></a>
  @endif
  <button type="button" class="menuBtn" aria-label="Menu" aria-expanded="false"><span></span><span></span><span></span></button>
</nav>
</header>
<main>@yield('isi')</main>
<footer class="kaki">
  <div class="wrap kolom">
    <div>
      <h3>Ade Ahmad Maulana</h3>
      <p>Software Engineer. Membangun aplikasi web dan mobile yang rapi dan mudah digunakan.</p>
    </div>
    <div>
      <h3>Halaman</h3>
      @foreach ([['beranda','Beranda'],['tentang','Tentang Saya'],['proyek','Proyek'],['keahlian','Keahlian'],['blog','Blog'],['kontak.halaman','Kontak']] as [$r,$t])
        <a href="{{ route($r) }}">{{ $t }}</a>
      @endforeach
    </div>
    <div>
      <h3>Hubungi Saya</h3>
      <a href="mailto:adety408@gmail.com"><i class="bi bi-envelope-fill"></i> adety408@gmail.com</a>
      <a href="https://github.com/adahmna"><i class="bi bi-github"></i> GitHub</a>
      <a href="https://instagram.com/154spectre_"><i class="bi bi-instagram"></i> Instagram</a>
      <a href="https://maps.app.goo.gl/buz59NpFmcqTvFr56" target="_blank" rel="noopener"><i class="bi bi-geo-alt-fill"></i> Lokasi</a>
    </div>
  </div>
  <p class="hak">&copy; {{ date('Y') }} Ade Ahmad Maulana</p>
</footer>
<style>
.kaki{background:#030a22;color:#a9bbe2;border-top:3px solid var(--blue);padding-top:32px;font-size:14px}
.kaki .kolom{display:grid;grid-template-columns:2fr 1fr 1.3fr;gap:28px}
.kaki h3{color:#fff;font-size:16px;margin-bottom:10px}
.kaki a{display:block;color:#a9bbe2;padding:2px 0}.kaki a:hover{color:#fff}
.kaki .hak{text-align:center;border-top:1px solid #1d3570;margin:24px 0 0;padding:16px}
@media(max-width:760px){.kaki .kolom{grid-template-columns:1fr}}
</style>
<script>
(function(){
  var r=document.documentElement, tombol=document.getElementById('tema');
  // ikon mengikuti tema: gelap = bulan sabit, terang = matahari
  function ikon(){
    tombol.querySelector('i').className='bi '+(r.dataset.theme==='dark'?'bi-moon':'bi-brightness-high');
  }
  tombol.onclick=function(){
    var t=r.dataset.theme==='dark'?'light':'dark';
    var batas=new Date(), jam=batas.getHours();
    if(jam>=18) batas.setDate(batas.getDate()+1);
    batas.setHours(jam>=6&&jam<18?18:6,0,0,0);
    r.dataset.theme=t;
    try{localStorage.setItem('tema-manual',JSON.stringify({tema:t,sampai:batas.getTime()}))}catch(e){}
    ikon();
  };
  ikon();
  // cek ulang saat halaman dibiarkan terbuka atau dibuka lagi
  function segarkan(){ aturTema(); ikon(); }
  setInterval(segarkan,60000);
  document.addEventListener('visibilitychange',segarkan);
})();
</script>
<style>
main{position:relative;overflow:hidden}
.bola{position:absolute;border-radius:50%;background:linear-gradient(140deg,#4d8dff,#0736b8);opacity:.25;pointer-events:none;z-index:3}
</style>
<script>
(function(){
  if (matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  var main=document.querySelector('main');
  // hiasan bulat: [ukuran, atas, kiri, kecepatan]
  [[90,'120px','2%',.35],[46,'420px','93%',-.25],[130,'760px','88%',.2],[60,'980px','4%',-.15]].forEach(function(d){
    if (parseInt(d[1]) > main.offsetHeight-200) return;
    var b=document.createElement('span');
    b.className='bola'; b.setAttribute('aria-hidden','true'); b.dataset.speed=d[3];
    b.style.cssText='width:'+d[0]+'px;height:'+d[0]+'px;top:'+d[1]+';left:'+d[2];
    main.appendChild(b);
  });
  // elemen halaman: [selector, kecepatan scroll, kekuatan gerak mouse]
  var daftar=[['.bola',null,30],['.kode',-.18,26],['.moto',-.3,-30],['.bidang',.12,-10],['.hias',.2,18],['.cincin',-.08,14],['.tag',-.14,-18],['.teks',.1,0],['.kepala h1',.1,0]];
  var x=0, y=0, antri=false;
  function gerak(){
    antri=false;
    daftar.forEach(function(d){
      document.querySelectorAll(d[0]).forEach(function(el){
        var s=d[1]===null ? +el.dataset.speed : d[1];
        el.style.translate=(x*d[2])+'px '+(scrollY*s + y*d[2])+'px';
      });
    });
  }
  function minta(){ if(!antri){ antri=true; requestAnimationFrame(gerak); } }
  addEventListener('scroll',minta,{passive:true});
  addEventListener('mousemove',function(e){
    x=e.clientX/innerWidth-.5; y=e.clientY/innerHeight-.5; minta();
  });
})();
</script>
<style>
.atas{position:sticky;top:0;z-index:50;transition:transform .3s}
.atas.sembunyi{transform:translateY(-100%)}
.menuBtn span{display:block;width:18px;height:2px;margin:4px 0;background:currentColor;transition:.3s}
.menuBtn.x span:nth-child(1){transform:translateY(6px) rotate(45deg)}
.menuBtn.x span:nth-child(2){opacity:0}
.menuBtn.x span:nth-child(3){transform:translateY(-6px) rotate(-45deg)}
.filter{flex-wrap:nowrap!important;overflow-x:auto;padding-bottom:4px}.filter button{flex:none}
@media(prefers-reduced-motion:reduce){.atas,.menuBtn span{transition:none}}
</style>
<script>
(function(){
  var burger=document.querySelector('.menuBtn'), menu=document.getElementById('menu'), atas=document.querySelector('.atas'), lalu=0;
  function atur(buka){
    menu.classList.toggle('buka',buka); burger.classList.toggle('x',buka); burger.setAttribute('aria-expanded',buka);
  }
  burger.onclick=function(){ atur(!menu.classList.contains('buka')); };
  // tutup saat klik di luar menu, saat memilih menu, atau tekan Esc
  document.addEventListener('click',function(e){
    if(!burger.contains(e.target) && (!menu.contains(e.target) || e.target.closest('a'))) atur(false);
  });
  document.addEventListener('keydown',function(e){ if(e.key==='Escape') atur(false); });
  addEventListener('scroll',function(){
    atas.classList.toggle('sembunyi',scrollY>lalu&&scrollY>120&&!menu.classList.contains('buka'));
    lalu=scrollY;
  },{passive:true});
})();
</script>
<style id="NAV-KACA">
.nav-kaca {
    background: transparent !important;
    -webkit-backdrop-filter: none !important;
    backdrop-filter: none !important;
    isolation: isolate;
    border: 1px solid rgba(255, 255, 255, .55) !important;
    box-shadow: 0 8px 32px rgba(11, 92, 255, .14), inset 0 1px 0 rgba(255, 255, 255, .5) !important;
}
.nav-kaca::before {
    content: "";
    position: absolute;
    inset: 0;
    z-index: -1;
    border-radius: inherit;
    background: rgba(255, 255, 255, .35);
    background: color-mix(in srgb, var(--bg, #fff) 40%, transparent);
    -webkit-backdrop-filter: blur(16px) saturate(180%);
    backdrop-filter: blur(16px) saturate(180%);
    pointer-events: none;
}
</style>
<script>
(function () {
    var cv = Array.prototype.find.call(document.querySelectorAll('a, button'), function (el) {
        return el.textContent.indexOf('Download CV') > -1;
    });
    for (var el = cv && cv.parentElement; el && el !== document.body; el = el.parentElement) {
        if (parseFloat(getComputedStyle(el).borderTopLeftRadius) >= 16 && el.offsetWidth > window.innerWidth * 0.6) {
            if (getComputedStyle(el).position === 'static') el.style.position = 'relative';
            el.classList.add('nav-kaca');
            break;
        }
    }
})();
</script>
<script>
// Peringatan form bawaan browser diganti ke bahasa Indonesia
(function(){
  function pesan(el){
    var v=el.validity;
    if(v.valueMissing){
      if(el.type==='checkbox') return 'Centang kotak ini untuk melanjutkan.';
      if(el.type==='radio'||el.tagName==='SELECT') return 'Silakan pilih salah satu.';
      if(el.type==='file') return 'Silakan pilih file.';
      return 'Kolom ini wajib diisi.';
    }
    if(v.typeMismatch||v.patternMismatch){
      if(el.type==='email') return 'Masukkan email yang benar, contoh: nama@gmail.com';
      if(el.type==='tel') return 'Masukkan nomor HP yang benar, contoh: 081234567890';
      if(el.type==='url') return 'Masukkan alamat web yang benar, contoh: https://contoh.com';
      return 'Format isian belum sesuai.';
    }
    if(v.tooShort) return 'Isian minimal '+el.minLength+' karakter.';
    if(v.tooLong) return 'Isian maksimal '+el.maxLength+' karakter.';
    if(v.rangeUnderflow) return 'Nilai minimal '+el.min+'.';
    if(v.rangeOverflow) return 'Nilai maksimal '+el.max+'.';
    if(v.stepMismatch||v.badInput) return 'Masukkan nilai yang benar.';
    return '';
  }
  document.addEventListener('invalid',function(e){
    e.target.setCustomValidity('');
    e.target.setCustomValidity(pesan(e.target));
  },true);
  function reset(e){ if(e.target.setCustomValidity) e.target.setCustomValidity(''); }
  document.addEventListener('input',reset,true);
  document.addEventListener('change',reset,true);
})();
</script>
<script src="{{ asset('js/muncul.js') }}"></script>
</body>
</html>