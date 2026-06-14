<?php
session_start();

// Middleware "guest": jika sudah login, arahkan ke dashboard
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

// Ambil pesan error (flash) jika ada
$error = $_SESSION['login_error'] ?? '';
unset($_SESSION['login_error']);

$old_username = $_SESSION['old_username'] ?? '';
unset($_SESSION['old_username']);

// CSRF token sederhana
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
    <title>Login — Sistem Manajemen Blog</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f0f2f5;
        }
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        }
        .card-header {
            background-color: #ffffff;
            border-bottom: 1px solid #f0f0f0;
            border-radius: 12px 12px 0 0 !important;
            padding: 24px 32px 0;
        }
        .card-body {
            padding: 24px 32px 32px;
        }
        .btn-primary {
            background-color: #3b5bdb;
            border-color: #3b5bdb;
        }
        .btn-primary:hover {
            background-color: #2f4ac0;
            border-color: #2f4ac0;
        }
        .form-control:focus {
            border-color: #3b5bdb;
            box-shadow: 0 0 0 0.2rem rgba(59, 91, 219, 0.15);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center align-items-center min-vh-100">
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-1 fw-semibold">Sistem Manajemen Blog</h5>
                        <p class="text-muted small mb-3">
                            Masukkan kredensial untuk melanjutkan
                        </p>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($error)): ?>
                        <div class="alert alert-danger alert-dismissible fade show py-2 small" role="alert">
                            <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                        <?php endif; ?>

                        <form action="proses_login.php" method="POST">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token, ENT_QUOTES, 'UTF-8') ?>">

                            <div class="mb-3">
                                <label for="user_name" class="form-label small fw-medium">Username</label>
                                <input
                                    type="text"
                                    class="form-control"
                                    id="user_name"
                                    name="user_name"
                                    value="<?= htmlspecialchars($old_username, ENT_QUOTES, 'UTF-8') ?>"
                                    placeholder="Masukkan username"
                                    autofocus
                                    required>
                            </div>

                            <div class="mb-4">
                                <label for="password" class="form-label small fw-medium">Password</label>
                                <input
                                    type="password"
                                    class="form-control"
                                    id="password"
                                    name="password"
                                    placeholder="Masukkan password"
                                    required>
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary">Masuk</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>