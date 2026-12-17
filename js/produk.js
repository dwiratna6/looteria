var pilihIkon = document.getElementById('gambar');
var unggahIkon = document.getElementById('ikon');
var cuplikan = document.getElementById('cuplikan-ikon');

var base = document.body.dataset.base || '';

function tampilkanDariDaftar() {
    cuplikan.src = base + 'assets/' + pilihIkon.value;
    unggahIkon.value = '';
}

pilihIkon.addEventListener('change', tampilkanDariDaftar);

unggahIkon.addEventListener('change', function () {
    if (unggahIkon.files.length > 0) {
        cuplikan.src = URL.createObjectURL(unggahIkon.files[0]);
    } else {
        tampilkanDariDaftar();
    }
});

tampilkanDariDaftar();
