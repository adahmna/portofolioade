@extends('layouts.admin') {{-- samakan dengan baris @extends di halaman Pesan kamu --}}
@section('judul', 'Live Chat')
@section('isi')
<div class="lc-judul"><h1>Live Chat</h1></div>
<div class="lc">
    <div class="lc-daftar" id="lcDaftar"></div>
    <div class="lc-ruang">
        <div class="lc-atas">
            <b id="lcNama">Pilih percakapan</b>
            <button type="button" class="btn btn-danger btn-sm" id="lcHapus" hidden>Hapus</button>
        </div>
        <div class="lc-isi" id="lcIsi"></div>
        <form id="lcForm">
            <input class="form-control" id="lcPesan" placeholder="Tulis balasan..." maxlength="1000" autocomplete="off" disabled>
            <button class="btn btn-info" id="lcKirim" disabled>Kirim</button>
        </form>
    </div>
</div>

<style>
.lc-judul{margin:20px 0}
.lc{display:grid;grid-template-columns:260px 1fr;height:520px;background:#fff;border-radius:14px;overflow:hidden;box-shadow:0 6px 22px rgba(31,45,61,.08)}
.lc-daftar{overflow-y:auto;border-right:1px solid #eef1f6}
.lc-daftar button{display:flex;justify-content:space-between;align-items:center;width:100%;padding:14px 16px;border:0;border-bottom:1px solid #eef1f6;background:#fff;text-align:left;cursor:pointer}
.lc-daftar button.aktif{background:#e6f4fc}
.lc-daftar span{background:#ef5350;color:#fff;border-radius:20px;padding:0 8px;font-size:11px}
.lc-ruang{display:flex;flex-direction:column;min-width:0;min-height:0}
.lc-atas{display:flex;justify-content:space-between;align-items:center;padding:12px 16px;border-bottom:1px solid #eef1f6}
.lc-isi{flex:1;overflow-y:auto;padding:16px;background:#f5f7fb;display:flex;flex-direction:column;gap:8px}
.lc-isi p{margin:0;max-width:75%;padding:8px 12px;border-radius:14px;white-space:pre-wrap;overflow-wrap:anywhere}
.lc-isi p small{display:block;font-size:10px;opacity:.6;text-align:right}
.lc-isi .pengunjung{align-self:flex-start;background:#fff}
.lc-isi .admin{align-self:flex-end;background:#27a9e3;color:#fff}
#lcForm{display:flex;gap:8px;padding:10px}
@media(max-width:767px){.lc{grid-template-columns:1fr;grid-template-rows:160px 420px;height:auto}.lc-daftar{border-right:0;border-bottom:2px solid #eef1f6}}
</style>
@endsection

@push('scripts')
<script>
(function () {
    var dasar = @json(url('admin/chat')), token = @json(csrf_token());
    var $id = function (i) { return document.getElementById(i); };
    var aktif = null, terakhir = 0, sibuk = false;

    function minta(url, metode, data) {
        return fetch(url, {
            method: metode || 'GET',
            headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': token },
            body: data ? JSON.stringify(data) : undefined
        }).then(function (r) { if (!r.ok) throw r.status; return r.json(); });
    }

    function muatDaftar() {
        minta(dasar + '/daftar').then(function (list) {
            var d = $id('lcDaftar');
            d.textContent = list.length ? '' : 'Belum ada chat.';
            list.forEach(function (c) {
                var b = document.createElement('button');
                b.type = 'button';
                b.textContent = c.nama;
                if (c.id === aktif) b.className = 'aktif';
                if (c.belum && c.id !== aktif) {
                    var s = document.createElement('span');
                    s.textContent = c.belum;
                    b.appendChild(s);
                }
                b.onclick = function () { pilih(c); };
                d.appendChild(b);
            });
        }).catch(function () {});
    }

    function muatPesan() {
        if (!aktif || sibuk) return;
        var id = aktif;
        sibuk = true;
        minta(dasar + '/' + id + '?setelah=' + terakhir).then(function (list) {
            if (id !== aktif) return;
            var isi = $id('lcIsi');
            list.forEach(function (p) {
                var el = document.createElement('p'), jam = document.createElement('small');
                el.className = p.dari;
                el.textContent = p.isi;
                jam.textContent = new Date(p.waktu).toLocaleString('id-ID', { day: 'numeric', month: 'short', hour: '2-digit', minute: '2-digit' });
                el.appendChild(jam);
                isi.appendChild(el);
                terakhir = p.id;
            });
            if (list.length) isi.scrollTop = isi.scrollHeight;
        }).catch(function () {}).then(function () {
            sibuk = false;
            if (id !== aktif) muatPesan();
        });
    }

    function pilih(c) {
        aktif = c ? c.id : null;
        terakhir = 0;
        $id('lcIsi').textContent = '';
        $id('lcNama').textContent = c ? c.nama : 'Pilih percakapan';
        $id('lcHapus').hidden = !c;
        $id('lcPesan').disabled = $id('lcKirim').disabled = !c;
        muatPesan();
        muatDaftar();
    }

    $id('lcForm').onsubmit = function (e) {
        e.preventDefault();
        var teks = $id('lcPesan').value.trim();
        if (!teks || !aktif || $id('lcKirim').disabled) return;
        $id('lcKirim').disabled = true;
        minta(dasar + '/' + aktif, 'POST', { isi: teks })
            .then(function () { $id('lcPesan').value = ''; muatPesan(); })
            .catch(function () { alert('Balasan gagal dikirim. Coba muat ulang halaman.'); })
            .then(function () { $id('lcKirim').disabled = false; });
    };

    $id('lcHapus').onclick = function () {
        if (!confirm('Hapus percakapan ini?')) return;
        minta(dasar + '/' + aktif, 'DELETE').then(function () { pilih(null); });
    };

    muatDaftar();
    var n = 0;
    setInterval(function () {
        if (document.hidden) return;
        muatPesan();
        if (++n % 2 === 0) muatDaftar();
    }, 5000);
})();
</script>
@endpush
