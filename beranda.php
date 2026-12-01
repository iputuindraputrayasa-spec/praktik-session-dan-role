<?php
require "auth.php";
wajibRole(["admin", "editor", "viewer"]);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Beranda</title>
</head>
<body>

    <h2>Halaman Beranda</h2>

    <p>Selamat datang,
        <?= htmlspecialchars($_SESSION["username"]) ?>!
    </p>

    <p>Role kamu:
        <?= htmlspecialchars($_SESSION["role"]) ?>
    </p>

    <p>Ini adalah halaman yang dapat diakses oleh semua pengguna.</p>

    <a href="dashboard.php">Kembali ke Dashboard</a> |
    <a href="logout.php">Logout</a>

</body>
</html>
