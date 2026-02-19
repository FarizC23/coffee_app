<?php
header('Content-Type: application/json');
include '../db/koneksi.php';

$sql = "SELECT id, username, role, lokasi FROM users ORDER BY role, username";
$result = $conn->query($sql);

$users = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $users[] = $row;
    }
}

echo json_encode($users);
$conn->close();
?>