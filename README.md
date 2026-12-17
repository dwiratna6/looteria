# Looteria

Marketplace game bertema pixel. Pemain menjelajah, membeli, dan mengunduh game. Developer mengunggah game (disetujui admin lebih dulu) dan menjual mata uang serta item untuk game masing-masing.
Proyek akhir mata kuliah Pemrograman Berbasis Platform (PBP).

Game contoh: **Gacharia** (mata uang **Starpix**), **Zafkiel** (mata uang **Starex**), dan **Wedream** (mata uang **Stardream**). Starpix hanya berlaku di Gacharia, Starex hanya di Zafkiel, Stardream hanya di Wedream. Game lain menambahkan mata uang dan itemnya sendiri.

## Fitur
- Login dan register (pilihan masuk sebagai User atau Admin). Akun User wajib memakai email @gmail.com, baik saat mendaftar maupun saat masuk; admin bebas
- Profil: tombol gear untuk pengaturan akun (ganti nama, ganti kata sandi, hapus akun) dan tombol Salin ID. Di Top-up ada tombol Tempel untuk mengisi ID
- Katalog game dengan filter kategori, genre, platform, dan harga (gratis, berbayar, bayar sesukamu), plus pencarian
- Detail game, perpustakaan, dan unduhan (hanya untuk pemilik game). Game berbayar hanya bisa diunduh setelah membayar; pemilik game dan admin mendapat tombol unduh khusus supaya jelas jalurnya berbeda
- Menu Top-up di navbar membuka halaman Pilih Game: kartu game (cover, kategori, harga) yang menjual mata uang atau item. Klik salah satu kartu untuk masuk ke halaman top-up game itu
- Developer bisa memilih ikon produk dari daftar (otomatis membaca folder `assets/`, termasuk ikon Starex dan Stardream) atau mengunggah gambar sendiri (PNG/JPG maks 2 MB) lewat form Tambah produk
- Top-up mata uang game dan pembelian item per game, boleh lebih dari satu (1 sampai 99)
- ID pemain saat top-up harus sama persis dengan ID Looteria di Profil
- Pembayaran otomatis lewat Midtrans, dua metode: **QRIS** (kode QR dipindai lewat HP) dan **Bank** (Virtual Account BCA). Pembayaran Bank punya tombol **Salin Kode VA** untuk menyalin nomor Virtual Account ke clipboard (klik nomornya juga langsung menyeleksi semua). Status pembayaran hanya berubah berdasarkan Midtrans.
- Voucher diskon di Top-up (contoh kode: `GACHA10`, diskon 10%). Admin membuat voucher di menu Admin > Voucher: persen atau nominal, minimal belanja, kuota, dan masa berlaku. Potongan dicek ulang di server
- Riwayat transaksi
- Teman dan Chat: tambah teman lewat ID Looteria (kirim, terima, tolak, batalkan, hapus), lalu chat 1-lawan-1 hanya dengan teman. Pesan baru diambil tiap 2,5 detik (polling), ada angka merah di menu Teman untuk permintaan masuk dan pesan belum dibaca. Form memakai token CSRF dan query dari input pengguna memakai prepared statement
- Perpustakaan teman: lihat game yang dimiliki teman (hanya game yang sedang terbit)
- Beli untuk teman: di halaman game berbayar, pilih teman lalu bayar lewat Midtrans seperti biasa. Setelah pembayaran berhasil, game masuk ke perpustakaan teman dan chat otomatis terkirim ke dia. Hanya bisa ke teman yang belum memiliki game itu
- Developer: unggah game, kelola mata uang dan item, ajukan review, sembunyikan atau tampilkan game, dan hapus game sendiri
- Lacak Review: posisi game di proses persetujuan beserta riwayat dan catatan admin
- Admin: review game (ubah status dengan catatan), ringkasan, pantau transaksi, dan hapus game (bersama pengunggahnya, dua-satunya yang boleh menghapus)
- Hapus game: hanya pengunggah game dan admin yang bisa. File cover, file game, dan ikon unggahan ikut dibersihkan; produk, genre, platform, perpustakaan, dan riwayat review ikut terhapus otomatis. Game yang sudah dibeli pemain lain tidak bisa dihapus (cukup disembunyikan) supaya pembeli tidak kehilangan game yang sudah dibayarnya
- Tampilan HP: menu dilipat jadi satu tombol hamburger

## Status game
Draft, Diajukan, Sedang direview, Perlu revisi, Ditolak, Terbit, Disembunyikan, Ditangguhkan.

## Teknologi
HTML, CSS, JavaScript, Bootstrap 5 (CDN), PHP (mysqli, cURL), MySQL/MariaDB, Midtrans Core API.

## Cara menjalankan (XAMPP)
1. Salin folder `looteria` ke `htdocs`.
2. Jalankan Apache dan MySQL, lalu impor `database/looteria.sql` lewat phpMyAdmin.
3. Sesuaikan `config/koneksi.php` jika perlu.
4. Isi Server Key Midtrans (lihat bagian di bawah).
5. Buka `http://localhost/looteria/`.
6. Agar unggahan 50 MB bisa masuk, naikkan `upload_max_filesize` dan `post_max_size` di `php.ini` (bawaan XAMPP 40 MB), lalu restart Apache.

Jika database sudah terlanjur diimpor sebelum fitur voucher, jalankan isi `database/update_voucher.sql` di phpMyAdmin (tab SQL).

Jika database sudah terlanjur diimpor sebelum syarat email @gmail.com untuk akun User, jalankan isi `database/update_email_gmail.sql` di phpMyAdmin (tab SQL). Script ini mengganti email akun contoh developer (dev@gacharia.com menjadi dev.gacharia@gmail.com, dst.) supaya tetap bisa masuk sebagai User; aman dijalankan berulang.

Akun awal:
- Admin: `admin@looteria.com` (pilih tombol Admin saat masuk)
- Developer Gacharia: `dev.gacharia@gmail.com`
- Developer Zafkiel: `dev.zafkiel@gmail.com`
- Developer Wedream: `dev.wedream@gmail.com`

## Pembayaran Midtrans
1. Buat akun sandbox Midtrans, lalu generate Server Key (Settings > Access Keys > General Credentials). Permission: **Core API = Write**, lainnya None.
2. Isi `MIDTRANS_SERVER_KEY` di `config/midtrans.php` (satu-satunya baris yang perlu diisi, di antara tanda kutip). Key sandbox diawali `SB-Mid-server-`. Jangan upload key asli ke GitHub. Tanpa key, pembayaran tidak bisa dibuat.
3. Halaman pembayaran memeriksa status ke Midtrans tiap 5 detik, jadi berjalan juga di localhost.
4. Untuk website online, isi Payment Notification URL di dashboard dengan alamat `proses/midtrans_notif.php`.
5. Uji coba di sandbox memakai simulator Midtrans: QRIS Simulator untuk QRIS dan BCA Virtual Account Simulator untuk Bank (tautannya ada di halaman pembayaran). Jangan membayar transaksi sandbox dengan uang sungguhan.

## Struktur folder
`admin/` panel admin, `dev/` area developer, `config/` koneksi dan Midtrans, `includes/` header, footer, fungsi, `proses/` pemrosesan form, `css/`, `js/`, `database/`, `assets/` (gambar, audio, cover), `uploads/game/` (file game, tidak bisa dibuka langsung dari browser).

## Anggota kelompok
- Doni Hendra Pramudita
- Alfia Rahmatika
- Dwi Ratna Anjani
