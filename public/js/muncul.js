(function () {
    if (!('IntersectionObserver' in window) || !Element.prototype.animate) return;
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    var lewati = /^(SCRIPT|STYLE|TEMPLATE|NAV|HEADER|ASIDE|BR|LINK|NOSCRIPT)$/;
    var target = [];

    function telusuri(el, level) {
        Array.prototype.forEach.call(el.children, function (a) {
            if (lewati.test(a.tagName) || a.matches('.left-sidebar, .dx-rv, #pageLoader, .preloader, .modal')) return;
            var s = getComputedStyle(a);
            if (s.position === 'fixed' || s.position === 'absolute' || s.position === 'sticky') return;
            var kotak = s.display.indexOf('grid') > -1 || (s.display.indexOf('flex') > -1 && s.flexWrap === 'wrap');
            var besar = a.offsetHeight > window.innerHeight * 0.6;
            if (level < 8 && a.children.length && a.tagName !== 'TABLE' && a.tagName !== 'FORM' && (besar || (kotak && a.children.length > 1))) {
                telusuri(a, level + 1);
            } else if (s.display !== 'inline') {
                target.push(a);
            }
        });
    }

    var pengamat = new IntersectionObserver(function (daftar) {
        var urut = 0;
        daftar.forEach(function (d) {
            if (!d.isIntersecting) return;
            var el = d.target;
            pengamat.unobserve(el);
            var anim = el.animate(
                [{ opacity: 0, translate: '0 36px' }, { opacity: 1, translate: '0 0' }],
                { duration: 800, delay: Math.min(urut++ * 110, 440), easing: 'cubic-bezier(.22,1,.36,1)', fill: 'backwards' }
            );
            el.classList.remove('belum-muncul');
            anim.onfinish = function () { anim.cancel(); };
        });
    }, { rootMargin: '0px 0px -40px 0px' });

    function mulai() {
        var gaya = document.createElement('style');
        gaya.textContent = '.belum-muncul{opacity:0 !important}';
        document.head.appendChild(gaya);
        telusuri(document.querySelector('.page-wrapper') || document.body, 0);
        target.forEach(function (el) {
            el.classList.add('belum-muncul');
            pengamat.observe(el);
        });
    }

    if (document.readyState === 'complete') mulai();
    else window.addEventListener('load', mulai);
})();