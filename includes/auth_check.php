<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Cek apakah user sudah login via session
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php?pesan=belum_login");
    exit;
}
?>