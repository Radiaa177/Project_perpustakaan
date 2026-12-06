<?php
function uploadSampul($fileInput) {
    if (!isset($fileInput) || $fileInput['error'] === UPLOAD_ERR_NO_FILE) {
        return ['status' => true, 'filename' => null];
    }

    if ($fileInput['error'] !== UPLOAD_ERR_OK) {
        return ['status' => false, 'message' => 'Terjadi kesalahan saat mengunggah file.'];
    }

    // Validasi ukuran maksimal 2 MB (2 * 1024 * 1024 bytes)
    $maxSize = 2 * 1024 * 1024;
    if ($fileInput['size'] > $maxSize) {
        return ['status' => false, 'message' => 'Ukuran sampul maksimal adalah 2 MB.'];
    }

    // Validasi tipe MIME asli file menggunakan finfo
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime  = $finfo->file($fileInput['tmp_name']);
    $allowedMimes = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png'
    ];

    if (!array_key_exists($mime, $allowedMimes)) {
        return ['status' => false, 'message' => 'Format file harus berupa JPG atau PNG.'];
    }

    // Buat folder uploads jika belum ada
    $uploadDir = __DIR__ . '/../uploads/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    $ext      = $allowedMimes[$mime];
    $newName  = 'cover_' . uniqid() . '_' . time() . '.' . $ext;
    $destPath = $uploadDir . $newName;

    if (move_uploaded_file($fileInput['tmp_name'], $destPath)) {
        return ['status' => true, 'filename' => $newName];
    }

    return ['status' => false, 'message' => 'Gagal menyimpan file sampul ke server.'];
}

function hapusFileSampul($filename) {
    if (!empty($filename)) {
        $filePath = __DIR__ . '/../uploads/' . $filename;
        if (file_exists($filePath)) {
            unlink($filePath);
        }
    }
}
?>