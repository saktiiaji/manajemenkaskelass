<?php
session_start();

require_once "koneksi.php";

if (!function_exists('rupiah')) {
    function rupiah($angka) {
        return "Rp " . number_format((float)$angka, 0, ',', '.');
    }
}

$total = mysqli_fetch_assoc(mysqli_query($koneksi,
    "SELECT COALESCE(SUM(IF(jenis='masuk', jumlah, 0)), 0) AS masuk,
            COALESCE(SUM(IF(jenis='keluar', jumlah, 0)), 0) AS keluar
     FROM transaksi"));

$hasil = mysqli_query($koneksi,
    "SELECT t.*, a.nama_lengkap FROM transaksi t
     LEFT JOIN anggota a ON a.id = t.anggota_id
     ORDER BY t.tanggal DESC, t.id DESC");

$judul = "Data Transaksi";
?>
<p>
    Pemasukan: <?= rupiah($total['masuk']) ?><br>
    Pengeluaran: <?= rupiah($total['keluar']) ?><br>
    <b>Saldo: <?= rupiah($total['masuk'] - $total['keluar']) ?></b>
</p>

<input type="search" data-cari="tabelTransaksi" placeholder="Cari nama, keterangan, tanggal...">
<div class="gulir">
<table id="tabelTransaksi">
    <thead>
        <tr><th>No</th><th>Tanggal</th><th>Jenis</th><th>Anggota</th><th>Keterangan</th><th>Jumlah</th><th>Aksi</th></tr>
    </thead>
    <tbody>
    <?php $no = 1; while ($b = mysqli_fetch_assoc($hasil)): ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= date('d-m-Y', strtotime($b['tanggal'])) ?></td>
            <td><?= htmlspecialchars(ucfirst($b['jenis'])) ?></td>
            <td><?= htmlspecialchars($b['nama_lengkap'] ?? '-') ?></td>
            <td><?= htmlspecialchars($b['keterangan']) ?></td>
            <td><?= rupiah($b['jumlah']) ?></td>
            <td class="aksi">
                <a class="btn btn-garis" href="form_transaksi.php?id=<?= (int) $b['id'] ?>">Edit</a>
                <form action="hapus_transaksi.php" method="POST" data-konfirmasi="Yakin ingin menghapus transaksi ini?">
                    <input type="hidden" name="id" value="<?= (int) $b['id'] ?>">
                    <button type="submit" class="btn btn-merah">Hapus</button>
                </form>
            </td>
        </tr>
    <?php endwhile; ?>
    <?php if ($no === 1): ?>
        <tr><td colspan="7">Belum ada transaksi.</td></tr>
    <?php endif; ?>
    </tbody>
</table>
</div>
<?php
?>