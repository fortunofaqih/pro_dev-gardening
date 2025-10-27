<?php
//Ini untuk koneksi saja
$dbhost= "localhost";
$dbuser= "u8773176_pd";
$dbpassword = "bonbin12345";
$dbname= "u8773176_pd";

// Membuat koneksi
$koneksi = mysqli_connect($dbhost, $dbuser, $dbpassword, $dbname);

// Mengecek koneksi
if (!$koneksi) {
  die("Koneksi gagal: " . mysqli_connect_error());
}
//Akhir Koneksi

//Pertama ambil data kiriman dari form
$pekerjaan = @$_POST['pekerjaan'];
$lokasi = @$_POST['lokasi'];
$jenis_pekerjaan = @$_POST['jenis_pekerjaan'];
$tanggal = @$_POST['tanggal'];
$hari_ke = @$_POST['hari_ke'];
$waktu_pelaksanaan = @$_POST['waktu_pelaksanaan'];
$sisa_waktu = @$_POST['sisa_waktu'];
$jumlah_tukang = @$_POST['jumlah_tukang'];
$nama_tukang = @$_POST['nama_tukang'];
$jumlah_pembantu_tukang = @$_POST['jumlah_pembantu_tukang'];
$nama_pembantu_tukang = @$_POST['nama_pembantu_tukang'];
$kendala_lapangan = @$_POST['kendala_lapangan'];

//Kemudian dapat langsung kita simpan dengan query INSERT
$sql_simpan = mysqli_query ($koneksi, "INSERT into laporan_harian (pekerjaan,lokasi,jenis_pekerjaan,tanggal,hari_ke,waktu_pelaksanaan,sisa_waktu,jumlah_tukang,nama_tukang,jumlah_pembantu_tukang,nama_pembantu_tukang,kendala_lapangan ) VALUES ('$pekerjaan', '$lokasi', '$jenis_pekerjaan', '$tanggal','$hari_ke','$waktu_pelaksanaan', '$sisa_waktu', '$jumlah_tukang', '$nama_tukang', '$jumlah_pembantu_tukang', '$nama_pembantu_tukang', '$kendala_lapangan')");
if($sql_simpan) {
echo "<script>alert('Data berhasil disimpan');</script>";
 echo "<script>window.location.href='laporanharian.php';</script>";
 
} else {
 echo "Data gagal disimpan";
}
?>