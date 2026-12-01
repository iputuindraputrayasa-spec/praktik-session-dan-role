<?php
require "db.php";

$users = [
    ["admin", "admin123", "admin"],
    ["editor", "editor123", "editor"],
    ["viewer", "viewer123", "viewer"]
];

$sql = "INSERT INTO users (username, password, role)
        VALUES (?, ?, ?)";

$stmt = $pdo->prepare($sql);

foreach ($users as $user) {

    $hash = password_hash(
        $user[1],
        PASSWORD_DEFAULT
    );

    $stmt->execute([
        $user[0],
        $hash,
        $user[2]
    ]);
}

echo "Tiga akun berhasil ditambahkan!";
?>
