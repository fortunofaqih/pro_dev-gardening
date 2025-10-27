<?php include 'header.php'; ?>

<div class="container">
    </br>


    <h2 class="form-title">Stok Akhir Barang</h2>
    <h2 class="form-title">---- GARDENING ----</h2>

    <div class="d-flex flex-wrap gap-2 mb-4  ms-3">
        <a href="create.php" class="btn btn-primary btn-sm  ms-3">Tambah Data</a>
        <a href="stok_keluar.php" class="btn btn-info btn-sm  ms-3">Catat Stok Keluar</a>
        <a href="stok_masuk.php" class="btn btn-warning btn-sm  ms-3">Tabel Stok Barang Datang</a>
        <a href="stok_digunakan.php" class="btn btn-secondary btn-sm  ms-3">Tabel Barang Keluar</a>
        <a href="export.php" class="btn btn-success btn-sm  ms-3">Export to CSV</a>
    </div>

    <div class="mb-4 d-flex gap-3  ms-3">
        <input type="text" class="form-control" id="searchInput" placeholder="Cari berdasarkan Tanggal Surat, No. Surat, Perihal, atau Nama Barang...">
        <select class="form-select" style="width: 200px;" onchange="window.location.href=this.value;">
            <option value="?page=<?php echo isset($_GET['page']) ? $_GET['page'] : 1; ?>" <?php echo !isset($_GET['sort']) ? 'selected' : ''; ?>>Urut Default (Tanggal)</option>
            <option value="?page=<?php echo isset($_GET['page']) ? $_GET['page'] : 1; ?>&sort=nomor_surat_asc" <?php echo isset($_GET['sort']) && $_GET['sort'] == 'nomor_surat_asc' ? 'selected' : ''; ?>>Nomor Surat (A-Z)</option>
            <option value="?page=<?php echo isset($_GET['page']) ? $_GET['page'] : 1; ?>&sort=nomor_surat_desc" <?php echo isset($_GET['sort']) && $_GET['sort'] == 'nomor_surat_desc' ? 'selected' : ''; ?>>Nomor Surat (Z-A)</option>
        </select>
    </div>
    <div class="table-responsive">
        <table class="table table-bordered" id="stokTable">
            <thead class="table-success">
                <tr>
                    <th>No.</th>
                    <th>Tanggal Surat</th> <!-- Kolom baru -->
                    <th>Nomor Surat</th>
                    <th>Perihal</th>
                    <th>Nama Barang</th>
                    <th>Jumlah Awal</th>
                    <th>Jumlah Akhir</th>
                    <th>Satuan</th>
                    <th>Status</th>
                    <th>Approved By</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody id="stokTableBody">
                <?php
                $conn = mysqli_connect("localhost", "u8773176_pd", "bonbin12345", "u8773176_pd");
                //$conn = mysqli_connect("localhost", "root", "", "u8773176_pd");

                $limit = 10;
                $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
                $start = ($page - 1) * $limit;

                $total_query = "SELECT COUNT(*) as total 
                                    FROM (
                                        SELECT nama_barang, nomor_surat
                                        FROM stok_transaksi_gardening
                                        GROUP BY nama_barang, nomor_surat
                                    ) as unique_combinations";
                $total_result = mysqli_query($conn, $total_query);
                $total_row = mysqli_fetch_assoc($total_result);
                $total_data = $total_row['total'];
                $total_pages = ceil($total_data / $limit);

                $sort = isset($_GET['sort']) ? $_GET['sort'] : 'default';
                $order_by = "t1.tanggal_transaksi DESC";
                if ($sort == 'nomor_surat_asc') {
                    $order_by = "t1.nomor_surat ASC, t1.nama_barang ASC";
                } elseif ($sort == 'nomor_surat_desc') {
                    $order_by = "t1.nomor_surat DESC, t1.nama_barang ASC";
                }

                $query = "SELECT 
                        t1.id, 
                        t1.nama_barang, 
                        (SELECT t3.satuan 
                         FROM stok_transaksi_gardening t3 
                         WHERE t3.nama_barang = t1.nama_barang 
                         AND t3.nomor_surat = t1.nomor_surat 
                         ORDER BY t3.tanggal_transaksi DESC 
                         LIMIT 1) AS satuan,
                        t1.nomor_surat, 
                        (SELECT t3.perihal 
                         FROM stok_transaksi_gardening t3 
                         WHERE t3.nama_barang = t1.nama_barang 
                         AND t3.nomor_surat = t1.nomor_surat 
                         ORDER BY t3.tanggal_transaksi DESC 
                         LIMIT 1) AS perihal,
                        (SELECT t3.tanggal_transaksi 
                         FROM stok_transaksi_gardening t3 
                         WHERE t3.nama_barang = t1.nama_barang 
                         AND t3.nomor_surat = t1.nomor_surat 
                         ORDER BY t3.tanggal_transaksi DESC 
                         LIMIT 1) AS tanggal_surat,
                        SUM(t1.jumlah_masuk) AS jumlah_awal,
                        GREATEST((SUM(t1.jumlah_masuk) - SUM(COALESCE(t1.jumlah_keluar, 0))), 0) AS stok_akhir,
                        (SELECT t3.status 
                         FROM stok_transaksi_gardening t3 
                         WHERE t3.nama_barang = t1.nama_barang 
                         AND t3.nomor_surat = t1.nomor_surat 
                         ORDER BY t3.tanggal_transaksi DESC 
                         LIMIT 1) AS status,
                        MAX(t1.approved_index_by_kadept_danang) AS approved_index_by_kadept_danang,
                        MAX(t1.approved_index_by_staff_eng_briant) AS approved_index_by_staff_eng_briant,
                        MAX(t1.approved_index_by_staff_eng_iqbal) AS approved_index_by_staff_eng_iqbal,
                        MAX(t1.approved_index_by_staff_eng_khodir) AS approved_index_by_staff_eng_khodir,
                        MAX(t1.approved_index_by_staff_eng_nikade) AS approved_index_by_staff_eng_nikade,
                        MAX(t1.approved_index_by_staff_eng_aldo) AS approved_index_by_staff_eng_aldo,
                        MAX(t1.approved_index_by_staff_eng_sulkan) AS approved_index_by_staff_eng_sulkan,
                        MAX(t1.approved_index_by_spi_dinda) AS approved_index_by_spi_dinda,
                        MAX(t1.approved_index_by_spi_yanti) AS approved_index_by_spi_yanti
                      FROM stok_transaksi_gardening t1
                      WHERE t1.nomor_surat IS NOT NULL
                      GROUP BY t1.nama_barang, t1.nomor_surat
                      ORDER BY $order_by
                      LIMIT $start, $limit";
                $result = mysqli_query($conn, $query);
                $no = $start + 1;

                $chart_data = [];
                while ($row = mysqli_fetch_assoc($result)) {
                    $chart_data[] = $row;
                    $status = $row['status'] ?: '-';
                    $status_class = ($status == 'pinjam') ? 'status-pinjam-text' : '';
                    $tanggal_surat = $row['tanggal_surat'] ? date('d-m-Y', strtotime($row['tanggal_surat'])) : '-';

                    $approved_by = [];
                    if ($row['approved_index_by_kadept_danang']) $approved_by[] = "Danang P (Kadept)";
                    if ($row['approved_index_by_staff_eng_briant']) $approved_by[] = "Briant (Eng)";
                    if ($row['approved_index_by_staff_eng_iqbal']) $approved_by[] = "Iqbal (Eng)";
                    if ($row['approved_index_by_staff_eng_khodir']) $approved_by[] = "Khodir (Eng)";
                    if ($row['approved_index_by_staff_eng_nikade']) $approved_by[] = "Nikade (Eng)";
                    if ($row['approved_index_by_staff_eng_aldo']) $approved_by[] = "Aldo (Eng)";
                    if ($row['approved_index_by_staff_eng_sulkan']) $approved_by[] = "Sulkan (Eng)";
                    if ($row['approved_index_by_spi_dinda']) $approved_by[] = "Dinda (SPI)";
                    if ($row['approved_index_by_spi_yanti']) $approved_by[] = "Yanti (SPI)";
                    $approved_by_text = !empty($approved_by) ? implode(", ", $approved_by) : '-';
                ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><?php echo $tanggal_surat; ?></td> <!-- Kolom Tanggal Surat -->
                        <td><?php echo $row['nomor_surat'] ?: '-'; ?></td>
                        <td><?php echo $row['perihal'] ?: '-'; ?></td>
                        <td><?php echo $row['nama_barang']; ?></td>
                        <td><?php echo $row['jumlah_awal']; ?></td>
                        <td><?php echo $row['stok_akhir']; ?></td>
                        <td><?php echo $row['satuan'] ?: '-'; ?></td>
                        <td><span class="<?php echo $status_class; ?>"><?php echo $status; ?></span></td>
                        <td><?php echo $approved_by_text; ?></td>
                        <td>
                            <div class="btn-group">
                                <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-primary">Edit Status</a>
                                <a href="approve.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-success">Approved</a>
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
                <a class="page-link" href="?page=<?php echo $page - 1; ?>&sort=<?php echo $sort; ?>">Previous</a>
            </li>
            <?php for ($i = 1; $i <= $total_pages; $i++) { ?>
                <li class="page-item <?php if ($page == $i) echo 'active'; ?>">
                    <a class="page-link" href="?page=<?php echo $i; ?>&sort=<?php echo $sort; ?>"><?php echo $i; ?></a>
                </li>
            <?php } ?>
            <li class="page-item <?php if ($page >= $total_pages) echo 'disabled'; ?>">
                <a class="page-link" href="?page=<?php echo $page + 1; ?>&sort=<?php echo $sort; ?>">Next</a>
            </li>
        </ul>
    </nav>

</div>

<?php include 'footer.php'; ?>