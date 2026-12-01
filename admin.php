<?php
require "auth.php";
wajibRole(["admin"]);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Halaman Admin</title>
</head>
<body>

    <h2>Halaman Khusus Admin</h2>

    <p>Selamat datang, Admin!</p>

    <p>Halaman ini hanya dapat diakses oleh pengguna dengan role Admin.</p>

    <a href="dashboard.php">Kembali ke Dashboard</a> |
    <a href="logout.php">Logout</a>

</body>
</html>
