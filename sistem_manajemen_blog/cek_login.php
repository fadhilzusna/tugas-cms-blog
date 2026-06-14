<?php
/**
 * Middleware autentikasi.
 *
 * Cara pakai:
 * - Untuk halaman HTML (login wajib, jika belum login akan diarahkan ke login.php):
 *      require_once 'cek_login.php';
 *
 * - Untuk endpoint API/JSON (ambil_*, simpan_*, update_*, hapus_*):
 *      define('IS_API', true);
 *      require_once 'cek_login.php';
 *   Jika belum login, akan mengembalikan JSON {success:false, message:"..."} dengan kode 401.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {

    if (defined('IS_API') && IS_API === true) {
        header('Content-Type: application/json');
        http_response_code(401);
        echo json_encode([
            "success" => false,
            "message" => "Sesi Anda telah berakhir. Silakan login kembali.",
            "data"    => []
        ]);
        exit;
    }

    header('Location: login.php');
    exit;
}