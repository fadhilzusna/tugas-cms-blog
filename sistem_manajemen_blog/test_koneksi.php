<?php
require_once 'koneksi.php';

if ($koneksi->connect_error) {
    echo "Koneksi Gagal: " . $koneksi->connect_error;
} else {
    // Ambil nama database secara aman menggunakan query SQL
    $result = $koneksi->query("SELECT DATABASE()");
    $row = $result->fetch_row();
    echo "Koneksi Berhasil ke database: " . ($row[0] ? $row[0] : "db_blog");
}
?>