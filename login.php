<?php
require "auth.php";
require "db.php";

$pesan = "";

if (isset($_GET["expired"])) {
    $pesan = "Sesi kamu sudah berakhir. Silakan login kembali.";
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    $sql = "SELECT * FROM users WHERE username = :username";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(["username" => $username]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user["password"])) {
        session_regenerate_id(true);

        $_SESSION["login"] = true;
        $_SESSION["id"] = $user["id"];
        $_SESSION["username"] = $user["username"];
        $_SESSION["role"] = $user["role"];

        $_SESSION["login_time"] = time();
        $_SESSION["last_activity"] = time();
        $_SESSION["ua_hash"] = hash(
            "sha256",
            $_SERVER["HTTP_USER_AGENT"] ?? ""
        );

        header("Location: dashboard.php");
        exit();
    } else {
        $pesan = "Username atau password salah.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Sistem</title>
</head>
<body>

    <h2>Login Sistem</h2>

    <?php if ($pesan !== ""): ?>
        <p style="color:red;">
            <?= htmlspecialchars($pesan) ?>
        </p>
    <?php endif; ?>

    <form method="POST">
        <label>Username</label><br>
        <input type="text" name="username" required>
        <br><br>

        <label>Password</label><br>
        <input type="password" name="password" required>
        <br><br>

        <button type="submit">Login</button>
    </form>

</body>
</html>
