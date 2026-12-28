document.addEventListener('DOMContentLoaded', function () {
  var badge = Array.from(document.querySelectorAll('body span, body div, body sup, body b')).find(function (el) {
    var r = el.getBoundingClientRect();
    return !el.children.length && /^\d+$/.test(el.textContent.trim()) && r.width > 0 && r.top < 100;
  });
  if (!badge) return;
  var tombol = badge.closest('a,button,[data-toggle],[data-bs-toggle]') || badge.parentElement;
  var judul = Array.from(document.querySelectorAll('body *')).find(function (el) {
    return !el.children.length && el.textContent.indexOf('Pesan terbaru') > -1;
  });
  var tanda = judul ? judul.parentElement.parentElement.textContent.replace(/\s+/g, ' ').trim() : badge.textContent.trim();
  var jumlah = +badge.textContent.trim();
  var lama = null;
  try { lama = JSON.parse(localStorage.getItem('notif-dibaca')); } catch (e) {}
  if (lama) {
    if (lama.tanda === tanda) badge.style.display = 'none';
    else if (jumlah > lama.jumlah) badge.textContent = jumlah - lama.jumlah;
  }
  tombol.addEventListener('click', function () {
    badge.style.display = 'none';
    try { localStorage.setItem('notif-dibaca', JSON.stringify({ tanda: tanda, jumlah: jumlah })); } catch (e) {}
  });
});