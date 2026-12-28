<?php
//require_once "auth.php";
require_once "koneksi.php";
//require_once "fungsi.php";
cek_post("anggota.php");

$id    = (int) ($_POST['id'] ?? 0);
$npm   = trim($_POST['npm'] ?? '');
$nama  = trim($_POST['nama_lengkap'] ?? '');
$jk    = $_POST['jenis_kelamin'] ?? '';
$no_hp = trim($_POST['no_hp'] ?? '');

$errors = [];
if (!ctype_digit($npm) || strlen($npm) > 15)        $errors[] = "NPM harus angka, maksimal 15 digit.";
if ($nama === '' || mb_strlen($nama) > 100)         $errors[] = "Nama wajib diisi (maksimal 100 karakter).";
if (!in_array($jk, ['Laki-laki', 'Perempuan'], true)) $errors[] = "Jenis kelamin tidak valid.";
if (!ctype_digit($no_hp) || strlen($no_hp) < 10 || strlen($no_hp) > 13) $errors[] = "Nomor HP harus 10 sampai 13 digit.";

if (!$errors) {
    try {
        if ($id > 0) {
            $stmt = mysqli_prepare($koneksi,
                "UPDATE anggota SET npm=?, nama_lengkap=?, jenis_kelamin=?, no_hp=? WHERE id=?");
            mysqli_stmt_bind_param($stmt, "ssssi", $npm, $nama, $jk, $no_hp, $id);
        } else {
            $stmt = mysqli_prepare($koneksi,
                "INSERT INTO anggota (npm, nama_lengkap, jenis_kelamin, no_hp) VALUES (?, ?, ?, ?)");
            mysqli_stmt_bind_param($stmt, "ssss", $npm, $nama, $jk, $no_hp);
        }
        mysqli_stmt_execute($stmt);
        flash("sukses", "Data anggota disimpan.");
        redirect("anggota.php");
    } catch (mysqli_sql_exception $ex) {
        // 1062 = data UNIQUE sudah ada
        $errors[] = $ex->getCode() === 1062 ? "NPM sudah terdaftar." : "Data gagal disimpan.";
    }
}

$_SESSION['old'] = ['npm' => $npm, 'nama_lengkap' => $nama, 'jenis_kelamin' => $jk, 'no_hp' => $no_hp];
flash("gagal", implode(" ", $errors));
redirect("anggota.php" . ($id ? "?id=$id" : ""));
