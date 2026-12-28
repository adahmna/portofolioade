<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    public function login(Request $r)
    {
        $data = $r->validate(['email' => 'required|email', 'password' => 'required']);
        $id = sha1(strtolower($data['email']));
        $cache = \Illuminate\Support\Facades\Cache::store();

        $sisa = (int) $cache->get("beku:$id", 0) - time();
        if ($sisa > 0) {
            return back()->withErrors(['email' => 'Akun dibekukan. Coba lagi dalam '.ceil($sisa / 60).' menit.'])->onlyInput('email');
        }

        if (Auth::attempt($data)) {
            $cache->forget("salah:$id");
            $cache->forget("pernah:$id");
            $r->session()->regenerate();

            return redirect()->route('admin.dashboard');
        }

        if ($cache->get("pernah:$id")) {
            return redirect()->route('login')->with('lupa', $data['email'])
                ->withErrors(['email' => 'Kata sandi masih salah. Silakan reset password.']);
        }

        $salah = (int) $cache->get("salah:$id", 0) + 1;
        if ($salah >= 3) {
            $cache->put("beku:$id", time() + 300, 300);
            $cache->put("pernah:$id", true, 86400);
            $cache->forget("salah:$id");

            return back()->withErrors(['email' => 'Salah 3 kali. Akun dibekukan selama 5 menit.'])->onlyInput('email');
        }
        $cache->put("salah:$id", $salah, 86400);

        return back()->withErrors(['email' => 'Email atau kata sandi salah. Sisa percobaan: '.(3 - $salah).'.'])->onlyInput('email');
    }

    public function logout(Request $r)
    {
        Auth::logout();
        $r->session()->invalidate();
        $r->session()->regenerateToken();

        return redirect()->route('login');
    }

    public function dashboard()
    {
        $grafik = collect(range(6, 0))->mapWithKeys(function ($i) {
            $hari = now()->subDays($i);

            return [$hari->format('d/m') => Message::whereDate('created_at', $hari)->count()];
        });

        return view('admin.dashboard', [
            'proyek' => Project::count(),
            'pesan' => Message::count(),
            'hariIni' => Message::whereDate('created_at', now())->count(),
            'grafik' => $grafik,
            'proyekBaru' => Project::latest('updated_at')->take(3)->get(),
            'pesanBaru' => Message::latest('id')->take(3)->get(),
        ]);
    }

    public function index()
    {
        return view('admin.proyek', ['projects' => Project::latest('id')->get()]);
    }

    public function create()
    {
        return view('admin.form', ['project' => new Project]);
    }

    public function edit(Project $project)
    {
        return view('admin.form', compact('project'));
    }

    public function store(Request $r)
    {
        return $this->simpan($r, new Project);
    }

    public function update(Request $r, Project $project)
    {
        return $this->simpan($r, $project);
    }

    private function simpan(Request $r, Project $p)
    {
        $data = $r->validate([
            'judul' => 'required|max:100',
            'teknologi' => 'required|max:150',
            'deskripsi' => 'required',
            'gambar' => 'nullable|mimes:jpg,jpeg|max:2048',
        ]);
        unset($data['gambar']);
        if (! $p->exists) {
            $slug = Str::slug($data['judul']) ?: 'proyek';
            $p->slug = Project::where('slug', $slug)->exists() ? $slug.'-'.time() : $slug;
        }
        $p->fill($data)->save();
        $r->file('gambar')?->move(public_path('proyek'), $p->slug.'.jpg');

        return redirect()->route('admin.proyek.index')->with('sukses', 'Proyek disimpan.');
    }

    public function destroy(Project $project)
    {
        $project->delete();

        return back()->with('sukses', 'Proyek dihapus.');
    }

    public function pesan()
    {
        return view('admin.pesan', ['messages' => Message::latest('id')->get()]);
    }

    public function hapusPesan(Message $message)
    {
        $message->delete();

        return back()->with('sukses', 'Pesan dihapus.');
    }
}
