<?php
header('Content-Type: application/json');
include '../db/koneksi.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    echo json_encode(null);
    exit;
}

// Ambil header
$stmt = $conn->prepare("SELECT * FROM pengajuan WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$pengajuan = $result->fetch_assoc();
$stmt->close();

if (!$pengajuan) {
    echo json_encode(null);
    exit;
}

// Ambil detail
$stmt = $conn->prepare("
    SELECT pd.*, b.nama AS nama_barang 
    FROM pengajuan_detail pd
    JOIN barang b ON pd.barang_id = b.id
    WHERE pd.pengajuan_id = ?
");
$stmt->bind_param("i", $id);
$stmt->execute();
$detailResult = $stmt->get_result();
$pengajuan['items'] = [];
while ($detail = $detailResult->fetch_assoc()) {
    $pengajuan['items'][] = $detail;
}
$stmt->close();

echo json_encode($pengajuan);
$conn->close();
?>