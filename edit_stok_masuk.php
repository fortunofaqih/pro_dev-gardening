<?php include 'header.php'; ?>
</br>
</br>
<div class="form-container">
    <h2 class="form-title">Form Edit Stok Barang Masuk </h2>

    <?php
    $conn = mysqli_connect("localhost", "u8773176_pd", "bonbin12345", "u8773176_pd");

    if (!isset($_GET['id']) || empty($_GET['id'])) {
        echo '<div class="alert alert-danger">ID tidak ditemukan!</div>';
        echo '<a href="stok_masuk.php" class="btn btn-secondary">Kembali ke Stok Masuk</a>';
        exit;
    }

    $id = (int)$_GET['id'];

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $tanggal_transaksi = $_POST['tanggal_transaksi'];
        $nomor_surat = $_POST['nomor_surat'];
        $perihal = $_POST['perihal'];
        $nama_barang = $_POST['nama_barang'];
        $jumlah_masuk = $_POST['jumlah_masuk'];
        $satuan = $_POST['satuan'];

        if (empty($tanggal_transaksi) || empty($nama_barang) || empty($jumlah_masuk) || empty($satuan)) {
            echo '<div class="alert alert-danger">Tanggal, Nama Barang, Jumlah, dan Satuan wajib diisi!</div>';
        } elseif ($jumlah_masuk <= 0) {
            echo '<div class="alert alert-danger">Jumlah masuk harus lebih dari 0!</div>';
        } else {
            $update_query = "UPDATE stok_transaksi_gardening 
                                 SET tanggal_transaksi = '$tanggal_transaksi', 
                                     nomor_surat = '$nomor_surat', 
                                     perihal = '$perihal', 
                                     nama_barang = '$nama_barang', 
                                     jumlah_masuk = '$jumlah_masuk', 
                                     satuan = '$satuan'
                                 WHERE id = $id";

            if (mysqli_query($conn, $update_query)) {
                echo '<div class="alert alert-success">Data stok masuk berhasil diperbarui! <a href="stok_masuk.php">Kembali ke Stok Masuk</a></div>';
            } else {
                echo '<div class="alert alert-danger">Gagal memperbarui data: ' . mysqli_error($conn) . '</div>';
            }
        }
    }

    $query = "SELECT * FROM stok_transaksi_gardening WHERE id = $id AND jumlah_masuk > 0";
    $result = mysqli_query($conn, $query);
    $data = mysqli_fetch_assoc($result);

    if (!$data) {
        echo '<div class="alert alert-warning">Data tidak ditemukan untuk ID ini!</div>';
        echo '<a href="stok_masuk.php" class="btn btn-secondary">Kembali ke Stok Masuk</a>';
        exit;
    }
    ?>

    <form method="POST" class="needs-validation" novalidate>
        <div class="mb-3">
            <label for="tanggal_transaksi" class="form-label">Tanggal Surat</label>
            <input type="date" class="form-control" id="tanggal_transaksi" name="tanggal_transaksi" value="<?php echo $data['tanggal_transaksi']; ?>" required>
            <div class="invalid-feedback">Tanggal wajib diisi!</div>
        </div>

        <div class="mb-3">
            <label for="nomor_surat" class="form-label">Nomor Surat</label>
            <input type="text" class="form-control" id="nomor_surat" name="nomor_surat" value="<?php echo htmlspecialchars($data['nomor_surat']); ?>" placeholder="Masukkan nomor surat (opsional)">
        </div>

        <div class="mb-3">
            <label for="perihal" class="form-label">Perihal</label>
            <input type="text" class="form-control" id="perihal" name="perihal" value="<?php echo htmlspecialchars($data['perihal']); ?>" placeholder="Masukkan perihal (opsional)">
        </div>

        <div class="mb-3">
            <label for="nama_barang" class="form-label">Nama Barang</label>
            <input type="text" class="form-control" id="nama_barang" name="nama_barang" value="<?php echo htmlspecialchars($data['nama_barang']); ?>" required>
            <div class="invalid-feedback">Nama barang wajib diisi!</div>
        </div>

        <div class="mb-3">
            <label for="jumlah_masuk" class="form-label">Jumlah Masuk</label>
            <input type="number" class="form-control" id="jumlah_masuk" name="jumlah_masuk" min="1" value="<?php echo $data['jumlah_masuk']; ?>" required>
            <div class="invalid-feedback">Jumlah harus lebih dari 0!</div>
        </div>

        <div class="mb-3">
            <label for="satuan" class="form-label">Satuan</label>
            <input type="text" class="form-control" id="satuan" name="satuan" value="<?php echo htmlspecialchars($data['satuan']); ?>" required>
            <div class="invalid-feedback">Satuan wajib diisi!</div>
        </div>

        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        <a href="stok_masuk.php" class="btn btn-secondary">Batal</a>
    </form>
</div>

<?php include 'footer.php'; ?>