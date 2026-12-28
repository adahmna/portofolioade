$ErrorActionPreference = "Stop"
$utf8 = New-Object System.Text.UTF8Encoding($false)
if (-not (Test-Path "artisan")) { Write-Host "Jalankan di folder proyek (yang ada file artisan)." -ForegroundColor Red; return }

function Tulis($rel, $isi) {
    $p = Join-Path (Get-Location).Path $rel
    New-Item -ItemType Directory -Force (Split-Path $p) | Out-Null
    if ((Test-Path $p) -and -not (Test-Path "$p.bak-blog")) { Copy-Item $p "$p.bak-blog" }
    [IO.File]::WriteAllText($p, $isi, $utf8)
    Write-Host "  dibuat: $rel"
}

# nama route blog yang sudah ada
php artisan route:clear | Out-Null
$nama = "blog"
$lama = (php artisan route:list --path=blog --json | Out-String)
if ($lama.Trim().StartsWith("[")) {
    $r = (ConvertFrom-Json $lama) | Where-Object { $_.uri -eq "blog" } | Select-Object -First 1
    if ($r -and $r.name) { $nama = $r.name }
}

$f0 = @'
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('blog_artikel', function (Blueprint $t) {
            $t->id();
            $t->string('judul');
            $t->string('slug')->unique();
            $t->string('kategori');
            $t->date('tanggal');
            $t->string('ringkas', 300);
            $t->text('isi');
            $t->string('gambar')->nullable();
            $t->timestamps();
        });

        $awal = [
            ['Web Development', '2025-12-27', 'Tips Optimasi Laravel untuk Performa Maksimal', 'Cara membuat aplikasi Laravel lebih cepat dan ringan.', 'Gunakan eager loading (with) untuk menghindari query berulang, pakai paginate untuk data banyak, dan jalankan php artisan optimize saat aplikasi sudah di server.'],
            ['Database', '2025-12-20', 'Mengenal MySQL: Dasar hingga Implementasi', 'Dasar MySQL dan perintah yang sering dipakai.', 'MySQL menyimpan data dalam tabel. Empat perintah dasarnya adalah SELECT, INSERT, UPDATE, dan DELETE. Beri index pada kolom yang sering dicari.'],
            ['Tips & Trick', '2025-12-15', 'Tips Produktivitas untuk Developer', 'Kebiasaan sederhana agar lebih fokus saat coding.', 'Pecah tugas menjadi bagian kecil, simpan perubahan dengan Git secara rutin, dan istirahat sebentar saat buntu.'],
            ['Teknologi', '2025-12-10', 'Apa itu Cloud Computing?', 'Pengertian dan manfaat cloud computing.', 'Cloud computing adalah layanan komputasi lewat internet, seperti server dan penyimpanan. Kita menyewa sesuai kebutuhan tanpa membeli perangkat sendiri.'],
        ];

        foreach ($awal as [$kategori, $tanggal, $judul, $ringkas, $isi]) {
            DB::table('blog_artikel')->insert([
                'judul' => $judul, 'slug' => Str::slug($judul), 'kategori' => $kategori,
                'tanggal' => $tanggal, 'ringkas' => $ringkas, 'isi' => $isi,
                'created_at' => now(), 'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('blog_artikel');
    }
};
'@
Tulis "database\migrations\2026_12_28_000000_create_blog_artikel_table.php" $f0

$f1 = @'
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BlogArtikel extends Model
{
    protected $table = 'blog_artikel';
    protected $fillable = ['judul', 'slug', 'kategori', 'tanggal', 'ringkas', 'isi', 'gambar'];
    protected $casts = ['tanggal' => 'date'];

    public const KATEGORI = ['Web Development', 'Database', 'Tips & Trick', 'Teknologi', 'Lainnya'];
}
'@
Tulis "app\Models\BlogArtikel.php" $f1

$f2 = @'
<?php

namespace App\Http\Controllers;

use App\Models\BlogArtikel;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BlogArtikelController extends Controller
{
    public function publik()
    {
        $artikel = BlogArtikel::orderByDesc('tanggal')->orderByDesc('id')->get();
        $kategori = array_values(array_intersect(BlogArtikel::KATEGORI, $artikel->pluck('kategori')->all()));

        return view('blog', compact('artikel', 'kategori'));
    }

    public function detail($slug)
    {
        $a = BlogArtikel::where('slug', $slug)->firstOrFail();

        return view('blog-detail', compact('a'));
    }

    public function index()
    {
        $artikel = BlogArtikel::orderByDesc('tanggal')->orderByDesc('id')->get();

        return view('admin.blog', compact('artikel'));
    }

    public function create()
    {
        return view('admin.blog-form', ['a' => new BlogArtikel(['tanggal' => now()])]);
    }

    public function store(Request $r)
    {
        $data = $this->data($r);
        $dasar = Str::slug($data['judul']) ?: 'artikel';
        $slug = $dasar;
        for ($i = 2; BlogArtikel::where('slug', $slug)->exists(); $i++) {
            $slug = $dasar . '-' . $i;
        }
        BlogArtikel::create($data + ['slug' => $slug]);

        return redirect()->route('admin.blog.index')->with('sukses', 'Artikel ditambahkan.');
    }

    public function edit($id)
    {
        return view('admin.blog-form', ['a' => BlogArtikel::findOrFail($id)]);
    }

    public function update(Request $r, $id)
    {
        $a = BlogArtikel::findOrFail($id);
        $lama = $a->gambar;
        $a->update($this->data($r));
        if ($a->gambar !== $lama) {
            $this->hapusGambar($lama);
        }

        return redirect()->route('admin.blog.index')->with('sukses', 'Artikel diperbarui.');
    }

    public function destroy($id)
    {
        $a = BlogArtikel::findOrFail($id);
        $this->hapusGambar($a->gambar);
        $a->delete();

        return redirect()->route('admin.blog.index')->with('sukses', 'Artikel dihapus.');
    }

    private function data(Request $r): array
    {
        $data = $r->validate([
            'judul' => 'required|max:200',
            'kategori' => 'required|in:' . implode(',', BlogArtikel::KATEGORI),
            'tanggal' => 'required|date',
            'ringkas' => 'required|max:300',
            'isi' => 'required',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);
        unset($data['gambar']);
        if ($r->hasFile('gambar')) {
            $file = $r->file('gambar');
            $nama = Str::random(20) . '.' . $file->extension();
            $file->move(public_path('img/blog'), $nama);
            $data['gambar'] = $nama;
        }

        return $data;
    }

    private function hapusGambar($nama): void
    {
        if ($nama && is_file(public_path('img/blog/' . $nama))) {
            unlink(public_path('img/blog/' . $nama));
        }
    }
}
'@
Tulis "app\Http\Controllers\BlogArtikelController.php" $f2

$f3 = @'
<?php

use App\Http\Controllers\BlogArtikelController as Blog;
use Illuminate\Support\Facades\Route;

Route::get('/blog', [Blog::class, 'publik'])->name('__NAMA__');
Route::get('/blog/{slug}', [Blog::class, 'detail'])->name('blog.detail');

// pakai pengaman yang sama dengan halaman admin lain
$acuan = collect(Route::getRoutes()->getRoutes())->first(fn ($r) => $r->getName() === 'admin.pesan');
$pengaman = array_values(array_unique(array_merge($acuan ? $acuan->middleware() : ['web'], ['auth'])));

Route::middleware($pengaman)->prefix('admin/blog')->name('admin.blog.')->group(function () {
    Route::get('/', [Blog::class, 'index'])->name('index');
    Route::get('/tambah', [Blog::class, 'create'])->name('create');
    Route::post('/', [Blog::class, 'store'])->name('store');
    Route::get('/{id}/edit', [Blog::class, 'edit'])->name('edit');
    Route::put('/{id}', [Blog::class, 'update'])->name('update');
    Route::delete('/{id}', [Blog::class, 'destroy'])->name('destroy');
});
'@
Tulis "routes\blog.php" $f3.Replace('__NAMA__', $nama)

$f4 = @'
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
@endsection
'@
Tulis "resources\views\blog.blade.php" $f4

$f5 = @'
@extends('layout')
@section('judul', $a->judul)
@push('gaya')
<style>
.hal{background:var(--bg);color:var(--teks);padding:36px 0 60px;min-height:100vh}
.baca{max-width:720px;margin:0 auto}
.baca h1{font-size:clamp(1.8rem,4vw,2.8rem);font-weight:800;margin:10px 0 18px}
.baca small{color:var(--redup)} .baca a{color:var(--blue);font-weight:600;text-decoration:none}
.baca img{width:100%;border-radius:16px;margin-bottom:22px}
.teksArtikel{line-height:1.8;overflow-wrap:break-word}
</style>
@endpush

@section('isi')
<div class="hal"><div class="wrap"><article class="baca">
  <a href="{{ url('/blog') }}">Kembali ke Blog</a>
  <h1>{{ $a->judul }}</h1>
  <p><small>{{ $a->kategori }}, {{ $a->tanggal->locale('id')->translatedFormat('j F Y') }}</small></p>
  @if ($a->gambar)<img src="{{ asset('img/blog/' . $a->gambar) }}" alt="{{ $a->judul }}">@endif
  <div class="teksArtikel">{!! nl2br(e($a->isi)) !!}</div>
</article></div></div>
@endsection
'@
Tulis "resources\views\blog-detail.blade.php" $f5

$f6 = @'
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
'@
Tulis "resources\views\admin\blog.blade.php" $f6

$f7 = @'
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
'@
Tulis "resources\views\admin\blog-form.blade.php" $f7

# daftarkan route
$web = Join-Path (Get-Location).Path "routes\web.php"
$teks = [IO.File]::ReadAllText($web)
if ($teks -notmatch "blog\.php") {
    Copy-Item $web "$web.bak-blog"
    [IO.File]::WriteAllText($web, $teks.TrimEnd() + "`r`n`r`nrequire __DIR__.'/blog.php';`r`n", $utf8)
}

php artisan migrate --force --path=database/migrations/2026_12_28_000000_create_blog_artikel_table.php
if ($LASTEXITCODE -ne 0) { Write-Host "Migrasi gagal. Kirim screenshot pesan di atas." -ForegroundColor Red; return }

# menu Blog di sidebar admin (ditambah setelah tabel jadi)
$layout = Join-Path (Get-Location).Path "resources\views\admin\layout.blade.php"
$teks = [IO.File]::ReadAllText($layout)
if ($teks -notmatch "admin\.blog\.index") {
    $cari = "['admin.pesan','admin.pesan','mdi-email','Pesan'],"
    if ($teks.Contains($cari)) {
        [IO.File]::WriteAllText($layout, $teks.Replace($cari, $cari + "['admin.blog.index','admin.blog.*','mdi-newspaper','Blog'],"), $utf8)
    } else {
        Write-Host "Menu sidebar tidak bisa ditambah otomatis. Buka /admin/blog langsung." -ForegroundColor Yellow
    }
}

php artisan view:clear
php artisan route:clear
Write-Host "Selesai. Buka /blog dan /admin/blog" -ForegroundColor Green
