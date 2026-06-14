<?php
error_reporting(0);
ini_set('display_errors', 0);
header('Content-Type: application/json');

$host = "localhost";
$user = "root";
$pass = "12345678";
$db = "db_blog";

$koneksi = new mysqli($host, $user, $pass, $db);

if ($koneksi->connect_error) {
    echo json_encode([
        "success" => false,
        "message" => "Koneksi gagal: " . $koneksi->connect_error,
        "data" => []
    ]);
    exit;
}

$koneksi->set_charset("utf8mb4");
?>