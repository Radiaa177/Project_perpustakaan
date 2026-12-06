<?php
require_once 'includes/auth_check.php';
require_once 'config/koneksi.php';
require_once 'includes/upload_helper.php';

$id = (int)($_GET['id'] ?? 0);

if ($id > 0) {
    // Ambil nama file sampul sebelum record dihapus
    $stmt = $conn->prepare("SELECT sampul FROM buku WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $buku = $stmt->get_result()->fetch_assoc();

    if ($buku) {
        $del = $conn->prepare("DELETE FROM buku WHERE id = ?");
        $del->bind_param("i", $id);
        if ($del->execute()) {
            hapusFileSampul($buku['sampul']);
        }
    }
}

header("Location: dashboard.php?status=sukses_hapus");
exit;
?>