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

    // Validasi id_penulis dan id_kategori benar-benar ada (mencegah FK error / data sampah)
    $stmt = $koneksi->prepare("SELECT id FROM penulis WHERE id = ?");
    $stmt->bind_param("i", $id_penulis);
    $stmt->execute();
    if ($stmt->get_result()->num_rows === 0) {
        $stmt->close();
        $response["message"] = "Penulis tidak valid";
        echo json_encode($response);
        exit;
    }
    $stmt->close();

    $stmt = $koneksi->prepare("SELECT id FROM kategori_artikel WHERE id = ?");
    $stmt->bind_param("i", $id_kategori);
    $stmt->execute();
    if ($stmt->get_result()->num_rows === 0) {
        $stmt->close();
        $response["message"] = "Kategori tidak valid";
        echo json_encode($response);
        exit;
    }
    $stmt->close();
    
    // Generate hari_tanggal
    date_default_timezone_set('Asia/Jakarta');
    $hari = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
    $bulan = [
        1=>'Januari', 2=>'Februari', 3=>'Maret', 4=>'April',
        5=>'Mei', 6=>'Juni', 7=>'Juli', 8=>'Agustus',
        9=>'September', 10=>'Oktober', 11=>'November', 12=>'Desember'
    ];
    $sekarang = new DateTime();
    $nama_hari = $hari[$sekarang->format('w')];
    $tanggal = $sekarang->format('j');
    $nama_bulan = $bulan[(int)$sekarang->format('n')];
    $tahun = $sekarang->format('Y');
    $jam = $sekarang->format('H:i');
    $hari_tanggal = "$nama_hari, $tanggal $nama_bulan $tahun | $jam";
    
    // Upload gambar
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
        
        $ext = strtolower(pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION));
        $filename = 'artikel_' . time() . '_' . uniqid() . '.' . $ext;
        $upload_dir = __DIR__ . '/uploads_artikel/';
        if (!is_dir($upload_dir)) { mkdir($upload_dir, 0755, true); }
        $upload_path = $upload_dir . $filename;
        
        if (!move_uploaded_file($_FILES['gambar']['tmp_name'], $upload_path)) {
            $response["message"] = "Gagal mengupload gambar";
            echo json_encode($response);
            exit;
        }
        
        $gambar = $filename;
    } else {
        $response["message"] = "Gambar wajib diunggah";
        echo json_encode($response);
        exit;
    }
    
    // Insert ke database
    $stmt = $koneksi->prepare("INSERT INTO artikel (id_penulis, id_kategori, judul, isi, gambar, hari_tanggal) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("iissss", $id_penulis, $id_kategori, $judul, $isi, $gambar, $hari_tanggal);
    
    if ($stmt->execute()) {
        $response["success"] = true;
        $response["message"] = "Artikel berhasil ditambahkan";
        $response["data"] = ["id" => $koneksi->insert_id];
    } else {
        $response["message"] = "Gagal menyimpan: " . $stmt->error;
    }
    
    $stmt->close();
    
} catch (Exception $e) {
    $response["message"] = "Error: " . $e->getMessage();
}

echo json_encode($response);
?>