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

// 🔹 Koneksi ke database
$con = new mysqli('db', 'root', 'passku', 'db_clinic');
if ($con->connect_error) {
    echo json_encode(['isSuccess' => false, 'message' => 'DB connect error']);
    exit;
}

// 🔹 Ambil data user dari tabel `users`
$res = $con->query("SELECT id, fullname, username, email, created_at FROM users ORDER BY id ASC");

$data = [];
if ($res) {
    while ($row = $res->fetch_assoc()) {
        $data[] = [
            'id'         => (int)$row['id'],
            'fullname'   => $row['fullname'],
            'username'   => $row['username'],
            'email'      => $row['email'],
            'created_at' => $row['created_at']
        ];
    }

    echo json_encode([
        'isSuccess' => true,
        'message' => 'Data user berhasil diambil',
        'data' => $data
    ]);
} else {
    echo json_encode([
        'isSuccess' => false,
        'message' => 'Gagal mengambil data user: ' . $con->error
    ]);
}

$con->close();
?>
