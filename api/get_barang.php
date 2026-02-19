<?php
header('Content-Type: application/json');
include '../db/koneksi.php';

$sql = "SELECT * FROM barang ORDER BY nama";
$result = $conn->query($sql);

$barang = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $barang[] = $row;
    }
}

echo json_encode($barang);
$conn->close();
?>