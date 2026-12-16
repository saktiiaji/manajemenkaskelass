<?php
session_start();
$error = $_SESSION['login_error'] ?? '';
unset($_SESSION['login_error']);

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Kas Kelas</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body class="halaman-login">
    <form class="kartu" action="proses_login.php" method="POST">
        <h2>Login Kas Kelas</h2>
        <?php if ($error): ?>
            <div class="alert gagal"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <label for="username">Username</label>
        <input type="text" id="username" name="username" maxlength="50" required autofocus>
        <label for="password">Password</label>
        <input type="password" id="password" name="password" maxlength="100" required>
        <button type="submit" class="btn">Login</button>
    </form>
</body>
</html>