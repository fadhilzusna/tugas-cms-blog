<?php
require_once 'cek_login.php';

// Override header JSON dari koneksi.php (tidak dipakai di halaman ini, tapi jaga-jaga)
header('Content-Type: text/html; charset=utf-8');

$nama_lengkap = htmlspecialchars(
    $_SESSION['nama_depan'] . ' ' . $_SESSION['nama_belakang'],
    ENT_QUOTES,
    'UTF-8'
);
$user_name = htmlspecialchars($_SESSION['user_name'], ENT_QUOTES, 'UTF-8');
$foto      = $_SESSION['foto'] ?: 'default.png';
$foto      = htmlspecialchars($foto, ENT_QUOTES, 'UTF-8');
$waktu_login = htmlspecialchars($_SESSION['waktu_login'] ?? '-', ENT_QUOTES, 'UTF-8');

// CSRF token untuk form logout
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrf_token = $_SESSION['csrf_token'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — Sistem Manajemen Blog</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f0f2f5; }
        .navbar {
            background-color: #ffffff;
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.06);
        }
        .navbar-brand {
            font-weight: 600;
            color: #3b5bdb !important;
        }
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        }
        .foto-profil {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 50%;
            border: 3px solid #e9ecef;
        }
        .info-label {
            font-size: 0.75rem;
            color: #868e96;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            font-weight: 600;
        }
        .info-value {
            font-size: 0.95rem;
            color: #212529;
            font-weight: 500;
        }
        .btn-logout {
            background-color: #fa5252;
            border-color: #fa5252;
            color: #ffffff;
        }
        .btn-logout:hover {
            background-color: #e03131;
            border-color: #e03131;
            color: #ffffff;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg mb-4">
        <div class="container">
            <span class="navbar-brand">Sistem Manajemen Blog</span>
            <div class="ms-auto d-flex align-items-center gap-2">
                <a href="index.php" class="btn btn-primary btn-sm">Kelola Blog</a>
                <form action="logout.php" method="POST" class="m-0">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token, ENT_QUOTES, 'UTF-8') ?>">
                    <button type="submit" class="btn btn-logout btn-sm px-3">Keluar</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body p-4">
                        <div class="text-center mb-4">
                            <img
                                src="uploads_penulis/<?= $foto ?>"
                                alt="Foto Profil"
                                class="foto-profil mb-3"
                                onerror="this.src='uploads_penulis/default.png'">
                            <h5 class="fw-semibold mb-0"><?= $nama_lengkap ?></h5>
                            <p class="text-muted small mb-0">@<?= $user_name ?> · Penulis</p>
                        </div>
                        <hr class="my-3">
                        <div class="row g-3">
                            <div class="col-12">
                                <div class="info-label mb-1">Waktu Login</div>
                                <div class="info-value"><?= $waktu_login ?></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>