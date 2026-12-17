var kode = document.getElementById('kode-transaksi').value;
var statusAwal = document.getElementById('status-awal').value;

function cekStatus() {
    fetch('proses/cek_status.php?kode=' + encodeURIComponent(kode))
        .then(function (respon) {
            return respon.json();
        })
        .then(function (data) {
            if (data.status != 'pending') {
                location.reload();
            }
        });
}

if (statusAwal == 'pending') {
    setInterval(cekStatus, 5000);
}

var tombolSalinVA = document.getElementById('tombol-salin-va');
var kodeVA = document.getElementById('kode-va');

if (tombolSalinVA && kodeVA) {
    tombolSalinVA.addEventListener('click', function () {
        function tandaiBerhasil() {
            tombolSalinVA.textContent = 'Tersalin!';
            setTimeout(function () {
                tombolSalinVA.textContent = 'Salin Kode VA';
            }, 1500);
        }

        var nomorVA = kodeVA.textContent.trim();

        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(nomorVA).then(tandaiBerhasil);
        } else {
            var kolomSementara = document.createElement('textarea');
            kolomSementara.value = nomorVA;
            kolomSementara.style.position = 'fixed';
            kolomSementara.style.opacity = '0';
            document.body.appendChild(kolomSementara);
            kolomSementara.select();
            document.execCommand('copy');
            document.body.removeChild(kolomSementara);
            tandaiBerhasil();
        }
    });
}
