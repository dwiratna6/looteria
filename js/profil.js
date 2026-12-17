var jendela = document.getElementById('modal-pengaturan');
var menu = document.getElementById('menu-pengaturan');
var judulJendela = document.getElementById('judul-pengaturan');
var semuaIsi = document.querySelectorAll('.isi-pengaturan');
var tombolPilih = document.querySelectorAll('[data-pilih]');
var tombolKembali = document.querySelectorAll('.tombol-kembali');

function tampilkanMenu() {
    menu.classList.remove('d-none');
    for (var i = 0; i < semuaIsi.length; i++) {
        semuaIsi[i].classList.add('d-none');
    }
    judulJendela.textContent = 'Pengaturan Akun';
}

for (var a = 0; a < tombolPilih.length; a++) {
    tombolPilih[a].addEventListener('click', function () {
        var pilihan = this.dataset.pilih;
        menu.classList.add('d-none');
        for (var b = 0; b < semuaIsi.length; b++) {
            semuaIsi[b].classList.add('d-none');
        }
        document.getElementById('isi-' + pilihan).classList.remove('d-none');
        judulJendela.textContent = this.firstChild.textContent.trim();
    });
}

for (var c = 0; c < tombolKembali.length; c++) {
    tombolKembali[c].addEventListener('click', tampilkanMenu);
}

jendela.addEventListener('hidden.bs.modal', tampilkanMenu);

var tombolSalin = document.getElementById('tombol-salin');
var kolomId = document.getElementById('id-pemain');

tombolSalin.addEventListener('click', function () {
    function tandaiBerhasil() {
        tombolSalin.textContent = 'Tersalin!';
        setTimeout(function () {
            tombolSalin.textContent = 'Salin';
        }, 1500);
    }

    if (navigator.clipboard && window.isSecureContext) {
        navigator.clipboard.writeText(kolomId.value).then(tandaiBerhasil);
    } else {
        kolomId.select();
        document.execCommand('copy');
        tandaiBerhasil();
    }
});
