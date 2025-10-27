<?php
$koneksi = mysqli_connect("localhost", "u8773176_pd", "bonbin12345", "u8773176_pd");
//$koneksi = mysqli_connect("localhost", "root", "", "db_stok_barang01");
//$koneksi = mysqli_connect("localhost", "root", "", "u8773176_pd");
// Check connection
if (mysqli_connect_errno()) {
    echo "Koneksi database gagal : " . mysqli_connect_error();
}
