<?php
header("Content-Type: application/json");
include 'koneksi.php';

$id = $_POST['id'];
$status = $_POST['status'];

$query = "UPDATE transaksi SET status_pakaian='$status' WHERE id='$id'";

if(mysqli_query($konek,$query)){
    echo json_encode([
        "status"=>"success",
        "message"=>"Status berhasil diupdate"
    ]);
}else{
    echo json_encode([
        "status"=>"error",
        "message"=>"Gagal update"
    ]);
}
?>