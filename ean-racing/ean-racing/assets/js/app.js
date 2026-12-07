// Tab "Pilih Mode"
document.querySelectorAll('[data-mode]').forEach(function (b) {
  b.addEventListener('click', function () {
    document.querySelectorAll('[data-mode]').forEach(function (x) { x.classList.toggle('on', x === b); });
    document.querySelectorAll('.mcard').forEach(function (c) { c.classList.toggle('on', c.dataset.card === b.dataset.mode); });
  });
});
// Filter stok (Semua / Daily / Race)
var items = document.querySelectorAll('[data-kat]');
document.querySelectorAll('[data-filter]').forEach(function (b) {
  b.addEventListener('click', function () {
    var f = b.dataset.filter, n = 0;
    document.querySelectorAll('[data-filter]').forEach(function (x) { x.classList.toggle('on', x === b); });
    items.forEach(function (i) { var s = f === 'all' || i.dataset.kat === f; i.style.display = s ? '' : 'none'; if (s) n++; });
    var c = document.getElementById('cnt'); if (c) c.textContent = String(n).padStart(2, '0') + ' item';
  });
});
// Ringkasan booking real-time
var bf = document.getElementById('bookingForm');
if (bf) {
  var upd = function () {
    var v = function (n) { var r = bf.querySelector('input[name=' + n + ']:checked'); return r ? r.dataset.label || r.value : '-'; };
    document.getElementById('sMotor').textContent = v('jenis_motor');
    document.getElementById('sLayanan').textContent = v('id_layanan');
    document.getElementById('sWaktu').textContent = v('waktu');
    var t = bf.querySelector('[name=tanggal]').value; document.getElementById('sTanggal').textContent = t || '-';
  };
  bf.addEventListener('change', upd); upd();
}
