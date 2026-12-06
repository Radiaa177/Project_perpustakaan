<?php
require_once 'includes/auth_check.php';
require_once 'config/koneksi.php';

// Ambil seluruh data buku terbaru
$stmt = $conn->prepare("SELECT * FROM buku ORDER BY id DESC");
$stmt->execute();
$result = $stmt->get_result();
$daftarBuku = $result->fetch_all(MYSQLI_ASSOC);

// Hitung ringkasan statistik
$totalJudul     = count($daftarBuku);
$totalEksemplar = 0;
$bukuTersedia   = 0;
$bukuDipinjam   = 0;

foreach ($daftarBuku as $b) {
    $totalEksemplar += (int)$b['stok'];
    if ((int)$b['stok'] > 0) {
        $bukuTersedia++;
    } else {
        $bukuDipinjam++;
    }
}

$statusMsg = $_GET['status'] ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Buku — RuangBaca</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Lora:wght@600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --sage-dark: #1f3a32;
            --sage-primary: #2d5a4c;
            --sage-soft: #e6efe9;
            --sand-bg: #f6f4ef;
            --terracotta: #c86d51;
            --terracotta-soft: #fbece7;
        }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--sand-bg);
            color: #24302c;
        }
        .navbar-custom {
            background-color: var(--sage-dark);
            padding: 0.9rem 0;
        }
        .brand-logo {
            font-family: 'Lora', serif;
            font-size: 1.35rem;
            color: #f6f4ef !important;
        }
        .stat-card {
            background: #ffffff;
            border-radius: 16px;
            padding: 1.35rem;
            border: 1px solid rgba(45, 90, 76, 0.08);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.02);
        }
        .stat-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
        }
        .main-card {
            background: #ffffff;
            border-radius: 18px;
            border: 1px solid rgba(45, 90, 76, 0.08);
            box-shadow: 0 6px 24px rgba(0, 0, 0, 0.03);
            overflow: hidden;
        }
        .btn-sage {
            background-color: var(--sage-primary);
            color: #fff;
            border-radius: 10px;
            font-weight: 600;
            border: none;
        }
        .btn-sage:hover {
            background-color: var(--sage-dark);
            color: #fff;
        }
        .cover-thumb {
            width: 48px;
            height: 66px;
            object-fit: cover;
            border-radius: 6px;
            border: 1px solid #e2e8e5;
            background-color: #f0f2f1;
        }
        .cover-placeholder {
            width: 48px;
            height: 66px;
            border-radius: 6px;
            background-color: var(--sage-soft);
            color: var(--sage-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
        }
        .badge-tersedia {
            background-color: var(--sage-soft);
            color: var(--sage-primary);
            font-weight: 600;
            padding: 0.4em 0.8em;
            border-radius: 50px;
        }
        .badge-dipinjam {
            background-color: var(--terracotta-soft);
            color: var(--terracotta);
            font-weight: 600;
            padding: 0.4em 0.8em;
            border-radius: 50px;
        }
        .table thead th {
            background-color: #faf9f6;
            color: #5c6b66;
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            border-bottom: 1px solid #eae7df;
            padding: 1rem;
        }
        .table tbody td {
            padding: 1rem;
            vertical-align: middle;
            border-bottom: 1px solid #f1efe9;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark navbar-custom mb-4">
    <div class="container">
        <a class="navbar-brand brand-logo fw-bold" href="dashboard.php">
            <i class="bi bi-journal-bookmark-fill me-2"></i>RuangBaca
        </a>
        <div class="d-flex align-items-center gap-3">
            <span class="text-light small d-none d-sm-inline">
                <i class="bi bi-person-circle me-1"></i> <?= htmlspecialchars($_SESSION['nama']) ?>
            </span>
            <a href="logout.php" class="btn btn-outline-light btn-sm rounded-pill px-3" onclick="return confirm('Keluar dari sistem?')">
                <i class="bi bi-box-arrow-right me-1"></i> Keluar
            </a>
        </div>
    </div>
</nav>

<div class="container pb-5">
    <?php if ($statusMsg === 'sukses_tambah'): ?>
        <div class="alert alert-success alert-dismissible fade show rounded-3 border-0 shadow-sm" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>Buku baru berhasil ditambahkan ke katalog.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php elseif ($statusMsg === 'sukses_edit'): ?>
        <div class="alert alert-success alert-dismissible fade show rounded-3 border-0 shadow-sm" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>Perubahan data buku berhasil disimpan.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php elseif ($statusMsg === 'sukses_hapus'): ?>
        <div class="alert alert-success alert-dismissible fade show rounded-3 border-0 shadow-sm" role="alert">
            <i class="bi bi-trash-fill me-2"></i>Data buku beserta sampulnya berhasil dihapus.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <div class="stat-card d-flex align-items-center gap-3">
                <div class="stat-icon" style="background: #e6efe9; color: #2d5a4c;">
                    <i class="bi bi-book"></i>
                </div>
                <div>
                    <div class="text-muted small">Total Judul</div>
                    <div class="fs-4 fw-bold"><?= $totalJudul ?></div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card d-flex align-items-center gap-3">
                <div class="stat-icon" style="background: #eef2f6; color: #3b5998;">
                    <i class="bi bi-layers"></i>
                </div>
                <div>
                    <div class="text-muted small">Total Eksemplar</div>
                    <div class="fs-4 fw-bold"><?= $totalEksemplar ?></div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card d-flex align-items-center gap-3">
                <div class="stat-icon" style="background: #e6f4ea; color: #1e7e34;">
                    <i class="bi bi-check2-circle"></i>
                </div>
                <div>
                    <div class="text-muted small">Status Tersedia</div>
                    <div class="fs-4 fw-bold"><?= $bukuTersedia ?></div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card d-flex align-items-center gap-3">
                <div class="stat-icon" style="background: #fbece7; color: #c86d51;">
                    <i class="bi bi-hourglass-split"></i>
                </div>
                <div>
                    <div class="text-muted small">Status Dipinjam</div>
                    <div class="fs-4 fw-bold"><?= $bukuDipinjam ?></div>
                </div>
            </div>
        </div>
    </div>

    <div class="main-card">
        <div class="p-4 border-bottom d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <h5 class="fw-bold mb-0" style="color: var(--sage-dark);">Daftar Koleksi Buku</h5>
                <small class="text-muted">Status otomatis menjadi <b>Dipinjam</b> apabila stok bernilai 0.</small>
            </div>
            <div class="d-flex gap-2">
                <input type="text" id="searchInput" class="form-control form-control-sm" placeholder="Cari judul atau penulis..." style="min-width: 220px; border-radius: 10px;">
                <a href="tambah_buku.php" class="btn btn-sage btn-sm px-3 py-2 text-nowrap">
                    <i class="bi bi-plus-lg me-1"></i> Tambah Buku
                </a>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover mb-0" id="bookTable">
                <thead>
                    <tr>
                        <th width="60">No</th>
                        <th width="80">Sampul</th>
                        <th>Informasi Buku</th>
                        <th>Kategori</th>
                        <th>Tahun</th>
                        <th>Stok</th>
                        <th>Status</th>
                        <th width="130" class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($daftarBuku)): ?>
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">
                                <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                                Belum ada koleksi buku yang ditambahkan.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($daftarBuku as $index => $buku): ?>
                            <?php $tersedia = ((int)$buku['stok'] > 0); ?>
                            <tr>
                                <td class="text-muted fw-semibold"><?= $index + 1 ?></td>
                                <td>
                                    <?php if (!empty($buku['sampul']) && file_exists('uploads/' . $buku['sampul'])): ?>
                                        <img src="uploads/<?= htmlspecialchars($buku['sampul']) ?>" alt="Sampul" class="cover-thumb">
                                    <?php else: ?>
                                        <div class="cover-placeholder"><i class="bi bi-book"></i></div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="fw-bold text-dark"><?= htmlspecialchars($buku['judul']) ?></div>
                                    <div class="small text-muted">Oleh <?= htmlspecialchars($buku['penulis']) ?></div>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border"><?= htmlspecialchars($buku['kategori']) ?></span>
                                </td>
                                <td class="text-muted"><?= htmlspecialchars($buku['tahun_terbit']) ?></td>
                                <td class="fw-bold"><?= (int)$buku['stok'] ?></td>
                                <td>
                                    <?php if ($tersedia): ?>
                                        <span class="badge-tersedia small">Tersedia</span>
                                    <?php else: ?>
                                        <span class="badge-dipinjam small">Dipinjam</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end">
                                    <a href="edit_buku.php?id=<?= $buku['id'] ?>" class="btn btn-sm btn-outline-secondary rounded-3" title="Edit">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <a href="hapus_buku.php?id=<?= $buku['id'] ?>" class="btn btn-sm btn-outline-danger rounded-3" title="Hapus" onclick="return confirm('Yakin ingin menghapus buku \'<?= htmlspecialchars(addslashes($buku['judul'])) ?>\'?')">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.getElementById('searchInput').addEventListener('keyup', function() {
        const keyword = this.value.toLowerCase();
        const rows = document.querySelectorAll('#bookTable tbody tr');
        rows.forEach(row => {
            const text = row.innerText.toLowerCase();
            row.style.display = text.includes(keyword) ? '' : 'none';
        });
    });
</script>
</body>
</html>