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