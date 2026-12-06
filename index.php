<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit;
}

// Ambil username dari cookie Remember Me jika ada
$rememberedUser = isset($_COOKIE['remember_username']) ? htmlspecialchars($_COOKIE['remember_username']) : '';
$pesan = $_GET['pesan'] ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — Pustaka RuangBaca</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Lora:wght@600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --sage-dark: #1f3a32;
            --sage-primary: #2d5a4c;
            --sand-bg: #f6f4ef;
            --terracotta: #c86d51;
        }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--sand-bg);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
        }
        .login-wrapper {
            max-width: 920px;
            width: 100%;
            background: #ffffff;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 20px 45px rgba(31, 58, 50, 0.08);
            border: 1px solid rgba(45, 90, 76, 0.1);
        }
        .brand-panel {
            background: linear-gradient(155deg, var(--sage-dark) 0%, var(--sage-primary) 100%);
            color: #f6f4ef;
            padding: 3rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .brand-title {
            font-family: 'Lora', serif;
            font-size: 2rem;
            line-height: 1.25;
        }
        .accent-badge {
            background-color: rgba(255, 255, 255, 0.14);
            color: #f6f4ef;
            padding: 0.4rem 0.9rem;
            border-radius: 50px;
            font-size: 0.8rem;
            letter-spacing: 0.5px;
            display: inline-block;
            width: fit-content;
        }
        .form-panel {
            padding: 3rem;
        }
        .btn-sage {
            background-color: var(--sage-primary);
            color: #fff;
            font-weight: 600;
            padding: 0.75rem;
            border-radius: 10px;
            border: none;
            transition: all 0.2s ease;
        }
        .btn-sage:hover {
            background-color: var(--sage-dark);
            color: #fff;
        }
        .form-control {
            padding: 0.7rem 0.95rem;
            border-radius: 10px;
            border-color: #dce2df;
        }
        .form-control:focus {
            border-color: var(--sage-primary);
            box-shadow: 0 0 0 0.2rem rgba(45, 90, 76, 0.15);
        }
    </style>
</head>
<body>

<div class="login-wrapper row g-0">
    <div class="col-md-5 brand-panel">
        <div>
            <span class="accent-badge mb-4">KATALOG DIGITAL</span>
            <h1 class="brand-title mb-3">RuangBaca Library System</h1>
            <p class="opacity-75 small">Kelola inventaris koleksi literasi, pemantauan ketersediaan stok, dan arsip sampul buku dalam satu ruang kerja terpadu.</p>
        </div>
        <div class="border-top border-light border-opacity-25 pt-3 mt-4">
            <small class="opacity-75 d-block">Akses Petugas Terotorisasi</small>
            <span class="fw-semibold small">v2.0 • PHP Native & MySQL</span>
        </div>
    </div>

    <div class="col-md-7 form-panel">
        <h3 class="fw-bold mb-1" style="color: var(--sage-dark);">Selamat Datang Kembali</h3>
        <p class="text-muted small mb-4">Silakan masuk menggunakan kredensial petugas Anda.</p>

        <?php if ($pesan === 'gagal'): ?>
            <div class="alert alert-danger py-2 small rounded-3">Username atau password tidak sesuai.</div>
        <?php elseif ($pesan === 'belum_login'): ?>
            <div class="alert alert-warning py-2 small rounded-3">Sesi berakhir atau Anda belum login.</div>
        <?php elseif ($pesan === 'logout'): ?>
            <div class="alert alert-success py-2 small rounded-3">Anda telah keluar dari sistem.</div>
        <?php endif; ?>

        <form action="proses_login.php" method="POST">
            <div class="mb-3">
                <label class="form-label small fw-semibold text-secondary">Username</label>
                <input type="text" name="username" class="form-control" value="<?= $rememberedUser ?>" placeholder="Masukkan username" required autofocus>
            </div>
            <div class="mb-3">
                <label class="form-label small fw-semibold text-secondary">Password</label>
                <input type="password" name="password" class="form-control" placeholder="••••••••" required>
            </div>
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember" <?= $rememberedUser ? 'checked' : '' ?>>
                    <label class="form-check-label small text-muted" for="remember">
                        Ingat username selama 30 hari
                    </label>
                </div>
            </div>
            <button type="submit" class="btn btn-sage w-100">Masuk ke Dashboard</button>
        </form>
    </div>
</div>

</body>
</html>