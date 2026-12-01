<?php
require "auth.php";
wajibRole(["admin", "editor"]);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Halaman Editor</title>
</head>
<body>

    <h2>Halaman Khusus Editor</h2>

    <p>Selamat datang,
        <?= htmlspecialchars($_SESSION["username"]) ?>!
    </p>

    <p>Halaman ini dapat diakses oleh Admin dan Editor.</p>

    <a href="dashboard.php">Kembali ke Dashboard</a> |
    <a href="logout.php">Logout</a>

</body>
</html>
