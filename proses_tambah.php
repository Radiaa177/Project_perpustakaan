<?php
require_once 'includes/auth_check.php';
require_once 'config/koneksi.php';
require_once 'includes/upload_helper.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: dashboard.php");
    exit;
}

$judul        = trim($_POST['judul'] ?? '');
$kategori     = trim($_POST['kategori'] ?? '');
$penulis      = trim($_POST['penulis'] ?? '');
$tahun_terbit = (int)($_POST['tahun_terbit'] ?? 0);
$stok         = (int)($_POST['stok'] ?? 0);

if ($judul === '' || $kategori === '' || $penulis === '' || $tahun_terbit < 1901 || $stok < 0) {
    header("Location: tambah_buku.php?error=" . urlencode("Pastikan semua kolom terisi dengan benar."));
    exit;
}

// Proses validasi & upload sampul
$uploadResult = uploadSampul($_FILES['sampul'] ?? null);
if (!$uploadResult['status']) {
    header("Location: tambah_buku.php?error=" . urlencode($uploadResult['message']));
    exit;
}

$namaSampul = $uploadResult['filename'];

$stmt = $conn->prepare("INSERT INTO buku (judul, kategori, penulis, tahun_terbit, stok, sampul) VALUES (?, ?, ?, ?, ?, ?)");
$stmt->bind_param("sssiis", $judul, $kategori, $penulis, $tahun_terbit, $stok, $namaSampul);

if ($stmt->execute()) {
    header("Location: dashboard.php?status=sukses_tambah");
    exit;
} else {
    hapusFileSampul($namaSampul);
    header("Location: tambah_buku.php?error=" . urlencode("Gagal menyimpan data ke database."));
    exit;
}
?>