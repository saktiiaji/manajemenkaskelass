<?php
session_start();
require_once "koneksi.php";

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

$stmt = mysqli_prepare($koneksi, "SELECT id, username, password FROM users WHERE username = ?");
mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);
$user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if ($user && password_verify($password, $user['password'])) {
    session_regenerate_id(true); 
    $_SESSION['user_id']  = $user['id'];
    $_SESSION['username'] = $user['username'];
    header("Location: data.php");
    exit;
}

$_SESSION['login_error'] = "Username atau password salah.";
header("Location: login.php");
exit;
