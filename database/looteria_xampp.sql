CREATE DATABASE IF NOT EXISTS looteria CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE looteria;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode_user VARCHAR(12) NOT NULL UNIQUE,
    nama VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('user','admin') NOT NULL DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE kategori (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(50) NOT NULL
);

CREATE TABLE genre (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(50) NOT NULL
);

CREATE TABLE platform (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(50) NOT NULL
);

CREATE TABLE game (
    id INT AUTO_INCREMENT PRIMARY KEY,
    dev_id INT NOT NULL,
    judul VARCHAR(100) NOT NULL,
    deskripsi TEXT NOT NULL,
    spesifikasi TEXT NULL,
    kategori_id INT NOT NULL,
    tipe_harga ENUM('gratis','berbayar','sesukamu') NOT NULL DEFAULT 'gratis',
    harga INT NOT NULL DEFAULT 0,
    versi VARCHAR(20) NOT NULL,
    cover VARCHAR(100) NULL,
    file_game VARCHAR(150) NULL,
    nama_file VARCHAR(150) NULL,
    ukuran INT NOT NULL DEFAULT 0,
    status ENUM('draft','diajukan','direview','revisi','ditolak','terbit','disembunyikan','ditangguhkan') NOT NULL DEFAULT 'draft',
    catatan_admin TEXT NULL,
    jumlah_unduh INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (dev_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (kategori_id) REFERENCES kategori(id)
);

CREATE TABLE game_genre (
    game_id INT NOT NULL,
    genre_id INT NOT NULL,
    PRIMARY KEY (game_id, genre_id),
    FOREIGN KEY (game_id) REFERENCES game(id) ON DELETE CASCADE,
    FOREIGN KEY (genre_id) REFERENCES genre(id) ON DELETE CASCADE
);

CREATE TABLE game_platform (
    game_id INT NOT NULL,
    platform_id INT NOT NULL,
    PRIMARY KEY (game_id, platform_id),
    FOREIGN KEY (game_id) REFERENCES game(id) ON DELETE CASCADE,
    FOREIGN KEY (platform_id) REFERENCES platform(id) ON DELETE CASCADE
);

CREATE TABLE produk (
    id INT AUTO_INCREMENT PRIMARY KEY,
    game_id INT NOT NULL,
    jenis ENUM('mata_uang','item') NOT NULL,
    nama VARCHAR(60) NOT NULL,
    jumlah INT NULL,
    harga INT NOT NULL,
    gambar VARCHAR(50) NOT NULL DEFAULT 'starpix_1.png',
    aktif TINYINT(1) NOT NULL DEFAULT 1,
    FOREIGN KEY (game_id) REFERENCES game(id) ON DELETE CASCADE
);

CREATE TABLE voucher (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode VARCHAR(30) NOT NULL UNIQUE,
    tipe ENUM('persen','nominal') NOT NULL DEFAULT 'persen',
    nilai INT NOT NULL,
    min_belanja INT NOT NULL DEFAULT 0,
    kuota INT NOT NULL DEFAULT 0,
    terpakai INT NOT NULL DEFAULT 0,
    berlaku_sampai DATE NULL,
    status ENUM('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE pesanan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode_transaksi VARCHAR(30) NOT NULL UNIQUE,
    user_id INT NOT NULL,
    tipe ENUM('game','produk') NOT NULL,
    game_id INT NOT NULL,
    produk_id INT NULL,
    nama_item VARCHAR(150) NOT NULL,
    jumlah_beli INT NOT NULL DEFAULT 1,
    id_pemain_game VARCHAR(50) NULL,
    total INT NOT NULL,
    voucher_id INT NULL,
    diskon INT NOT NULL DEFAULT 0,
    metode ENUM('QRIS','Bank') NOT NULL,
    status ENUM('pending','berhasil','gagal') NOT NULL DEFAULT 'pending',
    kode_bayar VARCHAR(100) NULL,
    qr_url VARCHAR(300) NULL,
    link_app VARCHAR(500) NULL,
    kode_redeem VARCHAR(30) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    paid_at DATETIME NULL,
    penerima_id INT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (penerima_id) REFERENCES users(id) ON DELETE SET NULL
);

CREATE TABLE perpustakaan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    game_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY (user_id, game_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (game_id) REFERENCES game(id) ON DELETE CASCADE
);

CREATE TABLE riwayat_review (
    id INT AUTO_INCREMENT PRIMARY KEY,
    game_id INT NOT NULL,
    user_id INT NULL,
    status_lama VARCHAR(20) NOT NULL,
    status_baru VARCHAR(20) NOT NULL,
    catatan TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (game_id) REFERENCES game(id) ON DELETE CASCADE
);

CREATE TABLE download_log (
    id INT AUTO_INCREMENT PRIMARY KEY,
    game_id INT NOT NULL,
    user_id INT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE pertemanan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pengirim_id INT NOT NULL,
    penerima_id INT NOT NULL,
    status ENUM('menunggu','diterima') NOT NULL DEFAULT 'menunggu',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY (pengirim_id, penerima_id),
    FOREIGN KEY (pengirim_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (penerima_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE pesan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pengirim_id INT NOT NULL,
    penerima_id INT NOT NULL,
    isi TEXT NOT NULL,
    dibaca TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX (pengirim_id, penerima_id, id),
    INDEX (penerima_id, dibaca),
    FOREIGN KEY (pengirim_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (penerima_id) REFERENCES users(id) ON DELETE CASCADE
);

INSERT INTO kategori (nama) VALUES ('Aksi'), ('Petualangan'), ('RPG'), ('Puzzle'), ('Simulasi'), ('Strategi');
INSERT INTO genre (nama) VALUES ('Gacha'), ('Pixel Art'), ('Fantasi'), ('Santai'), ('Horor'), ('Roguelike'), ('Visual Novel'), ('Platformer');
INSERT INTO platform (nama) VALUES ('Windows'), ('Android'), ('Linux'), ('macOS'), ('Web');

CREATE TABLE IF NOT EXISTS percobaan_login (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(100) NOT NULL,
    ip VARCHAR(45) NOT NULL,
    waktu TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX (email, waktu),
    INDEX (ip, waktu)
);

INSERT INTO users (kode_user, nama, email, password, role) VALUES
('ADM001', 'Admin', 'admin@looteria.com', '$2b$12$p4fHNQ4WvGuvGUQN..IXvucZrdZfWYiJ0RRm7QUxLAO278AVePEMa', 'admin'),
('DEV001', 'Tim Gacharia', 'dev.gacharia@gmail.com', '$2b$12$p4fHNQ4WvGuvGUQN..IXvucZrdZfWYiJ0RRm7QUxLAO278AVePEMa', 'user'),
('DEV002', 'Tim Zafkiel', 'dev.zafkiel@gmail.com', '$2b$12$p4fHNQ4WvGuvGUQN..IXvucZrdZfWYiJ0RRm7QUxLAO278AVePEMa', 'user'),
('DEV003', 'Tim Wedream', 'dev.wedream@gmail.com', '$2b$12$p4fHNQ4WvGuvGUQN..IXvucZrdZfWYiJ0RRm7QUxLAO278AVePEMa', 'user');

INSERT INTO game (id, dev_id, judul, deskripsi, spesifikasi, kategori_id, tipe_harga, harga, versi, cover, file_game, nama_file, ukuran, status) VALUES
(1, 2, 'Gacharia',
 'Gacharia adalah game gacha bergaya pixel dengan tiga karakter yang ceria. Kumpulkan Starpix, lakukan pull, dan nikmati pantai pixel yang tenang. NEW ERA. NEW AURA.',
 'OS: Windows 11 Pro (64-bit, wajib ori biar gacha tidak ampas)\nPROCESSOR: AMD Ryzen 9 9950X3D / Intel Core Ultra 9 285K\nMEMORY: 128 GB DDR5 RAM (wajib buat buka Gacharia + 8 tab Chrome)\nGRAPHICS: NVIDIA GeForce RTX 5090 (32GB), path tracing aktif biar pixel di pantai makin kinclong\nDIRECTX: Version 12 Ultimate (plus doa orang tua sebelum pull)\nNETWORK: Fiber Optik 10 Gbps (ping 0 ms anti-lag saat animasi gacha)\nSTORAGE: 2 TB NVMe SSD (file game cuma 12 MB, sisanya buat menyimpan kenangan pity meleset)\nADDITIONAL NOTES: Gunakan preset Ultra Rata Kanan agar bulu mata karakter pixel terlihat tajam.',
 3, 'gratis', 0, '1.0.0', 'gacharia.png', 'gacharia-demo.png', 'Gacharia.png', 631534, 'terbit'),
(2, 3, 'Zafkiel',
 'Zafkiel adalah RPG pixel bertema gothic yang kelam. Bantu sang pemburu menjaga menara waktu dari kegelapan, kumpulkan Starex, dan tempa senjatamu untuk melawan monster jam.',
 'OS: Windows 10 / 11 (64-bit)\nPROCESSOR: Intel Core i5 / AMD Ryzen 5\nMEMORY: 8 GB RAM\nGRAPHICS: Kartu grafis dengan dukungan DirectX 11\nSTORAGE: 100 MB ruang kosong',
 3, 'berbayar', 16000, '1.0.0', 'cover_1796642796578.png', 'game_1796642796667.zip', 'Zafkiel.zip', 70987, 'terbit'),
(3, 4, 'Wedream',
 'Wedream adalah game petualangan mimpi yang lembut dan penuh warna. Jelajahi pulau mimpi bersama bintang kecil, kumpulkan Stardream, dan bantu penghuninya mewujudkan mimpi.',
 'OS: Windows 10 / 11 (64-bit) atau Android 10\nMEMORY: 4 GB RAM\nSTORAGE: 150 MB ruang kosong',
 2, 'sesukamu', 1000, '1.0.0', 'cover_1796643817695.png', 'game_1796643817205.zip', 'Wedream.zip', 103199, 'terbit');

INSERT INTO game_genre (game_id, genre_id) VALUES (1, 1), (1, 2), (1, 3);
INSERT INTO game_platform (game_id, platform_id) VALUES (1, 1), (1, 2);

INSERT INTO game_genre (game_id, genre_id) VALUES (2, 3), (2, 5), (3, 3), (3, 4);
INSERT INTO game_platform (game_id, platform_id) VALUES (2, 1), (2, 2), (3, 1), (3, 2);

INSERT INTO produk (game_id, jenis, nama, jumlah, harga, gambar) VALUES
(1, 'mata_uang', '60 Starpix', 60, 16000, 'starpix_1.png'),
(1, 'mata_uang', '300 Starpix', 300, 81000, 'starpix_2.png'),
(1, 'mata_uang', '980 Starpix', 980, 259000, 'starpix_3.png'),
(1, 'mata_uang', '1980 Starpix', 1980, 489000, 'starpix_4.png'),
(1, 'mata_uang', '3280 Starpix', 3280, 815000, 'starpix_5.png'),
(1, 'mata_uang', '6480 Starpix', 6480, 1689000, 'starpix_6.png');

INSERT INTO produk (game_id, jenis, nama, jumlah, harga, gambar) VALUES
(1, 'item', 'Skin Pantai Doni', NULL, 25000, 'Icon_1.png'),
(1, 'item', 'Skin Pantai Alfia', NULL, 25000, 'Icon_2.png'),
(1, 'item', 'Skin Pantai Dwi', NULL, 25000, 'Icon_3.png');

INSERT INTO produk (game_id, jenis, nama, jumlah, harga, gambar) VALUES
(2, 'mata_uang', '60 Starex', 60, 16000, 'starex_1.png'),
(2, 'mata_uang', '300 Starex', 300, 81000, 'starex_2.png'),
(2, 'mata_uang', '980 Starex', 980, 259000, 'starex_3.png'),
(2, 'mata_uang', '1980 Starex', 1980, 489000, 'starex_4.png'),
(2, 'mata_uang', '3280 Starex', 3280, 815000, 'starex_5.png'),
(2, 'mata_uang', '6480 Starex', 6480, 1689000, 'starex_6.png');

INSERT INTO produk (game_id, jenis, nama, jumlah, harga, gambar) VALUES
(3, 'mata_uang', '60 Stardream', 60, 16000, 'stadream_1.png'),
(3, 'mata_uang', '300 Stardream', 300, 81000, 'stadream_2.png'),
(3, 'mata_uang', '980 Stardream', 980, 259000, 'stadream_3.png'),
(3, 'mata_uang', '1980 Stardream', 1980, 489000, 'stadream_4.png'),
(3, 'mata_uang', '3280 Stardream', 3280, 815000, 'stadream_5.png'),
(3, 'mata_uang', '6480 Stardream', 6480, 1689000, 'stadream_6.png');

INSERT INTO voucher (kode, tipe, nilai, min_belanja, kuota, berlaku_sampai) VALUES
('GACHA10', 'persen', 10, 0, 100, '2027-12-31');

INSERT INTO riwayat_review (game_id, user_id, status_lama, status_baru, catatan) VALUES
(1, 1, 'direview', 'terbit', 'Game contoh Looteria.'),
(2, 1, 'direview', 'terbit', 'Game contoh Looteria.'),
(3, 1, 'direview', 'terbit', 'Game contoh Looteria.');

