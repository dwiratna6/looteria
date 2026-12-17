var kartuPaket = document.querySelectorAll('.kartu-paket');
var tombolMetode = document.querySelectorAll('.tombol-metode');
var kolomJumlah = document.getElementById('jumlah_beli');
var teksTotal = document.getElementById('total-teks');
var kolomVoucher = document.getElementById('kode_voucher');
var tombolVoucher = document.getElementById('tombol-voucher');
var pesanVoucher = document.getElementById('pesan-voucher');
var barisDiskon = document.getElementById('baris-diskon');
var teksDiskon = document.getElementById('diskon-teks');
var kolomId = document.getElementById('id_pemain');
var tombolTempel = document.getElementById('tombol-tempel');

function formatRupiah(angka) {
    return 'IDR ' + angka.toLocaleString('id-ID');
}

function ambilJumlah() {
    var jumlah = parseInt(kolomJumlah.value);
    if (isNaN(jumlah) || jumlah < 1) {
        jumlah = 1;
    }
    if (jumlah > 99) {
        jumlah = 99;
    }
    return jumlah;
}

function ambilPaket() {
    return document.querySelector('input[name="produk_id"]:checked');
}

function tampilkanTotal(subtotal, diskon) {
    teksTotal.textContent = formatRupiah(subtotal - diskon);
    if (diskon > 0) {
        barisDiskon.hidden = false;
        teksDiskon.textContent = '- ' + formatRupiah(diskon);
    } else {
        barisDiskon.hidden = true;
    }
}

function tampilkanPesanVoucher(teks, berhasil) {
    pesanVoucher.textContent = teks;
    pesanVoucher.className = 'kecil mb-0 mt-1';
    if (teks != '') {
        if (berhasil) {
            pesanVoucher.classList.add('pesan-ok');
        } else {
            pesanVoucher.classList.add('pesan-salah');
        }
    }
}

function hitungTotal() {
    var terpilih = ambilPaket();
    var harga = 0;
    if (terpilih) {
        harga = parseInt(terpilih.dataset.harga);
    }
    tampilkanTotal(harga * ambilJumlah(), 0);

    if (kolomVoucher.value.trim() != '') {
        cekVoucher();
    }
}

function cekVoucher() {
    var terpilih = ambilPaket();
    var kode = kolomVoucher.value.trim();

    if (kode == '') {
        tampilkanPesanVoucher('Isi kode voucher dulu', false);
        return;
    }
    if (!terpilih) {
        tampilkanPesanVoucher('Pilih paket terlebih dahulu', false);
        return;
    }

    var alamat = 'proses/cek_voucher.php?kode=' + encodeURIComponent(kode) +
        '&produk_id=' + terpilih.value + '&jumlah_beli=' + ambilJumlah();

    fetch(alamat)
        .then(function (respon) {
            return respon.json();
        })
        .then(function (data) {
            if (data.ok) {
                tampilkanPesanVoucher(data.pesan + '. Hemat ' + formatRupiah(data.diskon), true);
                tampilkanTotal(data.subtotal, data.diskon);
            } else {
                tampilkanPesanVoucher(data.pesan, false);
                tampilkanTotal(data.subtotal, 0);
            }
        });
}

for (var i = 0; i < kartuPaket.length; i++) {
    kartuPaket[i].addEventListener('click', function () {
        for (var a = 0; a < kartuPaket.length; a++) {
            kartuPaket[a].classList.remove('dipilih');
        }
        this.classList.add('dipilih');
        setTimeout(hitungTotal, 0);
    });
}

for (var j = 0; j < tombolMetode.length; j++) {
    tombolMetode[j].addEventListener('click', function () {
        for (var b = 0; b < tombolMetode.length; b++) {
            tombolMetode[b].classList.remove('dipilih');
        }
        this.classList.add('dipilih');
    });
}

document.getElementById('kurang').addEventListener('click', function () {
    var jumlah = ambilJumlah();
    if (jumlah > 1) {
        kolomJumlah.value = jumlah - 1;
    }
    hitungTotal();
});
document.getElementById('tambah').addEventListener('click', function () {
    var jumlah = ambilJumlah();
    if (jumlah < 99) {
        kolomJumlah.value = jumlah + 1;
    }
    hitungTotal();
});
kolomJumlah.addEventListener('input', hitungTotal);

tombolVoucher.addEventListener('click', cekVoucher);
kolomVoucher.addEventListener('keydown', function (event) {
    if (event.key == 'Enter') {
        event.preventDefault();
        cekVoucher();
    }
});
kolomVoucher.addEventListener('input', function () {
    if (kolomVoucher.value.trim() == '') {
        tampilkanPesanVoucher('', false);
        hitungTotal();
    }
});

tombolTempel.addEventListener('click', function () {
    var pesanGagal = 'Browser tidak mengizinkan tempel otomatis. Klik kolom ID lalu tekan Ctrl+V.';

    if (navigator.clipboard && navigator.clipboard.readText) {
        navigator.clipboard.readText()
            .then(function (teks) {
                kolomId.value = teks.trim();
                kolomId.focus();
            })
            .catch(function () {
                alert(pesanGagal);
            });
    } else {
        alert(pesanGagal);
    }
});

hitungTotal();
