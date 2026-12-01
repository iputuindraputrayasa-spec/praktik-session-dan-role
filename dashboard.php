<?php
require "auth.php";
wajibLogin();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
</head>
<body>

    <h2>Dashboard Sistem</h2>

    <p>Selamat datang,
        <?= htmlspecialchars($_SESSION["username"]) ?>
    </p>

    <p>Role:
        <?= htmlspecialchars($_SESSION["role"]) ?>
    </p>

    <h3>Menu</h3>

    <ul>
        <li><a href="beranda.php">Beranda</a></li>
        <li><a href="admin.php">Halaman Admin</a></li>
        <li><a href="editor.php">Halaman Editor</a></li>
        <li><a href="logout.php">Logout</a></li>
    </ul>

</body>
</html>
