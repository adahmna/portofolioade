<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\Project;
use Illuminate\Http\Request;

class PortofolioController extends Controller
{
    public function index()
    {
        return view('beranda', [
            'projects' => Project::latest('id')->get()
        ]);
    }

    public function show(Project $project)
    {
        return view('detail', compact('project'));
    }

    public function kirim(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:100',
            'email' => 'required|email|max:150',
            'telepon' => 'required|string|max:20',
            'pesan' => 'required|string|max:2000',
        ]);

        Message::create([
            'nama' => $data['nama'],
            'email' => $data['email'],
            'telepon' => $data['telepon'],
            'pesan' => $data['pesan'],
        ]);

        return redirect()
            ->route('kontak.halaman')
            ->with('sukses', 'Pesan terkirim.');
    }
}