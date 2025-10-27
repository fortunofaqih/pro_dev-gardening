<?php

include('header.php');
?>

<div class="container">
    </br>

    <h2 class="form-title">Barang Digunakan Oleh Tukang atau Staff</h2>
    <h2 class="form-title">---- GARDENING ----</h2>
    <div class="d-flex flex-wrap gap-2 mb-4">
        <a href="index.php" class="btn btn-warning btn-sm ms-3">Home</a>
        <a href="stok_keluar.php" class="btn btn-info btn-sm ms-3">Catat Stok Keluar</a>
    </div>

    <div class="mb-4 ms-3">
        <input type="text" class="form-control" id="searchInput" placeholder="Cari berdasarkan No. Surat, Perihal, Nama Barang, Diambil Oleh, atau Keperluan...">
    </div>

    <div class="table-responsive">
        <table class="table table-bordered" id="stokTable">
            <thead class="table-success">
                <tr>
                    <th>No.</th>
                    <th>Nomor Surat</th>
                    <th>Perihal</th>
                    <th>Tanggal Pengambilan</th>
                    <th>Nama Barang</th>
                    <th>Jumlah</th>
                    <th>Satuan</th>
                    <th>Diambil Oleh</th>
                    <th>Keperluan</th>
                    <th>Status</th>
                    <th>Approved</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody id="stokTableBody">
                <?php
                $conn = mysqli_connect("localhost", "u8773176_pd", "bonbin12345", "u8773176_pd");
                //$conn = mysqli_connect("localhost", "root", "", "u8773176_pd");

                // Paginasi
                $limit = 10;
                $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
                $start = ($page - 1) * $limit;

                $total_query = "SELECT COUNT(*) as total FROM stok_transaksi_gardening WHERE jumlah_keluar > 0";
                $total_result = mysqli_query($conn, $total_query);
                $total_row = mysqli_fetch_assoc($total_result);
                $total_data = $total_row['total'];
                $total_pages = ceil($total_data / $limit);

                $query = "SELECT 
                    t1.*, 
                    t2.nomor_surat, 
                    t2.perihal 
                  FROM stok_transaksi_gardening t1
                  LEFT JOIN stok_transaksi_gardening t2 
                    ON t1.nama_barang = t2.nama_barang 
                    AND t2.jumlah_masuk > 0
                    AND t2.id = (SELECT MAX(id) 
                                FROM stok_transaksi_gardening t3 
                                WHERE t3.nama_barang = t1.nama_barang 
                                AND t3.jumlah_masuk > 0)
                  WHERE t1.jumlah_keluar > 0 
                  ORDER BY t1.tanggal_transaksi, t1.id 
                  LIMIT $start, $limit";
                $result = mysqli_query($conn, $query);
                $no = $start + 1;

                while ($row = mysqli_fetch_assoc($result)) {
                    $tanggal_pengambilan = date('d-m-Y', strtotime($row['tanggal_keluar']));
                    $approved_by = [];
                    if ($row['approved_keluar_by_kadept_danang']) $approved_by[] = "Danang P";
                    if ($row['approved_keluar_by_staff_eng_briant']) $approved_by[] = "Briant";
                    if ($row['approved_keluar_by_staff_eng_iqbal']) $approved_by[] = "Iqbal";
                    if ($row['approved_keluar_by_staff_eng_khodir']) $approved_by[] = "Khodir";
                    if ($row['approved_keluar_by_staff_eng_nikade']) $approved_by[] = "Nikade";
                    if ($row['approved_keluar_by_staff_eng_aldo']) $approved_by[] = "Aldo";
                    if ($row['approved_keluar_by_staff_eng_sulkan']) $approved_by[] = "Sulkan";
                    $approved_text = !empty($approved_by) ? '✓ ' . implode(', ', $approved_by) : '✗';
                ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><?php echo $row['nomor_surat'] ?: '-'; ?></td>
                        <td><?php echo $row['perihal'] ?: '-'; ?></td>
                        <td><?php echo $tanggal_pengambilan; ?></td>
                        <td><?php echo $row['nama_barang']; ?></td>
                        <td><?php echo $row['jumlah_keluar']; ?></td>
                        <td><?php echo $row['satuan'] ?: '-'; ?></td>
                        <td><?php echo $row['diambil_oleh'] ?: '-'; ?></td>
                        <td><?php echo $row['keperluan'] ?: '-'; ?></td>
                        <td><?php echo $row['status'] ?: '-'; ?></td>
                        <td><?php echo $approved_text; ?></td>
                        <td>
                            <div class="btn-group">
                                <a href="edit_stok_digunakan.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-primary">Edit</a>
                                <a href="approve_stok_digunakan.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-success">Approve</a>
                                <a href="delete_stok_digunakan.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus?')">Hapus</a>
                            </div>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

    <!-- Paginasi -->
    <nav aria-label="Page navigation">
        <ul class="pagination justify-content-center mt-3">
            <li class="page-item <?php if ($page <= 1) echo 'disabled'; ?>">
                <a class="page-link" href="?page=<?php echo $page - 1; ?>">Previous</a>
            </li>
            <?php for ($i = 1; $i <= $total_pages; $i++) { ?>
                <li class="page-item <?php if ($page == $i) echo 'active'; ?>">
                    <a class="page-link" href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                </li>
            <?php } ?>
            <li class="page-item <?php if ($page >= $total_pages) echo 'disabled'; ?>">
                <a class="page-link" href="?page=<?php echo $page + 1; ?>">Next</a>
            </li>
        </ul>
    </nav>
</div>

<?php include 'footer.php'; ?>