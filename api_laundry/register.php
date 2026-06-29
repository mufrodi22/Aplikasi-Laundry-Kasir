<?php
header("Content-Type: application/json");
include 'koneksi.php';

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';
$nama_lengkap = $_POST['nama_lengkap'] ?? '';

if (empty($username) || empty($password) || empty($nama_lengkap)) {
    echo json_encode(array("status" => "error", "message" => "Semua data wajib diisi"));
    exit();
}

// Enkripsi password demi keamanan database
$password_hashed = password_hash($password, PASSWORD_BCRYPT);

$query = "INSERT INTO users (username, password, nama_lengkap) VALUES ('$username', '$password_hashed', '$nama_lengkap')";

if (mysqli_query($konek, $query)) {
    echo json_encode(array("status" => "success", "message" => "Registrasi kasir berhasil"));
} else {
    echo json_encode(array("status" => "error", "message" => "Username sudah terdaftar atau gagal menyimpan"));
}
?>