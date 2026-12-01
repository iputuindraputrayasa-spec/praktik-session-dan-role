<?php

// Pengaturan keamanan Session
ini_set("session.use_strict_mode", 1);
ini_set("session.use_only_cookies", 1);

session_set_cookie_params([
    "lifetime" => 0,
    "path" => "/",
    "secure" => false,
    "httponly" => true,
    "samesite" => "Lax"
]);

// Memulai Session
session_start();


// Fungsi mengakhiri Session
function akhiriSession($tujuan = "login.php?expired=1")
{
    $_SESSION = [];

    // Menghapus cookie Session
    if (ini_get("session.use_cookies")) {
        $p = session_get_cookie_params();

        setcookie(
            session_name(),
            "",
            time() - 42000,
            $p["path"],
            $p["domain"],
            $p["secure"],
            $p["httponly"]
        );
    }

    // Menghapus Session di server
    session_destroy();

    header("Location: " . $tujuan);
    exit();
}


// Fungsi memeriksa login dan timeout
function wajibLogin()
{
    if (
        !isset($_SESSION["login"]) ||
        $_SESSION["login"] !== true
    ) {
        header("Location: login.php");
        exit();
    }

    $sekarang = time();

    // Idle timeout 2 menit
    if (
        !isset($_SESSION["last_activity"]) ||
        ($sekarang - $_SESSION["last_activity"]) > 120
    ) {
        akhiriSession();
    }

    // Absolute timeout 15 menit
    if (
        !isset($_SESSION["login_time"]) ||
        ($sekarang - $_SESSION["login_time"]) > 900
    ) {
        akhiriSession();
    }

    // Pemeriksaan User-Agent
    $ua = $_SERVER["HTTP_USER_AGENT"] ?? "";

    if (
        !isset($_SESSION["ua_hash"]) ||
        !hash_equals(
            $_SESSION["ua_hash"],
            hash("sha256", $ua)
        )
    ) {
        akhiriSession();
    }

    // Memperbarui aktivitas terakhir
    $_SESSION["last_activity"] = $sekarang;
}


// Fungsi memeriksa hak akses berdasarkan role
function wajibRole(array $boleh)
{
    wajibLogin();

    if (
        !in_array($_SESSION["role"], $boleh, true)
    ) {
        http_response_code(403);
        exit("403 - Akses ditolak. Kamu tidak memiliki izin.");
    }
}

?>
