<?php
include 'koneksi.php';

// Mengambil data dari form
$id = isset($_POST['id']) ? $_POST['id'] : null;
$namaTukang = $_POST['namaTukang'];
$statusTukang = $_POST['statusTukang'];
$asalTukang = $_POST['asalTukang'];
$hariKerja = $_POST['hariKerja'];
$awalBekerja = $_POST['awalBekerja'];
$selesaiBekerja = $_POST['selesaiBekerja'];
$pekerjaan = $_POST['pekerjaan'];
$material = $_POST['material'];
$kendalaLapangan = $_POST['kendalaLapangan'];

if ($id) {
    // Jika ID ada, maka lakukan update
    $sql_update = mysqli_query($koneksi, "UPDATE tukang SET namaTukang = '$namaTukang', statusTukang = '$statusTukang',asalTukang = '$asalTukang',hariKerja = '$hariKerja', awalBekerja = '$awalBekerja', selesaiBekerja = '$selesaiBekerja', pekerjaan = '$pekerjaan', material = '$material', kendalaLapangan = '$kendalaLapangan' WHERE id = '$id'");

    if ($sql_update) {
        echo "<script>alert('Data berhasil diupdate');</script>";
        echo "<script>window.location.href='tabeltukang.php';</script>";
    } else {
        echo "<script>alert('Data gagal diupdate');</script>";
    }
} else {
    // Jika ID tidak ada, maka lakukan insert data baru
    $sql_simpan = mysqli_query($koneksi, "INSERT INTO tukang (namaTukang,statusTukang,asalTukang, hariKerja, awalBekerja, selesaiBekerja, pekerjaan, material, kendalaLapangan) VALUES ('$namaTukang','$asalTukang','$statusTukang', '$hariKerja', '$awalBekerja', '$selesaiBekerja', '$pekerjaan', '$material', '$kendalaLapangan')");

    if ($sql_simpan) {
        echo "<script>alert('Data berhasil disimpan');</script>";
        echo "<script>window.location.href='tabeltukang.php';</script>";
    } else {
        echo "<script>alert('Data gagal disimpan');</script>";
    }
}
