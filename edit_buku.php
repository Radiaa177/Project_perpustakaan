<?php
require_once 'includes/auth_check.php';
require_once 'config/koneksi.php';

$id = (int)($_GET['id'] ?? 0);
$stmt = $conn->prepare("SELECT * FROM buku WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$buku = $stmt->get_result()->fetch_assoc();

if (!$buku) {
    header("Location: dashboard.php");
    exit;
}

$error = $_GET['error'] ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Buku — RuangBaca</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f6f4ef;
        }
        .form-card {
            max-width: 760px;
            margin: 2.5rem auto;
            background: #fff;
            border-radius: 18px;
            border: 1px solid rgba(45, 90, 76, 0.1);
            box-shadow: 0 10px 30px rgba(0,0,0,0.04);
        }
        .btn-sage {
            background-color: #2d5a4c;
            color: #fff;
            font-weight: 600;
            border-radius: 10px;
        }
        .btn-sage:hover {
            background-color: #1f3a32;
            color: #fff;
        }
        .preview-box {
            width: 140px;
            height: 195px;
            border: 2px dashed #cbd5d1;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            background-color: #faf9f6;
            color: #7c8b86;
            text-align: center;
            font-size: 0.8rem;
        }
        .preview-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
    </style>
</head>
<body>

<div class="container px-3">
    <div class="form-card p-4 p-md-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="fw-bold mb-1" style="color: #1f3a32;">Perbarui Data Buku</h4>
                <p class="text-muted small mb-0">Ubah informasi buku atau ganti gambar sampul yang ada.</p>
            </div>
            <a href="dashboard.php" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-danger small rounded-3"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form action="proses_edit.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?= $buku['id'] ?>">

            <div class="row g-4">
                <div class="col-md-8">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Judul Buku <span class="text-danger">*</span></label>
                        <input type="text" name="judul" class="form-control" value="<?= htmlspecialchars($buku['judul']) ?>" required>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-sm-6">
                            <label class="form-label small fw-semibold">Kategori <span class="text-danger">*</span></label>
                            <input type="text" name="kategori" class="form-control" value="<?= htmlspecialchars($buku['kategori']) ?>" required>
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label small fw-semibold">Penulis <span class="text-danger">*</span></label>
                            <input type="text" name="penulis" class="form-control" value="<?= htmlspecialchars($buku['penulis']) ?>" required>
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-sm-6">
                            <label class="form-label small fw-semibold">Tahun Terbit <span class="text-danger">*</span></label>
                            <input type="number" name="tahun_terbit" class="form-control" min="1901" max="2099" value="<?= htmlspecialchars($buku['tahun_terbit']) ?>" required>
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label small fw-semibold">Jumlah Stok <span class="text-danger">*</span></label>
                            <input type="number" name="stok" class="form-control" min="0" value="<?= (int)$buku['stok'] ?>" required>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 d-flex flex-column align-items-center justify-content-center">
                    <div class="preview-box mb-3" id="previewContainer">
                        <?php if (!empty($buku['sampul']) && file_exists('uploads/' . $buku['sampul'])): ?>
                            <img src="uploads/<?= htmlspecialchars($buku['sampul']) ?>" alt="Sampul Saat Ini">
                        <?php else: ?>
                            <div>
                                <i class="bi bi-image fs-3 d-block mb-1"></i>
                                Belum Ada Sampul
                            </div>
                        <?php endif; ?>
                    </div>
                    <label class="btn btn-outline-dark btn-sm w-100 rounded-3">
                        <i class="bi bi-arrow-repeat me-1"></i> Ganti Sampul
                        <input type="file" name="sampul" id="sampulInput" accept="image/jpeg,image/png" hidden>
                    </label>
                    <small class="text-muted text-center mt-2" style="font-size: 0.72rem;">Kosongkan jika tidak ingin mengganti sampul (Maks. 2 MB)</small>
                </div>
            </div>

            <hr class="my-4">
            <div class="d-flex justify-content-end gap-2">
                <a href="dashboard.php" class="btn btn-light px-4">Batal</a>
                <button type="submit" class="btn btn-sage px-4">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<script>
    document.getElementById('sampulInput').addEventListener('change', function(e) {
        const file = e.target.files[0];
        const preview = document.getElementById('previewContainer');
        if (file) {
            const reader = new FileReader();
            reader.onload = function(event) {
                preview.innerHTML = `<img src="${event.target.result}" alt="Preview">`;
            }
            reader.readAsDataURL(file);
        }
    });
</script>
</body>
</html>