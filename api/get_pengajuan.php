<?php
header('Content-Type: application/json');
include '../db/koneksi.php';

$sql = "
    SELECT p.*, u.lokasi AS lokasi_user
    FROM pengajuan p
    JOIN users u ON p.diajukan_oleh = u.username
    ORDER BY p.created_at DESC
";

$result = $conn->query($sql);
$pengajuan = [];

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        // Ambil detail item
        $stmt = $conn->prepare("
            SELECT pd.*, b.nama AS nama_barang 
            FROM pengajuan_detail pd
            JOIN barang b ON pd.barang_id = b.id
            WHERE pd.pengajuan_id = ?
        ");
        $stmt->bind_param("i", $row['id']);
        $stmt->execute();
        $detailResult = $stmt->get_result();
        $row['items'] = [];
        while ($detail = $detailResult->fetch_assoc()) {
            $row['items'][] = $detail;
        }
        $stmt->close();

        $pengajuan[] = $row;
    }
}

echo json_encode($pengajuan);
$conn->close();
?>