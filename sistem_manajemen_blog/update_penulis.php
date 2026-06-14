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
    $nama_depan = trim($_POST['nama_depan'] ?? '');
    $nama_belakang = trim($_POST['nama_belakang'] ?? '');
    $user_name = trim($_POST['user_name'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($nama_depan) || empty($nama_belakang) || empty($user_name)) {
        $response["message"] = "Semua field harus diisi";
        echo json_encode($response);
        exit;
    }

    if (!empty($password) && strlen($password) < 6) {
        $response["message"] = "Password minimal 6 karakter";
        echo json_encode($response);
        exit;
    }
    
    // Ambil data lama
    $stmt = $koneksi->prepare("SELECT foto FROM penulis WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $old_data = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    
    $foto = $old_data['foto'];
    
    // Upload foto baru jika ada
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $file_type = finfo_file($finfo, $_FILES['foto']['tmp_name']);
        finfo_close($finfo);
        
        $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
        if (!in_array($file_type, $allowed_types)) {
            $response["message"] = "Tipe file tidak diperbolehkan";
            echo json_encode($response);
            exit;
        }
        
        if ($_FILES['foto']['size'] > 2 * 1024 * 1024) {
            $response["message"] = "Ukuran file maksimal 2MB";
            echo json_encode($response);
            exit;
        }
        
        // Hapus foto lama
        $upload_dir = __DIR__ . '/uploads_penulis/';
        if (!is_dir($upload_dir)) { mkdir($upload_dir, 0755, true); }
        if ($foto !== 'default.png' && file_exists($upload_dir . $foto)) {
            unlink($upload_dir . $foto);
        }
        
        $ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
        $foto = 'penulis_' . time() . '_' . uniqid() . '.' . $ext;
        $upload_path = $upload_dir . $foto;
        
        if (!move_uploaded_file($_FILES['foto']['tmp_name'], $upload_path)) {
            $response["message"] = "Gagal mengupload foto";
            echo json_encode($response);
            exit;
        }
    }
    
    // Update database
    if (!empty($password)) {
        $hashed_password = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $koneksi->prepare("UPDATE penulis SET nama_depan = ?, nama_belakang = ?, user_name = ?, password = ?, foto = ? WHERE id = ?");
        $stmt->bind_param("sssssi", $nama_depan, $nama_belakang, $user_name, $hashed_password, $foto, $id);
    } else {
        $stmt = $koneksi->prepare("UPDATE penulis SET nama_depan = ?, nama_belakang = ?, user_name = ?, foto = ? WHERE id = ?");
        $stmt->bind_param("ssssi", $nama_depan, $nama_belakang, $user_name, $foto, $id);
    }
    
    if ($stmt->execute()) {
        $response["success"] = true;
        $response["message"] = "Penulis berhasil diupdate";

        // Jika user yang sedang login mengubah datanya sendiri, sinkronkan session
        if ((int)$id === (int)($_SESSION['user_id'] ?? 0)) {
            $_SESSION['nama_depan']   = $nama_depan;
            $_SESSION['nama_belakang'] = $nama_belakang;
            $_SESSION['user_name']    = $user_name;
            $_SESSION['foto']         = $foto;
        }
    } else {
        if ($koneksi->errno === 1062) {
            $response["message"] = "Username sudah digunakan";
        } else {
            $response["message"] = "Gagal mengupdate: " . $stmt->error;
        }
    }
    
    $stmt->close();
    
} catch (Exception $e) {
    $response["message"] = "Error: " . $e->getMessage();
}

echo json_encode($response);
?>