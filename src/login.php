<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
  http_response_code(200);
  exit;
}

$con = new mysqli('db', 'root', 'passku', 'db_clinic');
if ($con->connect_error) die(json_encode(['isSuccess' => false, 'message' => 'DB connect error']));

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

if ($username == '' || $password == '') {
  echo json_encode(['isSuccess' => false, 'message' => 'username & password required']);
  exit;
}

$u = $con->real_escape_string($username);

// Ambil hash password dari DB
$sql = "SELECT id, username, email, password FROM users WHERE username='$u' OR email='$u' LIMIT 1";
$res = $con->query($sql);

if ($res && $res->num_rows > 0) {
  $row = $res->fetch_assoc();
  $hashedPassword = $row['password'];

  // Cek password dengan password_verify
  if (password_verify($password, $hashedPassword)) {
    // hapus password dari data yang dikirim ke frontend
    unset($row['password']);
    echo json_encode(['isSuccess' => true, 'message' => 'Login sukses', 'data' => $row]);
  } else {
    echo json_encode(['isSuccess' => false, 'message' => 'Login gagal, password salah']);
  }
} else {
  echo json_encode(['isSuccess' => false, 'message' => 'Login gagal, user tidak ditemukan']);
}
