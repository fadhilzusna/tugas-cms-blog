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
    
    // Ambil data gambar untuk dihapus
    $stmt = $koneksi->prepare("SELECT gambar FROM artikel WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $artikel_data = $result->fetch_assoc();
    $stmt->close();
    
    // Hapus file gambar
    if ($artikel_data && $artikel_data['gambar'] && file_exists(__DIR__ . '/uploads_artikel/' . $artikel_data['gambar'])) {
        unlink(__DIR__ . '/uploads_artikel/' . $artikel_data['gambar']);
    }
    
    // Hapus data artikel
    $stmt = $koneksi->prepare("DELETE FROM artikel WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        $response["success"] = true;
        $response["message"] = "Artikel berhasil dihapus";
    } else {
        $response["message"] = "Gagal menghapus: " . $stmt->error;
    }
    
    $stmt->close();
    
} catch (Exception $e) {
    $response["message"] = "Error: " . $e->getMessage();
}

echo json_encode($response);
?>