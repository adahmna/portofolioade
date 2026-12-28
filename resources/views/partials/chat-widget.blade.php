<button type="button" id="cwTombol" aria-label="Buka chat" aria-expanded="false">
    <i class="bi bi-chat-dots-fill"></i><span id="cwTitik" hidden></span>
</button>

<div id="cwKotak" hidden>
    <div class="cw-atas">
        <div><b>Chat dengan Ade</b><small>Balasan muncul di sini</small></div>
        <button type="button" id="cwTutup" aria-label="Tutup chat">&times;</button>
    </div>
    <div id="cwIsi"><p class="cw-sapa">Halo! Ada yang bisa saya bantu?</p></div>
    <form id="cwForm">
        <input id="cwNama" placeholder="Nama kamu" maxlength="60" required>
        <div class="cw-baris">
            <input id="cwPesan" placeholder="Tulis pesan..." maxlength="1000" autocomplete="off" required>
            <button aria-label="Kirim"><i class="bi bi-send-fill"></i></button>
        </div>
        <small id="cwGalat" role="alert"></small>
    </form>
</div>

<style>
#cwTombol{position:fixed;right:20px;bottom:20px;z-index:60;width:58px;height:58px;border-radius:50%;border:0;background:#0b5cff;color:#fff;font-size:24px;cursor:pointer;box-shadow:0 8px 24px rgba(11,92,255,.45)}
#cwTitik{position:absolute;top:2px;right:2px;width:14px;height:14px;border-radius:50%;background:#ff4d4f;border:2px solid #fff}
#cwTitik[hidden],#cwKotak[hidden]{display:none}
#cwKotak{position:fixed;right:20px;bottom:90px;z-index:60;width:340px;max-width:calc(100vw - 40px);height:460px;max-height:calc(100vh - 110px);display:flex;flex-direction:column;background:#fff;color:#06102b;border-radius:18px;overflow:hidden;box-shadow:0 18px 50px rgba(0,0,0,.35)}
.cw-atas{display:flex;justify-content:space-between;align-items:center;padding:12px 16px;background:#0b5cff;color:#fff}
.cw-atas small{display:block;opacity:.85;font-size:12px}
.cw-atas button{background:none;border:0;color:#fff;font-size:26px;cursor:pointer}
#cwIsi{flex:1;overflow-y:auto;padding:14px;background:#eef3ff;display:flex;flex-direction:column;gap:8px}
#cwIsi p{margin:0;max-width:82%;padding:8px 12px;border-radius:14px;white-space:pre-wrap;overflow-wrap:anywhere;font-size:14px}
#cwIsi p small{display:block;font-size:10px;opacity:.6;text-align:right}
.cw-sapa,.cw-admin{align-self:flex-start;background:#fff;border-bottom-left-radius:4px!important}
.cw-pengunjung{align-self:flex-end;background:#0b5cff;color:#fff;border-bottom-right-radius:4px!important}
#cwForm{padding:10px;display:flex;flex-direction:column;gap:6px}
#cwForm input{width:100%;min-width:0;padding:9px 12px;border:1px solid #c9d9fb;border-radius:20px;font:16px Inter,sans-serif}
.cw-baris{display:flex;gap:6px}
.cw-baris button{flex:none;width:42px;border:0;border-radius:50%;background:#0b5cff;color:#fff;cursor:pointer}
#cwGalat{color:#d4380d}
</style>

<script>
(function () {
    var url = @json(url('chat/pesan')), token = @json(csrf_token());
    var $ = function (id) { return document.getElementById(id); };
    var kotak = $('cwKotak'), isi = $('cwIsi'), nama = $('cwNama'), pesan = $('cwPesan');
    var terakhir = 0, sibuk = false, punyaChat = false;

    function simpanan(k, v) {
        try {
            if (v === undefined) return +localStorage.getItem(k) || 0;
            localStorage.setItem(k, v);
        } catch (e) { return 0; }
    }

    function tampil(p) {
        var el = document.createElement('p'), jam = document.createElement('small');
        el.className = 'cw-' + p.dari;
        el.textContent = p.isi;
        jam.textContent = new Date(p.waktu).toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
        el.appendChild(jam);
        isi.appendChild(el);
        isi.scrollTop = isi.scrollHeight;
    }

    function ambil() {
        if (sibuk) return Promise.resolve();
        sibuk = true;
        return fetch(url + '?setelah=' + terakhir, { headers: { Accept: 'application/json' } })
            .then(function (r) { if (!r.ok) throw r; return r.json(); })
            .then(function (d) {
                punyaChat = d.ada;
                nama.hidden = d.ada;
                nama.required = !d.ada;
                d.pesan.forEach(function (p) {
                    terakhir = p.id;
                    tampil(p);
                    if (p.dari === 'admin' && p.id > simpanan('cw-dibaca') && kotak.hidden) $('cwTitik').hidden = false;
                });
                if (!kotak.hidden) { simpanan('cw-dibaca', terakhir); isi.scrollTop = isi.scrollHeight; }
            })
            .catch(function () {})
            .then(function () { sibuk = false; });
    }

    function buka(ya) {
        kotak.hidden = !ya;
        $('cwTombol').setAttribute('aria-expanded', ya);
        if (ya) {
            $('cwTitik').hidden = true;
            simpanan('cw-dibaca', terakhir);
            ambil();
            isi.scrollTop = isi.scrollHeight;
        }
    }

    $('cwTombol').onclick = function () { buka(kotak.hidden); };
    $('cwTutup').onclick = function () { buka(false); };

    $('cwForm').onsubmit = function (e) {
        e.preventDefault();
        var tombol = this.querySelector('button'), teks = pesan.value.trim();
        if (!teks || tombol.disabled) return;
        tombol.disabled = true;
        $('cwGalat').textContent = '';
        fetch(url, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': token },
            body: JSON.stringify({ nama: nama.value.trim(), isi: teks })
        })
            .then(function (r) {
                if (!r.ok) throw r.status;
                pesan.value = '';
                return ambil();
            })
            .catch(function (s) {
                $('cwGalat').textContent = s === 429 ? 'Terlalu cepat, tunggu sebentar.'
                    : s === 419 ? 'Sesi habis, muat ulang halaman.' : 'Pesan gagal dikirim, coba lagi.';
            })
            .then(function () { tombol.disabled = false; });
    };

    // cek balasan: tiap 5 detik saat terbuka, tiap 30 detik saat tertutup
    var hitung = 0;
    setInterval(function () {
        hitung++;
        if (document.hidden) return;
        if (!kotak.hidden || (punyaChat && hitung % 6 === 0)) ambil();
    }, 5000);
    ambil();
})();
</script>
