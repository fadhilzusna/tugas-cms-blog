<?php
error_reporting(0);
ini_set('display_errors', 0);
header('Content-Type: application/json');

require_once 'koneksi.php';

define('IS_API', true);
require_once 'cek_login.php';

$penulis_result = $koneksi->query("SELECT id, nama_depan, nama_belakang FROM penulis");
$penulis = [];
while ($row = $penulis_result->fetch_assoc()) { $penulis[] = $row; }

$kategori_result = $koneksi->query("SELECT id, nama_kategori FROM kategori_artikel");
$kategori = [];
while ($row = $kategori_result->fetch_assoc()) { $kategori[] = $row; }

echo json_encode(['penulis' => $penulis, 'kategori' => $kategori]);
?>