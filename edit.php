<?php include 'header.php'; ?>
</br>
</br>
<div class="form-container">

    <h2 class="form-title">Form Edit Status </h2>

    <?php
    $conn = mysqli_connect("localhost", "u8773176_pd", "bonbin12345", "u8773176_pd");
    //$conn = mysqli_connect("localhost", "root", "", "u8773176_pd");

    // Ambil id dari URL
    if (!isset($_GET['id']) || empty($_GET['id'])) {
        echo '<div class="alert alert-danger">ID tidak ditemukan!</div>';
        echo '<a href="index.php" class="btn btn-secondary">Kembali ke Dashboard</a>';
        exit;
    }

    $id = (int)$_GET['id'];

    // Proses update status
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $new_status = $_POST['status'];


        $update_query = "UPDATE stok_transaksi_gardening 
                             SET status = " . ($new_status ? "'$new_status'" : "NULL") . ",
                                 tanggal_transaksi = NOW()
                             WHERE id = $id";

        if (mysqli_query($conn, $update_query)) {
            echo '<div class="alert alert-success">Status berhasil diperbarui! <a href="index.php">Kembali ke Dashboard</a></div>';
        } else {
            echo '<div class="alert alert-danger">Gagal memperbarui status: ' . mysqli_error($conn) . '</div>';
        }
    }

    // Ambil data existing untuk ditampilkan
    $query = "SELECT nama_barang, status 
                  FROM stok_transaksi_gardening 
                  WHERE id = $id";
    $result = mysqli_query($conn, $query);
    $data = mysqli_fetch_assoc($result);

    if (!$data) {
        echo '<div class="alert alert-warning">Data tidak ditemukan untuk ID ini!</div>';
        echo '<a href="index.php" class="btn btn-secondary">Kembali ke Dashboard</a>';
        exit;
    }
    ?>

    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Nama Barang</label>
            <input type="text" class="form-control" value="<?php echo htmlspecialchars($data['nama_barang']); ?>" disabled>
        </div>

        <div class="mb-3">
            <label for="status" class="form-label">Status</label>
            <select class="form-select" id="status" name="status">
                <option value="">Tidak Ada Status</option>
                <option value="pinjam" <?php echo $data['status'] == 'pinjam' ? 'selected' : ''; ?>>Pinjam</option>
                <option value="ambil" <?php echo $data['status'] == 'ambil' ? 'selected' : ''; ?>>Ambil</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        <a href="index.php" class="btn btn-secondary">Batal</a>
    </form>
</div>
<?php include 'footer.php'; ?>