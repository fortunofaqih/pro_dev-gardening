<?php
include 'koneksi.php';

$id = $_POST['id'];
$pekerjaan = $_POST['pekerjaan'];
$lokasi = $_POST['lokasi'];
$jenis_pekerjaan = $_POST['jenis_pekerjaan'];
$tanggal = $_POST['tanggal'];
$hari_ke = $_POST['hari_ke'];
$waktu_pelaksanaan = $_POST['waktu_pelaksanaan'];
$sisa_waktu = $_POST['sisa_waktu'];
$jumlah_tukang = $_POST['jumlah_tukang'];
$nama_tukang = $_POST['nama_tukang'];
$jumlah_pembantu_tukang = $_POST['jumlah_pembantu_tukang'];
$nama_pembantu_tukang = $_POST['nama_pembantu_tukang'];
$kendala_lapangan = $_POST['kendala_lapangan'];

// Update data di database
$query = "UPDATE laporan_harian SET 
    pekerjaan='$pekerjaan', 
    lokasi='$lokasi', 
    jenis_pekerjaan='$jenis_pekerjaan', 
    tanggal='$tanggal', 
    hari_ke='$hari_ke', 
    waktu_pelaksanaan='$waktu_pelaksanaan', 
    sisa_waktu='$sisa_waktu', 
    jumlah_tukang='$jumlah_tukang', 
    nama_tukang='$nama_tukang', 
    jumlah_pembantu_tukang='$jumlah_pembantu_tukang', 
    nama_pembantu_tukang='$nama_pembantu_tukang', 
    kendala_lapangan='$kendala_lapangan' 
    WHERE id='$id'";

if (mysqli_query($koneksi, $query)) {
    echo "<script>alert('Data berhasil diupdate'); window.location.href='tabellaporan.php';</script>";
} else {
    echo "<script>alert('Data gagal diupdate'); window.history.back();</script>";
}
?>
