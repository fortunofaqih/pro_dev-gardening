<?php include 'header.php'; ?>

<div class="container">
    </br>

    <h2 class="form-title">Stok Barang Datang</h2>
    <h2 class="form-title">---- GARDENING ----</h2>
    <div class="d-flex flex-wrap gap-2 mb-4 ms-3">
        <a href="index.php" class="btn btn-warning btn-sm  ms-3">Home</a>
        <a href="create.php" class="btn btn-success btn-sm  ms-3">Tambah Data</a>
    </div>

    <div class="mb-4 ms-3">
        <input type="text" class="form-control" id="searchInput" placeholder="Cari berdasarkan No. Surat, Perihal, atau Nama Barang...">
    </div>

    <?php
    if (isset($_GET['success'])) {
        echo '<div class="alert alert-success">' . htmlspecialchars($_GET['success']) . '</div>';
    } elseif (isset($_GET['error'])) {
        echo '<div class="alert alert-danger">' . htmlspecialchars($_GET['error']) . '</div>';
    }
    ?>

    <div class="table-responsive">
        <table class="table table-bordered" id="stokTable">
            <thead class="table-success">
                <tr>
                    <th>No.</th>
                    <th>Tanggal Surat</th>
                    <th>No. Surat</th>
                    <th>Perihal</th>
                    <th>Tanggal Barang Datang</th>
                    <th>Nama Barang</th>
                    <th>Jumlah</th>
                    <th>Satuan</th>
                    <th>Approved</th>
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

                $total_query = "SELECT COUNT(*) as total FROM stok_transaksi_gardening WHERE jumlah_masuk > 0";
                $total_result = mysqli_query($conn, $total_query);
                $total_row = mysqli_fetch_assoc($total_result);
                $total_data = $total_row['total'];
                $total_pages = ceil($total_data / $limit);

                $query = "SELECT * FROM stok_transaksi_gardening WHERE jumlah_masuk > 0 ORDER BY tanggal_transaksi, id LIMIT $start, $limit";
                $result = mysqli_query($conn, $query);
                $no = $start + 1;

                while ($row = mysqli_fetch_assoc($result)) {
                    $tanggal_surat = date('d-m-Y', strtotime($row['tanggal_transaksi']));
                    $tanggal_datang = date('d-m-Y', strtotime($row['tanggal_transaksi']));
                    $approved_by = [];
                    if ($row['approved_masuk_by_kadept_danang']) $approved_by[] = "Danang P";
                    if ($row['approved_masuk_by_staff_eng_briant']) $approved_by[] = "Briant";
                    if ($row['approved_masuk_by_staff_eng_iqbal']) $approved_by[] = "Iqbal";
                    if ($row['approved_masuk_by_staff_eng_khodir']) $approved_by[] = "Khodir";
                    if ($row['approved_masuk_by_staff_eng_nikade']) $approved_by[] = "Nikade";
                    if ($row['approved_masuk_by_staff_eng_aldo']) $approved_by[] = "Aldo";
                    if ($row['approved_masuk_by_staff_eng_sulkan']) $approved_by[] = "Sulkan";
                    $approved_text = !empty($approved_by) ? '✓ ' . implode(', ', $approved_by) : '✗';
                ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><?php echo $tanggal_surat; ?></td>
                        <td><?php echo $row['nomor_surat'] ?: '-'; ?></td>
                        <td><?php echo $row['perihal'] ?: '-'; ?></td>
                        <td><?php echo $tanggal_datang; ?></td>
                        <td><?php echo $row['nama_barang']; ?></td>
                        <td><?php echo $row['jumlah_masuk']; ?></td>
                        <td><?php echo $row['satuan'] ?: '-'; ?></td>
                        <td><?php echo $approved_text; ?></td>
                        <td>
                            <div class="btn-group">
                                <a href="edit_stok_masuk.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-primary">Edit</a>
                                <a href="approve_stok_masuk.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-success">Approve</a>
                                <a href="delete_stok_masuk.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus?')">Hapus</a>
                            </div>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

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