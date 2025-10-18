<?php
header('Content-Type: application/json');

// ✅ Izinkan akses dari Flutter (CORS)
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

// ✅ Handle preflight request (Flutter Web kirim OPTIONS sebelum POST)
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// 🔹 Koneksi ke database (Docker host name: db)
$con = new mysqli('db', 'root', 'passku', 'db_clinic');
if ($con->connect_error) {
    echo json_encode(['isSuccess' => false, 'message' => 'DB connect error']);
    exit;
}

// 🔹 Ambil ID dari request
$id = $_POST['id'] ?? null;
if (!$id || !is_numeric($id)) {
    echo json_encode(['isSuccess' => false, 'message' => 'ID pegawai wajib diisi dan harus angka']);
    exit;
}

// 🔹 Hapus data pegawai berdasarkan ID
$stmt = $con->prepare("DELETE FROM employees WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    echo json_encode([
        'isSuccess' => true,
        'message' => 'Data pegawai berhasil dihapus'
    ]);
} else {
    echo json_encode([
        'isSuccess' => false,
        'message' => 'Gagal menghapus data pegawai: ' . $stmt->error
    ]);
}

$stmt->close();
$con->close();
?>
