<?php
$base = '../';
include '../includes/fungsi.php';
include '../includes/admin_check.php';

$daftar = mysqli_query($koneksi, "SELECT * FROM voucher ORDER BY id DESC");

$judul = 'Voucher';
$bodyclass = 'latar-langit';
$menuaktif = 'admin';
$menuadmin = 'voucher';
$css = 'css/dev.css';

include '../includes/header.php';
?>
<main class="container halaman-dev">
    <h1 class="judul-halaman">Voucher</h1>
    <?php tampilkan_pesan(); ?>
    <?php include 'includes/admin_header.php'; ?>

    <div class="row g-4">
        <div class="col-xl-3">
            <form class="kotak" method="post" action="../proses/voucher_simpan.php">
                <h2 class="judul-bagian">Buat voucher</h2>

                <label for="kode" class="form-label">Kode voucher</label>
                <input type="text" class="form-control" id="kode" name="kode" placeholder="Contoh: GACHA10" maxlength="30" required>

                <label for="tipe" class="form-label">Jenis potongan</label>
                <select class="form-select" id="tipe" name="tipe">
                    <option value="persen">Persen (%)</option>
                    <option value="nominal">Nominal (IDR)</option>
                </select>

                <label for="nilai" class="form-label">Nilai potongan (10 = 10%, atau jumlah rupiah)</label>
                <input type="number" class="form-control" id="nilai" name="nilai" min="1" value="10" required>

                <label for="min_belanja" class="form-label">Minimal belanja (IDR, 0 = tanpa minimal)</label>
                <input type="number" class="form-control" id="min_belanja" name="min_belanja" min="0" step="1000" value="0">

                <label for="kuota" class="form-label">Kuota pemakaian (0 = tanpa batas)</label>
                <input type="number" class="form-control" id="kuota" name="kuota" min="0" value="100">

                <label for="berlaku_sampai" class="form-label">Berlaku sampai (kosongkan = tanpa batas)</label>
                <input type="date" class="form-control" id="berlaku_sampai" name="berlaku_sampai">

                <button type="submit" name="aksi" value="tambah" class="btn mt-3 w-100">Simpan Voucher</button>
            </form>
        </div>

        <div class="col-xl-9">
            <section class="kotak">
                <h2 class="judul-bagian">Daftar voucher</h2>
                <?php if(mysqli_num_rows($daftar) == 0){ ?>
                <p class="kosong">Belum ada voucher.</p>
                <?php } else { ?>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr><th>Kode</th><th>Potongan</th><th>Dipakai</th><th>Berlaku sampai</th><th>Status</th><th>Aksi</th></tr>
                        </thead>
                        <tbody>
                            <?php while($v = mysqli_fetch_assoc($daftar)){ ?>
                            <tr>
                                <td><b><?php echo htmlspecialchars($v['kode']); ?></b></td>
                                <td>
                                    <?php if($v['tipe'] == 'persen'){ echo $v['nilai'] . '%'; } else { echo rupiah($v['nilai']); } ?>
                                    <?php if($v['min_belanja'] > 0){ ?><br><span class="kecil">min. <?php echo rupiah($v['min_belanja']); ?></span><?php } ?>
                                </td>
                                <td><?php echo $v['terpakai']; ?> / <?php if($v['kuota'] > 0){ echo $v['kuota']; } else { echo 'tanpa batas'; } ?></td>
                                <td><?php if($v['berlaku_sampai'] != null){ echo date('d/m/Y', strtotime($v['berlaku_sampai'])); } else { echo 'tanpa batas'; } ?></td>
                                <td><span class="status <?php if($v['status'] == 'aktif'){ echo 'berhasil'; } else { echo 'draft'; } ?>"><?php echo $v['status']; ?></span></td>
                                <td>
                                    <div class="aksi-baris">
                                        <form method="post" action="../proses/voucher_simpan.php">
                                            <input type="hidden" name="id" value="<?php echo $v['id']; ?>">
                                            <button type="submit" name="aksi" value="status" class="btn btn-kecil btn-garis"><?php if($v['status'] == 'aktif'){ echo 'Nonaktifkan'; } else { echo 'Aktifkan'; } ?></button>
                                        </form>
                                        <form method="post" action="../proses/voucher_simpan.php" onsubmit="return confirm('Hapus voucher ini?');">
                                            <input type="hidden" name="id" value="<?php echo $v['id']; ?>">
                                            <button type="submit" name="aksi" value="hapus" class="btn btn-kecil btn-hapus">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
                <?php } ?>
            </section>
        </div>
    </div>
</main>
<?php include '../includes/footer.php'; ?>
