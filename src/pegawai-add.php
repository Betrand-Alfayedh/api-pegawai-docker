<?php
header('Content-Type: application/json');

// ✅ Wajib: izinkan akses dari Flutter (CORS)
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

// ✅ Handle preflight request (Flutter Web / browser biasanya kirim OPTIONS dulu)
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// 🔹 Koneksi ke database (Docker service name: db)
$con = new mysqli('db', 'root', 'passku', 'db_clinic');
if ($con->connect_error) {
    echo json_encode(['isSuccess' => false, 'message' => 'DB connect error']);
    exit;
}

// 🔹 Ambil data dari request (POST)
$name       = trim($_POST['name'] ?? '');
$role       = trim($_POST['role'] ?? '');
$phone      = trim($_POST['phone'] ?? '');
$email      = trim($_POST['email'] ?? '');
$department = trim($_POST['department'] ?? '');

// 🔹 Validasi input
if ($name === '' || $role === '' || $phone === '' || $email === '' || $department === '') {
    echo json_encode(['isSuccess' => false, 'message' => 'Semua field wajib diisi']);
    exit;
}

// 🔹 Query insert data ke tabel employees
$stmt = $con->prepare("
    INSERT INTO employees (name, role, phone, email, department, created_at, updated_at)
    VALUES (?, ?, ?, ?, ?, NOW(), NOW())
");
$stmt->bind_param("sssss", $name, $role, $phone, $email, $department);

// 🔹 Eksekusi dan respon hasil
if ($stmt->execute()) {
    echo json_encode([
        'isSuccess' => true,
        'message' => 'Data pegawai berhasil ditambahkan'
    ]);
} else {
    echo json_encode([
        'isSuccess' => false,
        'message' => 'Gagal menambah data pegawai: ' . $stmt->error
    ]);
}

$stmt->close();
$con->close();
?>
