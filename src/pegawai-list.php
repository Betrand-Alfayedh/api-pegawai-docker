<?php
header('Content-Type: application/json');

// ✅ Tambahan penting agar Flutter bisa akses (CORS fix)
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

// 🔹 Koneksi ke database (sesuaikan kredensial Docker kamu)
$con = new mysqli('db', 'root', 'passku', 'db_clinic');
if ($con->connect_error) {
    echo json_encode(['isSuccess' => false, 'message' => 'DB connect error']);
    exit;
}

// 🔹 Ambil semua data pegawai
$sql = "SELECT id, name, role, phone, email, department, created_at, updated_at 
        FROM employees ORDER BY id DESC";

$res = $con->query($sql);
$data = [];

if ($res && $res->num_rows > 0) {
    while ($r = $res->fetch_assoc()) {
        $data[] = [
            'id' => (int)$r['id'],
            'name' => $r['name'],
            'role' => $r['role'],
            'phone' => $r['phone'],
            'email' => $r['email'],
            'department' => $r['department'],
            'created_at' => $r['created_at'],
            'updated_at' => $r['updated_at']
        ];
    }
}

// 🔹 Kirimkan response JSON ke Flutter
echo json_encode([
    'isSuccess' => true,
    'message' => 'Data pegawai berhasil diambil',
    'data' => $data
]);

$con->close();
?>
