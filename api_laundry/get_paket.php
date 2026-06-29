<?php
header("Content-Type: application/json");
include 'koneksi.php';

$query = "SELECT * FROM paket_laundry";
$result = mysqli_query($konek, $query);

$response = array();

if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $response[] = $row;
    }
    echo json_encode(array("status" => "success", "data" => $response));
} else {
    echo json_encode(array("status" => "error", "message" => "Data paket kosong"));
}
?>