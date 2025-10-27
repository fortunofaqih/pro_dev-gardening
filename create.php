<?php include 'header.php'; ?>
</br>
</br>
<div class="form-container">

    <h2 class="form-title">Tambah Data Stok Masuk</h2>
    <h2 class="form-title">--- GARDENING ----</h2>
    <?php
    $conn = mysqli_connect("localhost", "u8773176_pd", "bonbin12345", "u8773176_pd");
    //$conn = mysqli_connect("localhost", "root", "", "u8773176_pd");

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $tanggal_transaksi = $_POST['tanggal_transaksi'];
        $nomor_surat = $_POST['nomor_surat'];
        $perihal = $_POST['perihal'];
        $nama_barang = $_POST['nama_barang']; // Array
        $jumlah_masuk = $_POST['jumlah_masuk']; // Array
        $satuan = $_POST['satuan']; // Array

        // Validasi dasar
        if (empty($tanggal_transaksi)) {
            echo '<div class="alert alert-danger">Tanggal wajib diisi!</div>';
        } else {
            $success = true;
            for ($i = 0; $i < count($nama_barang); $i++) {
                if (empty($nama_barang[$i]) || empty($jumlah_masuk[$i]) || empty($satuan[$i])) {
                    echo '<div class="alert alert-danger">Semua kolom barang wajib diisi!</div>';
                    $success = false;
                    break;
                } elseif ($jumlah_masuk[$i] <= 0) {
                    echo '<div class="alert alert-danger">Jumlah masuk harus lebih dari 0!</div>';
                    $success = false;
                    break;
                }
            }

            if ($success) {
                // Simpan semua barang ke database
                for ($i = 0; $i < count($nama_barang); $i++) {
                    $query = "INSERT INTO stok_transaksi_gardening (tanggal_transaksi, nomor_surat, perihal, nama_barang, jumlah_masuk, satuan) 
                                  VALUES ('$tanggal_transaksi', '$nomor_surat', '$perihal', '{$nama_barang[$i]}', '{$jumlah_masuk[$i]}', '{$satuan[$i]}')";
                    if (!mysqli_query($conn, $query)) {
                        $success = false;
                        echo '<div class="alert alert-danger">Gagal menyimpan data: ' . mysqli_error($conn) . '</div>';
                        break;
                    }
                }
                if ($success) {
                    echo '<div class="alert alert-success">Semua stok masuk berhasil ditambahkan! <a href="index.php">Kembali ke Dashboard</a></div>';
                }
            }
        }
    }
    ?>

    <form method="POST" id="stokForm" class="needs-validation" novalidate>
        <div class="mb-3">
            <label for="tanggal_transaksi" class="form-label">Tanggal Surat</label>
            <input type="date" class="form-control" id="tanggal_transaksi" name="tanggal_transaksi" value="<?php echo date('Y-m-d'); ?>" required>
            <div class="invalid-feedback">Tanggal wajib diisi!</div>
        </div>

        <div class="mb-3">
            <label for="nomor_surat" class="form-label">Nomor Surat</label>
            <input type="text" class="form-control" id="nomor_surat" name="nomor_surat" placeholder="Masukkan nomor surat (opsional)">
        </div>

        <div class="mb-3">
            <label for="perihal" class="form-label">Perihal</label>
            <input type="text" class="form-control" id="perihal" name="perihal" placeholder="Masukkan perihal (opsional)">
        </div>

        <div id="barangContainer">
            <div class="row mb-3 barang-item">
                <div class="col-md-4">
                    <label class="form-label">Nama Barang</label>
                    <input type="text" class="form-control" name="nama_barang[]" placeholder="Masukkan nama barang" required>
                    <div class="invalid-feedback">Nama barang wajib diisi!</div>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Jumlah Masuk</label>
                    <input type="number" class="form-control" name="jumlah_masuk[]" min="1" placeholder="Masukkan jumlah" required>
                    <div class="invalid-feedback">Jumlah harus lebih dari 0!</div>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Satuan</label>
                    <input type="text" class="form-control" name="satuan[]" placeholder="Masukkan satuan" required>
                    <div class="invalid-feedback">Satuan wajib diisi!</div>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="button" class="btn btn-danger btn-sm remove-barang" disabled>Delete [-]</button>
                </div>
            </div>
        </div>

        <div class="mb-3">
            <button type="button" class="btn btn-success btn-sm" id="addBarang">add [+]</button>
        </div>

        <button type="submit" class="btn btn-primary">Simpan Semua</button>
        <a href="index.php" class="btn btn-secondary">Batal</a>
    </form>
</div>
<?php include 'footer.php'; ?>