<?php
header("Content-Type: application/json");
include 'koneksi.php';

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

$query = "SELECT * FROM users WHERE username = '$username'";
$result = mysqli_query($konek, $query);

if (mysqli_num_rows($result) > 0) {
    $user = mysqli_fetch_assoc($result);
    
    // Verifikasi password yang di-input dengan password terenkripsi di database
    if (password_verify($password, $user['password'])) {
        echo json_encode(array(
            "status" => "success",
            "message" => "Login berhasil",
            "data" => array(
                "id" => $user['id'],
                "username" => $user['username'],
                "nama_lengkap" => $user['nama_lengkap']
            )
        ));
    } else {
        echo json_encode(array("status" => "error", "message" => "Password salah"));
    }
} else {
    echo json_encode(array("status" => "error", "message" => "Username tidak ditemukan"));
}
?>