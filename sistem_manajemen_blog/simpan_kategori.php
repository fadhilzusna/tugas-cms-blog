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

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode($response);
    exit;
}

try {
    $nama_kategori = trim($_POST['nama_kategori'] ?? '');
    $keterangan = trim($_POST['keterangan'] ?? '');
    
    if (empty($nama_kategori)) {
        $response["message"] = "Nama kategori harus diisi";
        echo json_encode($response);
        exit;
    }

    if (mb_strlen($nama_kategori) > 100) {
        $response["message"] = "Nama kategori maksimal 100 karakter";
        echo json_encode($response);
        exit;
    }
    
    $stmt = $koneksi->prepare("INSERT INTO kategori_artikel (nama_kategori, keterangan) VALUES (?, ?)");
    $stmt->bind_param("ss", $nama_kategori, $keterangan);
    
    if ($stmt->execute()) {
        $response["success"] = true;
        $response["message"] = "Kategori berhasil ditambahkan";
        $response["data"] = ["id" => $koneksi->insert_id];
    } else {
        if ($koneksi->errno === 1062) {
            $response["message"] = "Nama kategori sudah digunakan";
        } else {
            $response["message"] = "Gagal menyimpan: " . $stmt->error;
        }
    }
    
    $stmt->close();
    
} catch (Exception $e) {
    $response["message"] = "Error: " . $e->getMessage();
}

echo json_encode($response);
?>