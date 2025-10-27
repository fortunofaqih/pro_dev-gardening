<?php
include 'koneksi.php';

// Header untuk mendownload file Excel
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=data_tukang.xls");
header("Pragma: no-cache");
header("Expires: 0");

// Query untuk mengambil data dari tabel tukang
$query = mysqli_query($koneksi, "SELECT * FROM tukang");

// Membuat header tabel untuk file Excel
echo "<table border='1'>";
echo "<tr>
        <th>ID</th>
        <th>Nama Tukang</th>
        <th>Status Tukang</th>
        <th>Asal Tukang</th>
        <th>Hari Kerja</th>
        <th>Awal Bekerja</th>
        <th>Selesai Bekerja</th>
        <th>Pekerjaan</th>
        <th>Material</th>
        <th>Kendala Lapangan</th>
      </tr>";

   $no = 1; // Inisialisasi nomor urut
    while ($data = mysqli_fetch_assoc($query)) {
    echo "<tr>";
    echo "<td style='text-align: center;'>" . $no . "</td>"; // Kolom nomor urut
    echo "<td style='text-align: center;'>" . $data['namaTukang'] . "</td>";
    echo "<td style='text-align: center;'>" . $data['statusTukang'] . "</td>";
    echo "<td style='text-align: center;'>" . $data['asalTukang'] . "</td>";
    echo "<td style='text-align: center;'>" . $data['hariKerja'] . "</td>";
    echo "<td style='text-align: center;'>" . $data['awalBekerja'] . "</td>";
    echo "<td style='text-align: center;'>" . $data['selesaiBekerja'] . "</td>";
    echo "<td style='text-align: center;'>" . $data['pekerjaan'] . "</td>";
    echo "<td style='text-align: center;'>" . $data['material'] . "</td>";
    echo "<td style='text-align: center;'>" . $data['kendalaLapangan'] . "</td>";
    echo "</tr>";
}

echo "</table>";
?>
