<style>
/* Jarak tombol "Tambah proyek" dengan kartu tabel */


/* HP: hamburger beranimasi jadi X */
@media (max-width: 767px) {
    html body header.topbar .navbar-header .nav-toggler i {
        position: relative; display: inline-block !important; width: 22px; height: 16px;
        font-size: 0 !important; line-height: 0 !important; vertical-align: middle; color: #fff !important;
        background: linear-gradient(currentColor, currentColor) center / 100% 2px no-repeat !important;
        transition: background-size .3s ease;
    }
    html body header.topbar .navbar-header .nav-toggler i::before,
    html body header.topbar .navbar-header .nav-toggler i::after {
        content: "" !important; position: absolute; left: 0; width: 100%; height: 2px;
        border-radius: 2px; background: currentColor;
        transition: top .3s ease, transform .45s cubic-bezier(.65, 0, .35, 1);
    }
    html body header.topbar .navbar-header .nav-toggler i::before { top: 0; }
    html body header.topbar .navbar-header .nav-toggler i::after { top: 14px; }
    html body #main-wrapper.show-sidebar header.topbar .nav-toggler i { background-size: 0 2px !important; }
    html body #main-wrapper.show-sidebar header.topbar .nav-toggler i::before { top: 7px; transform: rotate(45deg); }
    html body #main-wrapper.show-sidebar header.topbar .nav-toggler i::after { top: 7px; transform: rotate(-45deg); }
    html body #main-wrapper.show-sidebar header.topbar .topbartoggler { pointer-events: none !important; opacity: .35; }
    .page-wrapper .container-fluid h1,
    .page-wrapper .container-fluid h2 { font-size: 24px; }
    .page-wrapper .card .table td,
    .page-wrapper .card .table th { white-space: nowrap; }
}
</style>
<script>
(function () {
    var wrap = document.getElementById('main-wrapper');
    var header = document.querySelector('header.topbar .navbar-header');
    var box = document.querySelector('header.topbar .navbar-collapse');
    var side = document.querySelector('.left-sidebar');
    var burger = document.querySelector('header.topbar .nav-toggler');
    if (!wrap || !header || !box || !side || !burger) return;

    var dots = header.querySelector('.topbartoggler');
    if (!dots) {
        dots = document.createElement('a');
        dots.className = 'topbartoggler d-block d-md-none';
        dots.href = 'javascript:void(0)';
        dots.setAttribute('aria-label', 'Notifikasi dan akun');
        dots.innerHTML = '<i class="ti-more"></i>';
        header.appendChild(dots);
    }

    var bar = document.querySelector('header.topbar');
    function ukur() { document.documentElement.style.setProperty('--topbar-h', bar.offsetHeight + 'px'); }
    ukur();
    window.addEventListener('resize', ukur);
    window.addEventListener('load', ukur);

    function tutupKartu() {
        box.classList.remove('dd-buka');
        var notif = document.getElementById('notifDropdown');
        if (notif) notif.classList.remove('show');
    }

    dots.addEventListener('click', function (e) {
        e.preventDefault();
        e.stopPropagation();
        if (box.classList.contains('dd-buka')) tutupKartu();
        else box.classList.add('dd-buka');
    });

    document.addEventListener('click', function (e) {
        if (window.innerWidth > 767) return;
        if (burger.contains(e.target)) { tutupKartu(); return; }
        if (wrap.classList.contains('show-sidebar') && !side.contains(e.target)) {
            e.preventDefault();
            e.stopPropagation();
            burger.click();
            return;
        }
        if (!box.contains(e.target) && !dots.contains(e.target)) tutupKartu();
    }, true);
})();
</script>
<!-- FIX-HP-2 -->
<style>
@media (max-width: 767px) {
    .navbar-header::before, .navbar-header::after,
    .navbar-brand::before, .navbar-brand::after,
    .navbar-brand .logo-text::before, .navbar-brand .logo-text::after { content: none !important; }
    header.topbar .navbar-brand .logo-text { font-size: 15px; white-space: nowrap; }
    .page-wrapper .card-body { overflow-x: auto !important; }
    .page-wrapper .card table { display: table !important; width: 100% !important; min-width: 480px; }
}
</style>
<script>
(function () {
    function rapikan() {
        document.querySelectorAll('.page-wrapper a, .page-wrapper button').forEach(function (el) {
            if (el.textContent.indexOf('Tambah proyek') > -1) {
                el.style.setProperty('display', 'inline-block', 'important');
                el.style.setProperty('margin-bottom', '20px', 'important');
            }
        });
        var header = document.querySelector('header.topbar');
        var jalan = document.createTreeWalker(header, NodeFilter.SHOW_TEXT);
        var teks;
        while ((teks = jalan.nextNode())) {
            teks.nodeValue = teks.nodeValue.replace('BSI Cyber Store', '');
        }
    }
    rapikan();
    window.addEventListener('load', rapikan);
})();
</script>

