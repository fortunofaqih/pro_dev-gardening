<?php
// Koneksi ke database
$conn = mysqli_connect("localhost", "u8773176_pd", "bonbin12345", "u8773176_pd");
//$conn = mysqli_connect("localhost", "root", "", "u8773176_pd");

// Set header untuk file CSV
header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="stok_transaksi_gardening__export_' . date('Ymd_His') . '.csv"');

// Buka output stream
$output = fopen('php://output', 'w');

// Tulis header kolom ke CSV
fputcsv($output, [
    'No.',
    'Tanggal Surat',
    'Nomor Surat',
    'Perihal',
    'Nama Barang (Masuk)',
    'Jumlah Awal',
    'Satuan (Masuk)',
    'Approve Barang Datang',
    'Tanggal Pengambilan',
    'Nama Barang (Keluar)',
    'Jumlah (Keluar)',
    'Satuan (Keluar)',
    'Diambil Oleh',
    'Keperluan',
    'Status',
    'Approve Barang Digunakan',
    'Nama Barang (Akhir)',
    'Jumlah Akhir',
    'Satuan (Akhir)',
    'Approved Jumlah Akhir'
]);

// Query untuk mengambil data stok masuk, keluar, dan akhir
$query = "SELECT 
    t1.id,
    t1.tanggal_transaksi AS tanggal_surat,
    t1.nomor_surat,
    t1.perihal,
    t1.nama_barang,
    t1.jumlah_masuk,
    t1.satuan,
    t1.approved_masuk_by_kadept_danang,
    t1.approved_masuk_by_staff_eng_briant,
    t1.approved_masuk_by_staff_eng_iqbal,
    t1.approved_masuk_by_staff_eng_khodir,
    t1.approved_masuk_by_staff_eng_nikade,
    t1.approved_masuk_by_staff_eng_aldo,
    t1.approved_masuk_by_staff_eng_sulkan,
    t1.tanggal_transaksi AS tanggal_pengambilan,
    t1.nama_barang AS nama_barang_keluar,
    t1.jumlah_keluar,
    t1.satuan AS satuan_keluar,
    t1.diambil_oleh,
    t1.keperluan,
    t1.status,
    t1.approved_keluar_by_kadept_danang,
    t1.approved_keluar_by_staff_eng_briant,
    t1.approved_keluar_by_staff_eng_iqbal,
    t1.approved_keluar_by_staff_eng_khodir,
    t1.approved_keluar_by_staff_eng_nikade,
    t1.approved_keluar_by_staff_eng_aldo,
    t1.approved_keluar_by_staff_eng_sulkan,
    t1.nama_barang AS nama_barang_akhir,
    (SELECT GREATEST((SUM(t2.jumlah_masuk) - SUM(COALESCE(t2.jumlah_keluar, 0))), 0)
     FROM stok_transaksi_gardening t2
     WHERE t2.nama_barang = t1.nama_barang
     AND t2.nomor_surat = t1.nomor_surat) AS jumlah_akhir,
    t1.satuan AS satuan_akhir,
    t1.approved_index_by_kadept_danang,
    t1.approved_index_by_staff_eng_briant,
    t1.approved_index_by_staff_eng_iqbal,
    t1.approved_index_by_staff_eng_khodir,
    t1.approved_index_by_staff_eng_nikade,
    t1.approved_index_by_staff_eng_aldo,
    t1.approved_index_by_staff_eng_sulkan,
    t1.approved_index_by_spi_dinda,
    t1.approved_index_by_spi_yanti
FROM stok_transaksi_gardening t1
ORDER BY t1.tanggal_transaksi DESC";

$result = mysqli_query($conn, $query);

// Nomor urut
$no = 1;

while ($row = mysqli_fetch_assoc($result)) {
    // Format tanggal
    $tanggal_surat = $row['tanggal_surat'] ? date('d-m-Y', strtotime($row['tanggal_surat'])) : '-';
    $tanggal_pengambilan = $row['tanggal_pengambilan'] ? date('d-m-Y', strtotime($row['tanggal_pengambilan'])) : '-';

    // Approval Barang Datang (Kadept dan Staff Eng)
    $approved_masuk_by = [];
    if ($row['approved_masuk_by_kadept_danang']) $approved_masuk_by[] = "Danang P";
    if ($row['approved_masuk_by_staff_eng_briant']) $approved_masuk_by[] = "Briant";
    if ($row['approved_masuk_by_staff_eng_iqbal']) $approved_masuk_by[] = "Iqbal";
    if ($row['approved_masuk_by_staff_eng_khodir']) $approved_masuk_by[] = "Khodir";
    if ($row['approved_masuk_by_staff_eng_nikade']) $approved_masuk_by[] = "Nikade";
    if ($row['approved_masuk_by_staff_eng_aldo']) $approved_masuk_by[] = "Aldo";
    if ($row['approved_masuk_by_staff_eng_sulkan']) $approved_masuk_by[] = "Sulkan";
    $approved_masuk_text = !empty($approved_masuk_by) ? implode(", ", $approved_masuk_by) : '-';

    // Approval Barang Digunakan (Kadept dan Staff Eng)
    $approved_keluar_by = [];
    if ($row['approved_keluar_by_kadept_danang']) $approved_keluar_by[] = "Danang P";
    if ($row['approved_keluar_by_staff_eng_briant']) $approved_keluar_by[] = "Briant";
    if ($row['approved_keluar_by_staff_eng_iqbal']) $approved_keluar_by[] = "Iqbal";
    if ($row['approved_keluar_by_staff_eng_khodir']) $approved_keluar_by[] = "Khodir";
    if ($row['approved_keluar_by_staff_eng_nikade']) $approved_keluar_by[] = "Nikade";
    if ($row['approved_keluar_by_staff_eng_aldo']) $approved_keluar_by[] = "Aldo";
    if ($row['approved_keluar_by_staff_eng_sulkan']) $approved_keluar_by[] = "Sulkan";
    $approved_keluar_text = !empty($approved_keluar_by) ? implode(", ", $approved_keluar_by) : '-';

    // Approval Jumlah Akhir (Kadept, Staff Eng, dan SPI)
    $approved_index_by = [];
    if ($row['approved_index_by_kadept_danang']) $approved_index_by[] = "Danang P";
    if ($row['approved_index_by_staff_eng_briant']) $approved_index_by[] = "Briant";
    if ($row['approved_index_by_staff_eng_iqbal']) $approved_index_by[] = "Iqbal";
    if ($row['approved_index_by_staff_eng_khodir']) $approved_index_by[] = "Khodir";
    if ($row['approved_index_by_staff_eng_nikade']) $approved_index_by[] = "Nikade";
    if ($row['approved_index_by_staff_eng_aldo']) $approved_index_by[] = "Aldo";
    if ($row['approved_index_by_staff_eng_sulkan']) $approved_index_by[] = "Sulkan";
    if ($row['approved_index_by_spi_dinda']) $approved_index_by[] = "Dinda";
    if ($row['approved_index_by_spi_yanti']) $approved_index_by[] = "Yanti";
    $approved_index_text = !empty($approved_index_by) ? implode(", ", $approved_index_by) : '-';

    // Tulis baris data ke CSV
    fputcsv($output, [
        $no++,
        $tanggal_surat,
        $row['nomor_surat'] ?: '-',
        $row['perihal'] ?: '-',
        $row['nama_barang'] ?: '-',
        $row['jumlah_masuk'] ?: '0',
        $row['satuan'] ?: '-',
        $approved_masuk_text,
        $tanggal_pengambilan,
        $row['nama_barang_keluar'] ?: '-',
        $row['jumlah_keluar'] ?: '0',
        $row['satuan_keluar'] ?: '-',
        $row['diambil_oleh'] ?: '-',
        $row['keperluan'] ?: '-',
        $row['status'] ?: '-',
        $approved_keluar_text,
        $row['nama_barang_akhir'] ?: '-',
        $row['jumlah_akhir'] ?: '0',
        $row['satuan_akhir'] ?: '-',
        $approved_index_text
    ]);
}

// Tutup koneksi dan stream
mysqli_close($conn);
fclose($output);
exit;
