<?php
// Menghubungkan ke database
include 'koneksi.php';

// Memastikan parameter 'id' ada di URL
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Query untuk menghapus data berdasarkan id
    $sql_hapus = mysqli_query($koneksi, "DELETE FROM laporan_harian WHERE id = '$id'");

    if ($sql_hapus) {
        // Jika berhasil dihapus, redirect dengan pesan sukses
        echo "<script>alert('Data berhasil dihapus');</script>";
        echo "<script>window.location.href='tabellaporan.php';</script>"; // Kembali ke halaman utama
    } else {
        // Jika gagal, tampilkan pesan error
        echo "<script>alert('Data gagal dihapus');</script>";
        
    }
} else {
    // Jika parameter id tidak ada, redirect ke halaman utama
    echo "<script>alert('ID tidak ditemukan');</script>";
    
}
?>
