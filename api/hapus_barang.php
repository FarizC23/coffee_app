<?php
include '../db/koneksi.php';

$id = (int)($_GET['id'] ?? 0);
if (!$id) {
    http_response_code(400);
    exit;
}

// Cek apakah ada pengajuan aktif
$check = $conn->prepare("SELECT id FROM pengajuan WHERE barang_id = ? AND status IN ('diajukan', 'disetujui')");
$check->bind_param("i", $id);
$check->execute();
if ($check->get_result()->num_rows > 0) {
    http_response_code(400);
    echo "Tidak bisa hapus: masih ada pengajuan aktif";
    exit;
}

$stmt = $conn->prepare("DELETE FROM barang WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    echo "OK";
} else {
    http_response_code(500);
    echo "Gagal";
}

$stmt->close();
$conn->close();
?>