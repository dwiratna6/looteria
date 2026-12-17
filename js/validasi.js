var tombolRole = document.querySelectorAll('.tombol-role');
var inputRole = document.getElementById('role');

for (var i = 0; i < tombolRole.length; i++) {
    tombolRole[i].addEventListener('click', function () {
        for (var j = 0; j < tombolRole.length; j++) {
            tombolRole[j].classList.remove('aktif');
        }
        this.classList.add('aktif');
        inputRole.value = this.getAttribute('data-role');
        cekEmail();
    });
}

var kolomEmail = document.getElementById('email');

function emailWajibGmail() {
    return !inputRole || inputRole.value != 'admin';
}

function cekEmail() {
    if (!kolomEmail) {
        return;
    }
    var alamat = kolomEmail.value.trim().toLowerCase();
    if (emailWajibGmail() && kolomEmail.value != '' && alamat.slice(-10) != '@gmail.com') {
        kolomEmail.setCustomValidity('Akun User wajib memakai email @gmail.com, contoh: nama@gmail.com');
    } else {
        kolomEmail.setCustomValidity('');
    }
}

if (kolomEmail) {
    kolomEmail.addEventListener('input', cekEmail);
    cekEmail();
}

var kolomPassword = document.querySelector('input[name="password"][minlength]');
if (kolomPassword) {
    kolomPassword.addEventListener('input', function () {
        if (kolomPassword.value.length > 0 && kolomPassword.value.length < 8) {
            kolomPassword.setCustomValidity('Kata sandi minimal 8 karakter.');
        } else {
            kolomPassword.setCustomValidity('');
        }
    });
}
