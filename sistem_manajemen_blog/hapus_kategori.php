<?php
error_reporting(0);
ini_set('display_errors', 0);
header('Content-Type: application/json');

require_once 'koneksi.php';

define('IS_API', true);
require_once 'cek_login.php';

$response = [
    "success" => false,
    "message" => "",
    "data" => null
];

try {
    $id = $_GET['id'] ?? 0;
    
    // Cek apakah kategori memiliki artikel
    $stmt = $koneksi->prepare("SELECT COUNT(*) as count FROM artikel WHERE id_kategori = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $data = $result->fetch_assoc();
    $stmt->close();
    
    if ($data['count'] > 0) {
        $response["message"] = "Kategori tidak dapat dihapus karena masih memiliki " . $data['count'] . " artikel";
        echo json_encode($response);
        exit;
    }
    
    // Hapus data kategori
    $stmt = $koneksi->prepare("DELETE FROM kategori_artikel WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        $response["success"] = true;
        $response["message"] = "Kategori berhasil dihapus";
    } else {
        $response["message"] = "Gagal menghapus: " . $stmt->error;
    }
    
    $stmt->close();
    
} catch (Exception $e) {
    $response["message"] = "Error: " . $e->getMessage();
}

echo json_encode($response);
?>