<?php
require_once "auth.php";
require_once "koneksi.php";
require_once "fungsi.php";

$id   = (int) ($_GET['id'] ?? 0);
$data = ['nis' => '', 'nama_lengkap' => '', 'jenis_kelamin' => '', 'no_hp' => ''];

if ($id > 0) {
    $stmt = mysqli_prepare($koneksi, "SELECT * FROM anggota WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $data = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    if (!$data) {
        flash("gagal", "Anggota tidak ditemukan.");
        redirect("anggota.php");
    }
}
if (isset($_SESSION['old'])) {
    $data = array_merge($data, $_SESSION['old']);
    unset($_SESSION['old']);
}

$hasil = mysqli_query($koneksi,
    "SELECT a.*, COALESCE(SUM(t.jumlah), 0) AS total_bayar
     FROM anggota a
     LEFT JOIN transaksi t ON t.anggota_id = a.id AND t.jenis = 'masuk'
     GROUP BY a.id
     ORDER BY a.nama_lengkap");

$judul = "Anggota Kelas";
require "header.php";
?>
<form class="kartu form" action="proses_anggota.php" method="POST">
    <h3><?= $id ? "Edit Anggota" : "Tambah Anggota" ?></h3>
    <?= csrf_input() ?>
    <input type="hidden" name="id" value="<?= $id ?>">

    <label for="npm">NPM</label>
    <input type="text" id="npm" name="npm" maxlength="15" value="<?= e($data['npm']) ?>" data-angka required>

    <label for="nama_lengkap">Nama Lengkap</label>
    <input type="text" id="nama_lengkap" name="nama_lengkap" maxlength="100" value="<?= e($data['nama_lengkap']) ?>" required>

    <label for="jenis_kelamin">Jenis Kelamin</label>
    <select id="jenis_kelamin" name="jenis_kelamin" required>
        <option value="">-- Pilih --</option>
        <?php foreach (['Laki-laki', 'Perempuan'] as $jk): ?>
            <option <?= $data['jenis_kelamin'] === $jk ? 'selected' : '' ?>><?= $jk ?></option>
        <?php endforeach; ?>
    </select>

    <label for="no_hp">Nomor HP</label>
    <input type="text" id="no_hp" name="no_hp" minlength="10" maxlength="13" value="<?= e($data['no_hp']) ?>" data-angka required>

    <button type="submit" class="btn">Simpan</button>
    <?php if ($id): ?><a href="anggota.php">Batal</a><?php endif; ?>
</form>
