<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_kas_kelas";

$koneksi = mysqli_connect($host, $user, $pass, $db);
if (!$koneksi) {
    die("Koneksi gagal: " . htmlspecialchars(mysqli_connect_error()));
}
mysqli_set_charset($koneksi, "utf8mb4");