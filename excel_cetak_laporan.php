<?php
include 'koneksi.php';

// Header untuk mendownload file Excel
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=laporan_harian.xls");
header("Pragma: no-cache");
header("Expires: 0");

// Query untuk mengambil data dari tabel tukang
$query = mysqli_query($koneksi, "SELECT * FROM laporan_harian");

// Membuat header tabel untuk file Excel
echo "<table border='1'>";
echo "<tr>
        <th>No</th>
        <th>Pekerjaan</th>
        <th>Lokasi</th>
        <th>Jenis Pekerjaan</th>
        <th>Tanggal</th>
        <th>Hari Ke</th>
        <th>Waktu Pelaksanaan</th>
        <th>Sisa Waktu</th>
        <th>Jumlah Tukang</th>
        <th>Nama Tukang</th>
        <th>Jumlah Pembantu Tukang</th>
        <th>Nama Pembantu Tukang</th>
        <th>Kendala Lapangan</th>
      </tr>";

   $no = 1; // Inisialisasi nomor urut
    while ($data = mysqli_fetch_assoc($query)) {
    echo "<tr>";
    echo "<td style='text-align: center;'>" . $no . "</td>"; // Kolom nomor urut
    echo "<td style='text-align: center;'>" . $data['pekerjaan'] . "</td>";
    echo "<td style='text-align: center;'>" . $data['lokasi'] . "</td>";
    echo "<td style='text-align: center;'>" . $data['jenis_pekerjaan'] . "</td>";
    echo "<td style='text-align: center;'>" . date("d-m-Y", strtotime($data['tanggal'])) . "</td>";
    echo "<td style='text-align: center;'>" . $data['hari_ke'] . "</td>";
    echo "<td style='text-align: center;'>" . $data['waktu_pelaksanaan'] . "</td>";
    echo "<td style='text-align: center;'>" . $data['sisa_waktu'] . "</td>";
    echo "<td style='text-align: center;'>" . $data['jumlah_tukang'] . "</td>";
    echo "<td style='text-align: center;'>" . $data['nama_tukang'] . "</td>";
    echo "<td style='text-align: center;'>" . $data['jumlah_pembantu_tukang'] . "</td>";
    echo "<td style='text-align: center;'>" . $data['nama_pembantu_tukang'] . "</td>";
    echo "<td style='text-align: center;'>" . $data['kendala_lapangan'] . "</td>";
    echo "</tr>";
}

echo "</table>";
?>
