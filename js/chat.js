var daftar = document.getElementById('daftar-pesan');
var form = document.getElementById('form-chat');
var isian = document.getElementById('isi-pesan');
var tombolKirim = document.getElementById('tombol-kirim');

var teman = daftar.dataset.teman;
var csrf = daftar.dataset.csrf;
var terakhir = 0;
var sedangAmbil = false;
var paksaBawah = true;

function tambahPesan(p) {
    var gelembung = document.createElement('div');
    gelembung.className = 'gelembung ' + (p.saya ? 'keluar' : 'masuk');

    var teks = document.createElement('div');
    teks.className = 'teks';
    teks.textContent = p.isi;

    var waktu = document.createElement('div');
    waktu.className = 'waktu';
    waktu.textContent = p.waktu;

    gelembung.appendChild(teks);
    gelembung.appendChild(waktu);
    daftar.appendChild(gelembung);
}

function ambilPesan() {
    if (sedangAmbil || document.hidden) {
        return;
    }
    sedangAmbil = true;

    fetch('proses/chat_ambil.php?teman=' + encodeURIComponent(teman) + '&setelah=' + terakhir)
        .then(function (r) { return r.json(); })
        .then(function (data) {
            if (!data.ok || data.pesan.length == 0) {
                return;
            }
            var dekatBawah = daftar.scrollHeight - daftar.scrollTop - daftar.clientHeight < 80;
            data.pesan.forEach(function (p) {
                tambahPesan(p);
                terakhir = p.id;
            });
            if (paksaBawah || dekatBawah) {
                daftar.scrollTop = daftar.scrollHeight;
                paksaBawah = false;
            }
        })
        .catch(function () {})
        .then(function () {
            sedangAmbil = false;
        });
}

form.addEventListener('submit', function (e) {
    e.preventDefault();
    var isi = isian.value.trim();
    if (isi == '') {
        return;
    }

    var data = new FormData();
    data.append('teman', teman);
    data.append('isi', isi);
    data.append('csrf', csrf);

    tombolKirim.disabled = true;
    fetch('proses/chat_kirim.php', { method: 'POST', body: data })
        .then(function (r) { return r.json(); })
        .then(function (hasil) {
            if (hasil.ok) {
                isian.value = '';
                paksaBawah = true;
                ambilPesan();
            } else {
                alert(hasil.pesan);
            }
        })
        .catch(function () {
            alert('Pesan gagal dikirim, coba lagi');
        })
        .then(function () {
            tombolKirim.disabled = false;
            isian.focus();
        });
});

ambilPesan();
setInterval(ambilPesan, 2500);
