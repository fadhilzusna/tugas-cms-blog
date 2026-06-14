<?php
error_reporting(0);
ini_set('display_errors', 0);
header('Content-Type: application/json');

require_once 'koneksi.php';

define('IS_API', true);
require_once 'cek_login.php';

try {
    $sql = "SELECT 
                artikel.id,
                artikel.judul,
                artikel.isi,
                artikel.gambar,
                artikel.hari_tanggal,
                artikel.id_penulis,
                artikel.id_kategori,
                penulis.nama_depan,
                penulis.nama_belakang,
                CONCAT(penulis.nama_depan, ' ', penulis.nama_belakang) as nama_penulis,
                kategori_artikel.nama_kategori
            FROM artikel
            JOIN penulis ON artikel.id_penulis = penulis.id
            JOIN kategori_artikel ON artikel.id_kategori = kategori_artikel.id
            ORDER BY artikel.id DESC";
    
    $result = $koneksi->query($sql);
    
    $data = [];
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
    
    echo json_encode([
        "success" => true,
        "data" => $data
    ]);
} catch (Exception $e) {
    echo json_encode([
        "success" => false,
        "data" => []
    ]);
}
?>