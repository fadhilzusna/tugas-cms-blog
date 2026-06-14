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
    $nama_depan   = trim($_POST['nama_depan'] ?? '');
    $nama_belakang = trim($_POST['nama_belakang'] ?? '');
    $user_name    = trim($_POST['user_name'] ?? '');
    $password     = $_POST['password'] ?? '';

    if (empty($nama_depan) || empty($nama_belakang) || empty($user_name) || empty($password)) {
        $response["message"] = "Semua field harus diisi";
        echo json_encode($response);
        exit;
    }

    if (mb_strlen($nama_depan) > 100 || mb_strlen($nama_belakang) > 100) {
        $response["message"] = "Nama depan/belakang maksimal 100 karakter";
        echo json_encode($response);
        exit;
    }

    if (mb_strlen($user_name) > 50) {
        $response["message"] = "Username maksimal 50 karakter";
        echo json_encode($response);
        exit;
    }

    if (strlen($password) < 6) {
        $response["message"] = "Password minimal 6 karakter";
        echo json_encode($response);
        exit;
    }

    // Upload foto
    $foto = 'default.png';
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {

        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $file_type = finfo_file($finfo, $_FILES['foto']['tmp_name']);
        finfo_close($finfo);

        $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
        if (!in_array($file_type, $allowed_types)) {
            $response["message"] = "Tipe file tidak diperbolehkan. Gunakan JPG, PNG, atau GIF";
            echo json_encode($response);
            exit;
        }

        if ($_FILES['foto']['size'] > 2 * 1024 * 1024) {
            $response["message"] = "Ukuran file maksimal 2MB";
            echo json_encode($response);
            exit;
        }

        $upload_dir = __DIR__ . '/uploads_penulis/';
        if (!is_dir($upload_dir)) {
            $response["message"] = "Folder uploads_penulis tidak ditemukan!";
            echo json_encode($response);
            exit;
        }

        if (!is_writable($upload_dir)) {
            $response["message"] = "Folder uploads_penulis tidak bisa ditulis. Cek permission folder!";
            echo json_encode($response);
            exit;
        }

        $ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
        $foto = 'penulis_' . time() . '_' . uniqid() . '.' . $ext;
        $upload_path = $upload_dir . $foto;

        if (!move_uploaded_file($_FILES['foto']['tmp_name'], $upload_path)) {
            $response["message"] = "Gagal memindahkan file foto";
            echo json_encode($response);
            exit;
        }
    }

    // Hash password
    $hashed_password = password_hash($password, PASSWORD_BCRYPT);

    // Insert ke database (Prepared Statement)
    $stmt = $koneksi->prepare("INSERT INTO penulis (nama_depan, nama_belakang, user_name, password, foto) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $nama_depan, $nama_belakang, $user_name, $hashed_password, $foto);

    if ($stmt->execute()) {
        $response["success"] = true;
        $response["message"] = "Penulis berhasil ditambahkan";
        $response["data"] = ["id" => $koneksi->insert_id];
    } else {
        if ($koneksi->errno === 1062) {
            $response["message"] = "Username sudah digunakan";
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