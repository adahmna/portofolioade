(function () {
    var latar = document.querySelector('.auth-wrapper'), kartu = document.querySelector('.auth-box');
    if (!latar || !kartu) return;
    // kubus: ukuran, kiri %, atas %, durasi detik
    [[90,8,18,18],[50,20,70,13],[130,76,58,24],[60,86,14,15],[36,66,84,11],[44,30,8,16]].forEach(function (k) {
        var b = document.createElement('div');
        b.className = 'kubus';
        b.setAttribute('aria-hidden', 'true');
        b.style.cssText = '--u:' + k[0] + 'px;left:' + k[1] + '%;top:' + k[2] + '%;--t:' + k[3] + 's';
        b.innerHTML = '<i></i><i></i><i></i><i></i><i></i><i></i>';
        latar.appendChild(b);
    });
    if (matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    // kartu miring mengikuti mouse, diam saat sedang mengetik
    latar.addEventListener('mousemove', function (e) {
        if (kartu.contains(document.activeElement) && document.activeElement.tagName === 'INPUT') {
            kartu.style.transform = '';
            return;
        }
        var x = e.clientX / innerWidth - .5, y = e.clientY / innerHeight - .5;
        kartu.style.transform = 'rotateY(' + (x * 12) + 'deg) rotateX(' + (-y * 12) + 'deg)';
    });
    latar.addEventListener('mouseleave', function () { kartu.style.transform = ''; });
})();
