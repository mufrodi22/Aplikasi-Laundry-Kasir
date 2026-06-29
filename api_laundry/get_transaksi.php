<?php
header("Content-Type: application/json");
include 'koneksi.php';

// Melakukan JOIN agar bisa mengambil kolom 'nama_paket' dari tabel paket_laundry
$query = "SELECT transaksi.*, paket_laundry.nama_paket 
          FROM transaksi 
          JOIN paket_laundry ON transaksi.id_paket = paket_laundry.id 
          ORDER BY transaksi.id DESC";

$result = mysqli_query($konek, $query);
$response = array();

if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $response[] = $row;
    }
    echo json_encode(array("status" => "success", "data" => $response));
} else {
    echo json_encode(array("status" => "success", "data" => array())); // Return array kosong jika belum ada orderan
}
?>