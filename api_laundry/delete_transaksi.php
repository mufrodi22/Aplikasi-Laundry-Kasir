<?php
header("Content-Type: application/json");
include 'koneksi.php';

$id = $_POST['id'];

$query = "DELETE FROM transaksi WHERE id='$id'";

if(mysqli_query($konek, $query)){
    echo json_encode([
        "status" => "success"
    ]);
}else{
    echo json_encode([
        "status" => "error",
        "message" => mysqli_error($konek)
    ]);
}
?>