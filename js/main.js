var tombol = document.getElementById('tombol-musik');
var ikon = document.getElementById('ikon-musik');
var base = document.body.dataset.base || '';
var musik = new Audio(base + 'assets/audio/bgm.mp3');
musik.loop = true;

function tampilkanStatus(menyala) {
    if (menyala) {
        ikon.src = base + 'assets/icon_musik_on.png';
        tombol.setAttribute('aria-pressed', 'true');
        tombol.title = 'Matikan musik';
    } else {
        ikon.src = base + 'assets/icon_musik_off.png';
        tombol.setAttribute('aria-pressed', 'false');
        tombol.title = 'Putar musik';
    }
}

tombol.addEventListener('click', function () {
    if (musik.paused) {
        tampilkanStatus(true);
        localStorage.setItem('musik-status', '1');
        musik.play().catch(function () {
            tampilkanStatus(false);
            localStorage.setItem('musik-status', '0');
            alert('Musik tidak bisa diputar');
        });
    } else {
        musik.pause();
        localStorage.setItem('musik-status', '0');
        tampilkanStatus(false);
    }
});

musik.addEventListener('timeupdate', function () {
    localStorage.setItem('musik-posisi', musik.currentTime);
});

if (localStorage.getItem('musik-status') == '1') {
    tampilkanStatus(true);

    musik.addEventListener('loadedmetadata', function () {
        var posisi = parseFloat(localStorage.getItem('musik-posisi')) || 0;
        musik.currentTime = posisi % musik.duration;
    });

    musik.play().catch(function () {
        tampilkanStatus(false);
    });
} else {
    tampilkanStatus(false);
}
