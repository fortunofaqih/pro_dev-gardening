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
$namaTukang = @$_POST['namaTukang'];
$statusTukang = @$_POST['statusTukang'];
$asalTukang = @$_POST['asalTukang'];
$hariKerja = @$_POST['hariKerja'];
$awalBekerja = @$_POST['awalBekerja'];
$selesaiBekerja = @$_POST['selesaiBekerja'];
$pekerjaan = @$_POST['pekerjaan'];
$material = @$_POST['material'];
$kendalaLapangan = @$_POST['kendalaLapangan'];

//Kemudian dapat langsung kita simpan dengan query INSERT
$sql_simpan = mysqli_query ($koneksi, "INSERT into tukang (namaTukang, statusTukang, asalTukang, hariKerja, awalBekerja,selesaiBekerja,pekerjaan,material,kendalaLapangan) VALUES ('$namaTukang', '$statusTukang', '$asalTukang', '$hariKerja', '$awalBekerja', '$selesaiBekerja', '$pekerjaan', '$material', '$kendalaLapangan')");
if($sql_simpan) {
echo "<script>alert('Data berhasil disimpan');</script>";
 echo "<script>window.location.href='tukangharian.php';</script>";
 
} else {
 echo "Data gagal disimpan";
}
?>