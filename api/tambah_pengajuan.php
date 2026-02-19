<?php
session_start();
header('Content-Type: application/json');
include '../db/koneksi.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['error' => 'Harus login']);
    exit;
}

// Buat folder uploads jika belum ada
$uploadDir = '../uploads';
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

// Ambil data JSON
$json_items = $_POST['items'] ?? '';
if (!$json_items) {
    echo json_encode(['error' => 'Items tidak ditemukan']);
    exit;
}

$items = json_decode($json_items, true);
if (json_last_error() !== JSON_ERROR_NONE) {
    echo json_encode(['error' => 'Data items tidak valid: ' . json_last_error_msg()]);
    exit;
}

if (empty($items)) {
    echo json_encode(['error' => 'Harus pilih minimal 1 barang']);
    exit;
}

$username = $_SESSION['username'];

// Ambil lokasi user
$stmt = $conn->prepare("SELECT lokasi FROM users WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$lokasi = $user['lokasi'] ?? 'Tidak diketahui';
$stmt->close();

// Handle upload foto
$foto = null;
if (!empty($_FILES['foto']['name'])) {
    $fileName = uniqid() . "_" . basename($_FILES["foto"]["name"]);
    $targetFile = $uploadDir . '/' . $fileName;
    $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));

    $check = getimagesize($_FILES["foto"]["tmp_name"]);
    if ($check !== false && in_array($imageFileType, ['jpg', 'jpeg', 'png', 'gif'])) {
        if (move_uploaded_file($_FILES["foto"]["tmp_name"], $targetFile)) {
            $foto = $fileName;
        } else {
            echo json_encode(['error' => 'Gagal simpan file foto']);
            exit;
        }
    } else {
        echo json_encode(['error' => 'Format foto tidak didukung']);
        exit;
    }
}

// Simpan header pengajuan
$stmt = $conn->prepare("INSERT INTO pengajuan (diajukan_oleh, lokasi, total_item, status, foto) VALUES (?, ?, ?, ?, ?)");
$total_item = count($items);
$status = 'diajukan';
$stmt->bind_param("ssiss", $username, $lokasi, $total_item, $status, $foto);

if (!$stmt->execute()) {
    echo json_encode(['error' => 'Gagal simpan header: ' . $stmt->error]);
    $stmt->close();
    exit;
}

$pengajuan_id = $stmt->insert_id;
$stmt->close();

// Simpan detail item
foreach ($items as $item) {
    $barang_id = $item['barang_id'] ?? 0;
    $jumlah = $item['jumlah'] ?? 0;

    if (!$barang_id || $jumlah <= 0) {
        continue;
    }

    $stmt = $conn->prepare("INSERT INTO pengajuan_detail (pengajuan_id, barang_id, jumlah) VALUES (?, ?, ?)");
    $stmt->bind_param("iii", $pengajuan_id, $barang_id, $jumlah);

    if (!$stmt->execute()) {
        echo json_encode(['error' => 'Gagal simpan detail: ' . $stmt->error]);
        $stmt->close();
        exit;
    }
    $stmt->close();
}

echo json_encode(['success' => true, 'id' => $pengajuan_id]);
$conn->close();
?>