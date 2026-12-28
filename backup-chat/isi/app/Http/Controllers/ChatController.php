<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ChatController extends Controller
{
    /* ---------- PENGUNJUNG ---------- */

    public function ambil(Request $request)
    {
        $chat = $this->chatPengunjung($request);

        return response()->json([
            'ada'   => (bool) $chat,
            'pesan' => $chat ? $this->daftarPesan($chat->id, (int) $request->query('setelah', 0)) : [],
        ]);
    }

    public function kirim(Request $request)
    {
        $chat = $this->chatPengunjung($request);

        $data = $request->validate([
            'nama' => [$chat ? 'nullable' : 'required', 'string', 'max:60'],
            'isi'  => ['required', 'string', 'max:1000'],
        ]);

        if ($chat) {
            $id = $chat->id;
        } else {
            $token = Str::random(40);
            $id = DB::table('chats')->insertGetId([
                'token' => $token, 'nama' => $data['nama'],
                'created_at' => now(), 'updated_at' => now(),
            ]);
            // pengunjung dikenali lewat cookie selama 30 hari
            cookie()->queue('chat_token', $token, 60 * 24 * 30);
        }

        $this->simpan($id, 'pengunjung', $data['isi']);

        return response()->json(['ok' => true]);
    }

    /* ---------- ADMIN ---------- */

    public function index()
    {
        return view('admin.chat');
    }

    public function daftar()
    {
        $chats = DB::table('chats')->orderByDesc('updated_at')->limit(100)->get(['id', 'nama']);

        $belum = DB::table('chat_pesan')
            ->where('dari', 'pengunjung')->where('dibaca', 0)
            ->selectRaw('chat_id, COUNT(*) AS jumlah')
            ->groupBy('chat_id')->pluck('jumlah', 'chat_id');

        return response()->json($chats->map(function ($c) use ($belum) {
            return ['id' => $c->id, 'nama' => $c->nama, 'belum' => (int) ($belum[$c->id] ?? 0)];
        }));
    }

    public function lihat(Request $request, $id)
    {
        abort_unless(DB::table('chats')->where('id', $id)->exists(), 404);

        DB::table('chat_pesan')->where('chat_id', $id)->where('dari', 'pengunjung')->update(['dibaca' => 1]);

        return response()->json($this->daftarPesan($id, (int) $request->query('setelah', 0)));
    }

    public function balas(Request $request, $id)
    {
        abort_unless(DB::table('chats')->where('id', $id)->exists(), 404);

        $data = $request->validate(['isi' => ['required', 'string', 'max:1000']]);
        $this->simpan($id, 'admin', $data['isi']);

        return response()->json(['ok' => true]);
    }

    public function hapus($id)
    {
        DB::table('chat_pesan')->where('chat_id', $id)->delete();
        DB::table('chats')->where('id', $id)->delete();

        return response()->json(['ok' => true]);
    }

    /* ---------- BANTUAN ---------- */

    private function chatPengunjung(Request $request)
    {
        $token = $request->cookie('chat_token');

        return $token ? DB::table('chats')->where('token', $token)->first() : null;
    }

    private function simpan($chatId, $dari, $isi)
    {
        DB::table('chat_pesan')->insert([
            'chat_id' => $chatId, 'dari' => $dari, 'isi' => $isi, 'created_at' => now(),
        ]);
        DB::table('chats')->where('id', $chatId)->update(['updated_at' => now()]);
    }

    private function daftarPesan($chatId, $setelah)
    {
        return DB::table('chat_pesan')
            ->where('chat_id', $chatId)->where('id', '>', $setelah)
            ->orderBy('id')->limit(200)->get()
            ->map(function ($p) {
                return [
                    'id' => $p->id, 'dari' => $p->dari, 'isi' => $p->isi,
                    'waktu' => Carbon::parse($p->created_at)->toIso8601String(),
                ];
            });
    }
}
