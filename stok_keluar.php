<?php include 'header.php'; ?>

</br>
</br>
<div class="form-container">

    <h2 class="form-title">Catat Stok Keluar</h2>
    <h2 class="form-title">---- GARDENING ----</h2>
    <?php
    $conn = mysqli_connect("localhost", "u8773176_pd", "bonbin12345", "u8773176_pd");
    //$conn = mysqli_connect("localhost", "root", "", "u8773176_pd");

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $nama_barang = $_POST['nama_barang'];
        $nomor_surat = $_POST['nomor_surat'];
        $tanggal_keluar = $_POST['tanggal_keluar'];
        $jumlah_keluar = $_POST['jumlah_keluar'];
        $diambil_oleh = $_POST['diambil_oleh'];
        $keperluan = $_POST['keperluan'];
        $status = $_POST['status'];
        $tanggal_transaksi = date('Y-m-d');

        if (empty($nama_barang) || empty($nomor_surat) || empty($tanggal_keluar) || empty($jumlah_keluar) || empty($diambil_oleh) || empty($keperluan) || empty($status)) {
            echo '<div class="alert alert-danger">Semua kolom wajib diisi!</div>';
        } elseif ($jumlah_keluar <= 0) {
            echo '<div class="alert alert-danger">Jumlah keluar harus lebih dari 0!</div>';
        } else {
            $stok_query = "SELECT (SUM(jumlah_masuk) - SUM(COALESCE(jumlah_keluar, 0))) AS stok_sisa 
                          FROM stok_transaksi_gardening
                          WHERE nama_barang = '$nama_barang' AND nomor_surat = '$nomor_surat'";
            $stok_result = mysqli_query($conn, $stok_query);
            $stok_row = mysqli_fetch_assoc($stok_result);
            $stok_sisa = $stok_row['stok_sisa'] ?? 0;

            if ($stok_sisa >= $jumlah_keluar) {
                $query = "INSERT INTO stok_transaksi_gardening (tanggal_transaksi, nama_barang, nomor_surat,tanggal_keluar, jumlah_keluar, diambil_oleh, keperluan, status) 
                         VALUES ('$tanggal_transaksi', '$nama_barang', '$nomor_surat', '$tanggal_keluar','$jumlah_keluar', '$diambil_oleh', '$keperluan', '$status')";

                if (mysqli_query($conn, $query)) {
                    echo '<div class="alert alert-success">Stok keluar berhasil dicatat! ' .
                        ($_SESSION['user']['role'] == 'admin' ? '<a href="index.php">Kembali ke Dashboard</a>' : '') .
                        '</div>';
                } else {
                    echo '<div class="alert alert-danger">Gagal mencatat stok keluar: ' . mysqli_error($conn) . '</div>';
                }
            } else {
                echo '<div class="alert alert-warning">Stok tidak cukup! Stok tersedia untuk Nomor Surat ' . htmlspecialchars($nomor_surat) . ': ' . $stok_sisa . '</div>';
            }
        }
    }
    ?>

    <form method="POST" class="needs-validation" novalidate>
        <div class="mb-3">
            <label for="nama_barang" class="form-label">Nama Barang - Nomor Surat</label>
            <select class="form-select" id="nama_barang" name="nama_barang" onchange="updateNomorSurat(this)" required>
                <option value="">Pilih barang dan nomor surat</option>
                <?php
                $barang_query = "SELECT 
                                    nama_barang,
                                    nomor_surat,
                                    (SUM(jumlah_masuk) - SUM(COALESCE(jumlah_keluar, 0))) AS stok_akhir
                                 FROM stok_transaksi_gardening
                                 WHERE nomor_surat IS NOT NULL
                                 GROUP BY nama_barang, nomor_surat
                                 ORDER BY nama_barang, nomor_surat";
                $barang_result = mysqli_query($conn, $barang_query);

                while ($barang = mysqli_fetch_assoc($barang_result)) {
                    $stok_akhir = $barang['stok_akhir'] ?? 0;
                    $value = $barang['nama_barang'];
                    $label = $barang['nama_barang'] . ' - ' . $barang['nomor_surat'] . ' - Stok Akhir: ' . $stok_akhir;
                    $data_nomor_surat = $barang['nomor_surat'];
                    $disabled = $stok_akhir <= 0 ? 'disabled' : '';
                    $class = $stok_akhir <= 0 ? 'text-danger-option' : '';
                    echo "<option value='$value' data-nomor-surat='$data_nomor_surat' $disabled class='$class'>$label</option>";
                }
                ?>
            </select>
            <input type="hidden" id="nomor_surat" name="nomor_surat" value="">
            <div class="invalid-feedback">Pilih nama barang dan nomor surat!</div>
        </div>
        <div class="mb-3">
            <label for="jumlah_keluar" class="form-label">Tanggal Keluar</label>
            <input type="date" class="form-control" id="tanggal_keluar" name="tanggal_keluar" min="1" placeholder="Masukkan tanggal keluar" required>
            <div class="invalid-feedback">Tanggal keluar harus diisi</div>
        </div>
        <div class="mb-3">
            <label for="jumlah_keluar" class="form-label">Jumlah Keluar</label>
            <input type="number" class="form-control" id="jumlah_keluar" name="jumlah_keluar" min="1" placeholder="Masukkan jumlah" required>
            <div class="invalid-feedback">Jumlah harus lebih dari 0!</div>
        </div>

        <div class="mb-3">
            <label for="diambil_oleh" class="form-label">Diambil Oleh</label>
            <input type="text" class="form-control" id="diambil_oleh" name="diambil_oleh" placeholder="Masukkan nama" required>
            <div class="invalid-feedback">Nama pengambil wajib diisi!</div>
        </div>

        <div class="mb-3">
            <label for="keperluan" class="form-label">Keperluan</label>
            <input type="text" class="form-control" id="keperluan" name="keperluan" placeholder="Masukkan keperluan" required>
            <div class="invalid-feedback">Keperluan wajib diisi!</div>
        </div>

        <div class="mb-3">
            <label for="status" class="form-label">Status</label>
            <select class="form-select" id="status" name="status" required>
                <option value="">Pilih status</option>
                <option value="pinjam">Pinjam</option>
                <option value="ambil">Ambil</option>
            </select>
            <div class="invalid-feedback">Pilih status!</div>
        </div>

        <button type="submit" class="btn btn-primary">Simpan</button>

        <?php if ($_SESSION['user']['role'] == 'admin') { ?>
            <a href="index.php" class="btn btn-secondary">Back</a>
        <?php } ?>
        <?php if ($_SESSION['user']['role'] == 'staf') { ?>
            <a href="stok_digunakan.php" class="btn btn-secondary">Back</a>
        <?php } ?>
    </form>
</div>

<?php include 'footer.php'; ?>