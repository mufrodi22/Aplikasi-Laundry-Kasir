<?php
header("Content-Type: application/json");
include 'koneksi.php';

$nama_pelanggan = $_POST['nama_pelanggan'] ?? '';
$id_paket = $_POST['id_paket'] ?? '';
$berat_kg = $_POST['berat_kg'] ?? '';

if (empty($nama_pelanggan) || empty($id_paket) || empty($berat_kg)) {
    echo json_encode(array("status" => "error", "message" => "Data transaksi kurang lengkap"));
    exit();
}

// 1. Ambil harga per kilo dari paket yang dipilih
$query_harga = "SELECT harga_per_kg FROM paket_laundry WHERE id = '$id_paket'";
$result_harga = mysqli_query($konek, $query_harga);

if (mysqli_num_rows($result_harga) > 0) {
    $row = mysqli_fetch_assoc($result_harga);
    $harga_per_kg = $row['harga_per_kg'];
    
    // 2. Hitung total harga otomatis (Berat x Harga per Kg)
    $total_harga = (double)$berat_kg * (int)$harga_per_kg;

    // 3. Simpan data transaksi ke database
    $query_simpan = "INSERT INTO transaksi (nama_pelanggan, id_paket, berat_kg, total_harga) 
                     VALUES ('$nama_pelanggan', '$id_paket', '$berat_kg', '$total_harga')";
    
    if (mysqli_query($konek, $query_simpan)) {
        echo json_encode(array("status" => "success", "message" => "Transaksi laundry berhasil dicatat"));
    } else {
        echo json_encode(array("status" => "error", "message" => "Gagal menyimpan transaksi"));
    }
} else {
    echo json_encode(array("status" => "error", "message" => "Paket laundry tidak valid"));
}
?>