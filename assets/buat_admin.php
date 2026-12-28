<?php
require_once "koneksi.php";

$username = "bendahara";
$password = "bendahara123";
$nama     = "Bendahara Kelas";
$hash     = password_hash($password, PASSWORD_DEFAULT);

$stmt = mysqli_prepare($koneksi, "INSERT INTO users (username, password, nama_lengkap) VALUES (?, ?, ?)");
mysqli_stmt_bind_param($stmt, "sss", $username, $hash, $nama);

try {
    mysqli_stmt_execute($stmt);
    echo "User '$username' berhasil dibuat.";
} catch (mysqli_sql_exception $ex) {
    echo "Gagal: " . htmlspecialchars($ex->getMessage());
}
