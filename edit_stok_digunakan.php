<?php include 'header.php'; ?>
</br>
</br>
<div class="form-container">

    <h2 class="form-title">Form Edit Barang Digunakan </h2>
    <?php
    $conn = mysqli_connect("localhost", "u8773176_pd", "bonbin12345", "u8773176_pd");

    if (!isset($_GET['id']) || empty($_GET['id'])) {
        echo '<div class="alert alert-danger">ID tidak ditemukan!</div>';
        echo '<a href="stok_digunakan.php" class="btn btn-secondary">Kembali ke Barang Digunakan</a>';
        exit;
    }

    $id = (int)$_GET['id'];

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $tanggal_transaksi = $_POST['tanggal_transaksi'];
        $nama_barang = $_POST['nama_barang'];
        $jumlah_keluar = $_POST['jumlah_keluar'];
        $satuan = $_POST['satuan'];
        $diambil_oleh = $_POST['diambil_oleh'];
        $keperluan = $_POST['keperluan'];
        $status = $_POST['status'];

        if (empty($tanggal_transaksi) || empty($nama_barang) || empty($jumlah_keluar) || empty($diambil_oleh) || empty($keperluan) || empty($status)) {
            echo '<div class="alert alert-danger">Semua kolom wajib diisi!</div>';
        } elseif ($jumlah_keluar <= 0) {
            echo '<div class="alert alert-danger">Jumlah keluar harus lebih dari 0!</div>';
        } else {
            $update_query = "UPDATE stok_transaksi_gardening 
                                 SET tanggal_transaksi = '$tanggal_transaksi', 
                                     nama_barang = '$nama_barang', 
                                     jumlah_keluar = '$jumlah_keluar', 
                                     satuan = '$satuan', 
                                     diambil_oleh = '$diambil_oleh', 
                                     keperluan = '$keperluan', 
                                     status = '$status'
                                 WHERE id = $id AND jumlah_keluar > 0";

            if (mysqli_query($conn, $update_query)) {
                echo '<div class="alert alert-success">Data barang digunakan berhasil diperbarui! <a href="stok_digunakan.php">Kembali ke Barang Digunakan</a></div>';
            } else {
                echo '<div class="alert alert-danger">Gagal memperbarui data: ' . mysqli_error($conn) . '</div>';
            }
        }
    }

    $query = "SELECT * FROM stok_transaksi_gardening WHERE id = $id AND jumlah_keluar > 0";
    $result = mysqli_query($conn, $query);
    $data = mysqli_fetch_assoc($result);

    if (!$data) {
        echo '<div class="alert alert-warning">Data tidak ditemukan untuk ID ini!</div>';
        echo '<a href="stok_digunakan.php" class="btn btn-secondary">Kembali ke Barang Digunakan</a>';
        exit;
    }
    ?>

    <form method="POST" class="needs-validation" novalidate>
        <div class="mb-3">
            <label for="tanggal_transaksi" class="form-label">Tanggal Pengambilan</label>
            <input type="date" class="form-control" id="tanggal_transaksi" name="tanggal_transaksi" value="<?php echo $data['tanggal_transaksi']; ?>" required>
            <div class="invalid-feedback">Tanggal wajib diisi!</div>
        </div>

        <div class="mb-3">
            <label for="nama_barang" class="form-label">Nama Barang</label>
            <input type="text" class="form-control" id="nama_barang" name="nama_barang" value="<?php echo htmlspecialchars($data['nama_barang']); ?>" required>
            <div class="invalid-feedback">Nama barang wajib diisi!</div>
        </div>

        <div class="mb-3">
            <label for="jumlah_keluar" class="form-label">Jumlah Keluar</label>
            <input type="number" class="form-control" id="jumlah_keluar" name="jumlah_keluar" min="1" value="<?php echo $data['jumlah_keluar']; ?>" required>
            <div class="invalid-feedback">Jumlah harus lebih dari 0!</div>
        </div>

        <div class="mb-3">
            <label for="satuan" class="form-label">Satuan</label>
            <input type="text" class="form-control" id="satuan" name="satuan" value="<?php echo htmlspecialchars($data['satuan']); ?>" required>
            <div class="invalid-feedback">Satuan wajib diisi!</div>
        </div>

        <div class="mb-3">
            <label for="diambil_oleh" class="form-label">Diambil Oleh</label>
            <input type="text" class="form-control" id="diambil_oleh" name="diambil_oleh" value="<?php echo htmlspecialchars($data['diambil_oleh']); ?>" required>
            <div class="invalid-feedback">Nama pengambil wajib diisi!</div>
        </div>

        <div class="mb-3">
            <label for="keperluan" class="form-label">Keperluan</label>
            <input type="text" class="form-control" id="keperluan" name="keperluan" value="<?php echo htmlspecialchars($data['keperluan']); ?>" required>
            <div class="invalid-feedback">Keperluan wajib diisi!</div>
        </div>

        <div class="mb-3">
            <label for="status" class="form-label">Status</label>
            <select class="form-select" id="status" name="status" required>
                <option value="">Pilih status</option>
                <option value="pinjam" <?php echo $data['status'] == 'pinjam' ? 'selected' : ''; ?>>Pinjam</option>
                <option value="ambil" <?php echo $data['status'] == 'ambil' ? 'selected' : ''; ?>>Ambil</option>
            </select>
            <div class="invalid-feedback">Pilih status!</div>
        </div>

        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        <a href="stok_digunakan.php" class="btn btn-secondary">Batal</a>
    </form>
</div>

<?php include 'footer.php'; ?>