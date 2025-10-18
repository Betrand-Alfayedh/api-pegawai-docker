<?php
header('Content-Type: application/json');

// ✅ Izinkan akses dari Flutter (CORS)
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

// ✅ Handle preflight request (Flutter web kirim OPTIONS dulu)
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// 🔹 Koneksi ke database (Docker pakai host 'db')
$con = new mysqli('db', 'root', 'passku', 'db_clinic');
if ($con->connect_error) {
    echo json_encode(['isSuccess' => false, 'message' => 'DB connect error']);
    exit;
}

// 🔹 Ambil data dari request
$id         = $_POST['id'] ?? null;
$name       = $_POST['name'] ?? '';
$role       = $_POST['role'] ?? '';
$phone      = $_POST['phone'] ?? '';
$email      = $_POST['email'] ?? '';
$department = $_POST['department'] ?? '';

// 🔸 Validasi ID
if (!$id || !is_numeric($id)) {
    echo json_encode(['isSuccess' => false, 'message' => 'ID pegawai wajib diisi dan harus angka']);
    exit;
}

// 🔸 Validasi field wajib
if (empty($name) || empty($role) || empty($phone) || empty($email) || empty($department)) {
    echo json_encode(['isSuccess' => false, 'message' => 'Semua field wajib diisi']);
    exit;
}

// 🔹 Update data pegawai
$stmt = $con->prepare("
    UPDATE employees 
    SET name = ?, role = ?, phone = ?, email = ?, department = ?, updated_at = NOW()
    WHERE id = ?
");
$stmt->bind_param("sssssi", $name, $role, $phone, $email, $department, $id);

if ($stmt->execute()) {
    echo json_encode(['isSuccess' => true, 'message' => 'Data pegawai berhasil diperbarui']);
} else {
    echo json_encode(['isSuccess' => false, 'message' => 'Gagal memperbarui data pegawai: ' . $stmt->error]);
}

$stmt->close();
$con->close();
?>
