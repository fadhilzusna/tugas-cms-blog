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
    $id = $_POST['id'] ?? 0;
    $id_penulis = $_POST['id_penulis'] ?? 0;
    $id_kategori = $_POST['id_kategori'] ?? 0;
    $judul = trim($_POST['judul'] ?? '');
    $isi = trim($_POST['isi'] ?? '');
    
    if (empty($id_penulis) || empty($id_kategori) || empty($judul) || empty($isi)) {
        $response["message"] = "Semua field harus diisi";
        echo json_encode($response);
        exit;
    }

    if (mb_strlen($judul) > 255) {
        $response["message"] = "Judul maksimal 255 karakter";
        echo json_encode($response);
        exit;
    }
    
    // Ambil data gambar lama
    $stmt = $koneksi->prepare("SELECT gambar FROM artikel WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $old_data = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    
    $gambar = $old_data['gambar'];
    
    // Upload gambar baru jika ada
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === UPLOAD_ERR_OK) {
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $file_type = finfo_file($finfo, $_FILES['gambar']['tmp_name']);
        finfo_close($finfo);
        
        $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
        if (!in_array($file_type, $allowed_types)) {
            $response["message"] = "Tipe file tidak diperbolehkan";
            echo json_encode($response);
            exit;
        }
        
        if ($_FILES['gambar']['size'] > 2 * 1024 * 1024) {
            $response["message"] = "Ukuran file maksimal 2MB";
            echo json_encode($response);
            exit;
        }
        
        // Hapus gambar lama
        $upload_dir = __DIR__ . '/uploads_artikel/';
        if (!is_dir($upload_dir)) { mkdir($upload_dir, 0755, true); }
        if ($gambar && file_exists($upload_dir . $gambar)) {
            unlink($upload_dir . $gambar);
        }
        
        $ext = strtolower(pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION));
        $gambar = 'artikel_' . time() . '_' . uniqid() . '.' . $ext;
        $upload_path = $upload_dir . $gambar;
        
        if (!move_uploaded_file($_FILES['gambar']['tmp_name'], $upload_path)) {
            $response["message"] = "Gagal mengupload gambar";
            echo json_encode($response);
            exit;
        }
    }
    
    // Update database
    $stmt = $koneksi->prepare("UPDATE artikel SET id_penulis = ?, id_kategori = ?, judul = ?, isi = ?, gambar = ? WHERE id = ?");
    $stmt->bind_param("iisssi", $id_penulis, $id_kategori, $judul, $isi, $gambar, $id);
    
    if ($stmt->execute()) {
        $response["success"] = true;
        $response["message"] = "Artikel berhasil diupdate";
    } else {
        $response["message"] = "Gagal mengupdate: " . $stmt->error;
    }
    
    $stmt->close();
    
} catch (Exception $e) {
    $response["message"] = "Error: " . $e->getMessage();
}

echo json_encode($response);
?>