<?php
$conn = mysqli_connect("localhost", "u8773176_pd", "bonbin12345", "u8773176_pd");

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: stok_digunakan.php?error=ID tidak ditemukan");
    exit;
}

$id = (int)$_GET['id'];

$query = "DELETE FROM stok_transaksi_gardening WHERE id = $id AND jumlah_keluar > 0";
if (mysqli_query($conn, $query)) {
    header("Location: stok_digunakan.php?success=Data berhasil dihapus");
} else {
    header("Location: stok_digunakan.php?error=Gagal menghapus data: " . mysqli_error($conn));
}
exit;
