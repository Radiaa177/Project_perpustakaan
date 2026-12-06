<?php
session_start();
require_once 'config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';
$remember = isset($_POST['remember']);

$stmt = $conn->prepare("SELECT id, nama, username, password FROM users WHERE username = ? LIMIT 1");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($user = $result->fetch_assoc()) {
    if (password_verify($password, $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id']  = $user['id'];
        $_SESSION['nama']     = $user['nama'];
        $_SESSION['username'] = $user['username'];

        // Cookie Remember Me selama 30 hari (hanya menyimpan username)
        if ($remember) {
            setcookie('remember_username', $user['username'], time() + (86400 * 30), "/");
        } else {
            setcookie('remember_username', '', time() - 3600, "/");
        }

        header("Location: dashboard.php");
        exit;
    }
}

header("Location: index.php?pesan=gagal");
exit;
?>