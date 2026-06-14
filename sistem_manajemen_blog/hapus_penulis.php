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
    
    // Cek apakah penulis memiliki artikel
    $stmt = $koneksi->prepare("SELECT COUNT(*) as count FROM artikel WHERE id_penulis = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $data = $result->fetch_assoc();
    $stmt->close();
    
    if ($data['count'] > 0) {
        $response["message"] = "Penulis tidak dapat dihapus karena masih memiliki " . $data['count'] . " artikel";
        echo json_encode($response);
        exit;
    }

    // Cegah penulis menghapus akunnya sendiri saat sedang login
    if ((int)$id === (int)($_SESSION['user_id'] ?? 0)) {
        $response["message"] = "Tidak dapat menghapus akun yang sedang digunakan untuk login";
        echo json_encode($response);
        exit;
    }
    
    // Ambil data foto
    $stmt = $koneksi->prepare("SELECT foto FROM penulis WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $penulis_data = $result->fetch_assoc();
    $stmt->close();
    
    // Hapus foto jika bukan default
    if ($penulis_data && $penulis_data['foto'] !== 'default.png' && file_exists(__DIR__ . '/uploads_penulis/' . $penulis_data['foto'])) {
        unlink(__DIR__ . '/uploads_penulis/' . $penulis_data['foto']);
    }
    
    // Hapus data penulis
    $stmt = $koneksi->prepare("DELETE FROM penulis WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        $response["success"] = true;
        $response["message"] = "Penulis berhasil dihapus";
    } else {
        $response["message"] = "Gagal menghapus: " . $stmt->error;
    }
    
    $stmt->close();
    
} catch (Exception $e) {
    $response["message"] = "Error: " . $e->getMessage();
}

echo json_encode($response);
?>