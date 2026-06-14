<?php
session_start();
require_once 'koneksi.php';

// koneksi.php men-set header JSON secara global, override karena ini halaman redirect biasa
header('Content-Type: text/html; charset=utf-8');

// Pastikan hanya bisa diakses melalui POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit;
}

// Validasi CSRF token
if (
    empty($_POST['csrf_token']) ||
    empty($_SESSION['csrf_token']) ||
    !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
) {
    $_SESSION['login_error'] = 'Token keamanan tidak valid. Silakan coba lagi.';
    header('Location: login.php');
    exit;
}

$user_name = trim($_POST['user_name'] ?? '');
$password  = $_POST['password'] ?? '';

// Validasi input dasar
if ($user_name === '' || $password === '') {
    $_SESSION['login_error']   = 'Username dan password harus diisi.';
    $_SESSION['old_username']  = $user_name;
    header('Location: login.php');
    exit;
}

if (mb_strlen($user_name) > 50) {
    $_SESSION['login_error']  = 'Username tidak valid.';
    $_SESSION['old_username'] = $user_name;
    header('Location: login.php');
    exit;
}

// Ambil data penulis berdasarkan user_name (Prepared Statement -> aman dari SQL Injection)
$stmt = $koneksi->prepare("SELECT id, nama_depan, nama_belakang, user_name, password, foto FROM penulis WHERE user_name = ?");
$stmt->bind_param("s", $user_name);
$stmt->execute();
$result = $stmt->get_result();
$pengguna = $result->fetch_assoc();
$stmt->close();

// Verifikasi password menggunakan password_verify() (hash bcrypt)
if ($pengguna && password_verify($password, $pengguna['password'])) {

    // Regenerasi session id -> mencegah session fixation
    session_regenerate_id(true);

    $_SESSION['user_id']       = $pengguna['id'];
    $_SESSION['nama_depan']    = $pengguna['nama_depan'];
    $_SESSION['nama_belakang'] = $pengguna['nama_belakang'];
    $_SESSION['user_name']     = $pengguna['user_name'];
    $_SESSION['foto']          = $pengguna['foto'];

    // Simpan waktu login ke session (format hari, tanggal, jam dalam bahasa Indonesia)
    date_default_timezone_set('Asia/Jakarta');

    $nama_hari  = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
    $nama_bulan = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
    ];

    $sekarang = new DateTime();
    $hari   = $nama_hari[(int)$sekarang->format('w')];
    $tgl    = $sekarang->format('j');
    $bulan  = $nama_bulan[(int)$sekarang->format('n')];
    $tahun  = $sekarang->format('Y');
    $jam    = $sekarang->format('H:i');

    $_SESSION['waktu_login'] = "$hari, $tgl $bulan $tahun | $jam";

    header('Location: dashboard.php');
    exit;
}

// Login gagal
$_SESSION['login_error']  = 'Username atau password salah.';
$_SESSION['old_username'] = $user_name;
header('Location: login.php');
exit;