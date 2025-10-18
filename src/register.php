<?php
header('Content-Type: application/json');

// ✅ Izinkan akses dari Flutter (CORS)
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

// ✅ Handle preflight (OPTIONS) request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// 🔹 Koneksi ke database (untuk Docker, host = 'db')
$con = new mysqli('db', 'root', 'passku', 'db_clinic');
if ($con->connect_error) {
    echo json_encode(['isSuccess' => false, 'message' => 'DB connect error: ' . $con->connect_error]);
    exit;
}

// 🔹 Ambil data dari POST
$fullname = trim($_POST['fullname'] ?? '');
$username = trim($_POST['username'] ?? '');
$email    = trim($_POST['email'] ?? '');
$password = trim($_POST['password'] ?? '');
$confirm_password = trim($_POST['confirm_password'] ?? '');

// 🔹 Validasi input
if ($fullname === '' || $username === '' || $email === '' || $password === '' || $confirm_password === '') {
    echo json_encode(['isSuccess' => false, 'message' => 'Semua field wajib diisi']);
    exit;
}

if ($password !== $confirm_password) {
    echo json_encode(['isSuccess' => false, 'message' => 'Password dan konfirmasi password tidak sama']);
    exit;
}

// 🔹 Escape input
$u = $con->real_escape_string($username);
$e = $con->real_escape_string($email);
$f = $con->real_escape_string($fullname);
$p = password_hash($password, PASSWORD_BCRYPT);

// 🔹 Cek duplikat username/email
$res = $con->query("SELECT id FROM users WHERE username='$u' OR email='$e' LIMIT 1");
if ($res && $res->num_rows > 0) {
    echo json_encode(['isSuccess' => false, 'message' => 'Username atau email sudah digunakan']);
    exit;
}

// 🔹 Insert user baru
$stmt = $con->prepare("INSERT INTO users (fullname, username, password, email, created_at) VALUES (?, ?, ?, ?, NOW())");
$stmt->bind_param("ssss", $f, $u, $p, $e);

if ($stmt->execute()) {
    echo json_encode(['isSuccess' => true, 'message' => 'Register berhasil']);
} else {
    echo json_encode(['isSuccess' => false, 'message' => 'Gagal register: ' . $stmt->error]);
}

$stmt->close();
$con->close();
?>
