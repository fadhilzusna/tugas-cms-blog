<?php
error_reporting(0);
ini_set('display_errors', 0);
header('Content-Type: application/json');

require_once 'koneksi.php';

define('IS_API', true);
require_once 'cek_login.php';

$id = $_GET['id'] ?? 0;

try {
    $stmt = $koneksi->prepare("SELECT * FROM kategori_artikel WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        echo json_encode([
            "success" => true,
            "message" => "Data ditemukan",
            "data" => $result->fetch_assoc()
        ]);
    } else {
        echo json_encode([
            "success" => false,
            "message" => "Kategori tidak ditemukan",
            "data" => null
        ]);
    }
    $stmt->close();
} catch (Exception $e) {
    echo json_encode([
        "success" => false,
        "message" => "Error: " . $e->getMessage(),
        "data" => null
    ]);
}
?>