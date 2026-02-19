<?php
include '../db/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit;
}

$nama = trim($_POST['nama'] ?? '');
$stok = (int)($_POST['stok'] ?? 0);
$satuan = trim($_POST['satuan'] ?? '');

if (!$nama || !$satuan) {
    http_response_code(400);
    echo "Nama dan satuan wajib diisi";
    exit;
}

$stmt = $conn->prepare("INSERT INTO barang (nama, stok, satuan) VALUES (?, ?, ?)");
$stmt->bind_param("sis", $nama, $stok, $satuan);

if ($stmt->execute()) {
    echo "OK";
} else {
    http_response_code(500);
    echo "Gagal";
}

$stmt->close();
$conn->close();
?>