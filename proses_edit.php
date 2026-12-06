<?php
require_once 'includes/auth_check.php';
require_once 'config/koneksi.php';
require_once 'includes/upload_helper.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: dashboard.php");
    exit;
}

$id           = (int)($_POST['id'] ?? 0);
$judul        = trim($_POST['judul'] ?? '');
$kategori     = trim($_POST['kategori'] ?? '');
$penulis      = trim($_POST['penulis'] ?? '');
$tahun_terbit = (int)($_POST['tahun_terbit'] ?? 0);
$stok         = (int)($_POST['stok'] ?? 0);

// Ambil data lama untuk mendapatkan nama sampul lama
$stmtOld = $conn->prepare("SELECT sampul FROM buku WHERE id = ?");
$stmtOld->bind_param("i", $id);
$stmtOld->execute();
$oldData = $stmtOld->get_result()->fetch_assoc();

if (!$oldData) {
    header("Location: dashboard.php");
    exit;
}

if ($judul === '' || $kategori === '' || $penulis === '' || $tahun_terbit < 1901 || $stok < 0) {
    header("Location: edit_buku.php?id={$id}&error=" . urlencode("Pastikan semua kolom terisi dengan benar."));
    exit;
}

// Cek apakah ada file baru yang diunggah
$uploadResult = uploadSampul($_FILES['sampul'] ?? null);
if (!$uploadResult['status']) {
    header("Location: edit_buku.php?id={$id}&error=" . urlencode($uploadResult['message']));
    exit;
}

$sampulBaru = $oldData['sampul'];
if ($uploadResult['filename'] !== null) {
    // Hapus file sampul lama jika berhasil upload yang baru
    hapusFileSampul($oldData['sampul']);
    $sampulBaru = $uploadResult['filename'];
}

$stmt = $conn->prepare("UPDATE buku SET judul = ?, kategori = ?, penulis = ?, tahun_terbit = ?, stok = ?, sampul = ? WHERE id = ?");
$stmt->bind_param("sssiisi", $judul, $kategori, $penulis, $tahun_terbit, $stok, $sampulBaru, $id);

if ($stmt->execute()) {
    header("Location: dashboard.php?status=sukses_edit");
    exit;
} else {
    header("Location: edit_buku.php?id={$id}&error=" . urlencode("Gagal memperbarui data buku."));
    exit;
}
?>