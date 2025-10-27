<?php include 'header.php'; ?>
</br>
</br>
<div class="form-container">

    <h2 class="form-title">Form Persetujuan Barang Digunakan </h2>


    <?php
    //$conn = mysqli_connect("localhost", "root", "", "db_stok_barang01");
    $conn = mysqli_connect("localhost", "u8773176_pd", "bonbin12345", "u8773176_pd");

    if (!isset($_GET['id']) || empty($_GET['id'])) {
        echo '<div class="alert alert-danger">ID tidak ditemukan!</div>';
        echo '<a href="stok_digunakan.php" class="btn btn-secondary">Kembali ke Barang Digunakan</a>';
        exit;
    }

    $id = (int)$_GET['id'];

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $kadept_danang = isset($_POST['kadept_danang']) ? 1 : 0;
        $staff_eng_briant = isset($_POST['staff_eng_briant']) ? 1 : 0;
        $staff_eng_iqbal = isset($_POST['staff_eng_iqbal']) ? 1 : 0;
        $staff_eng_khodir = isset($_POST['staff_eng_khodir']) ? 1 : 0;
        $staff_eng_nikade = isset($_POST['staff_eng_nikade']) ? 1 : 0;
        $staff_eng_aldo = isset($_POST['staff_eng_aldo']) ? 1 : 0;
        $staff_eng_sulkan = isset($_POST['staff_eng_sulkan']) ? 1 : 0;

        $update_query = "UPDATE stok_transaksi_gardening
                             SET approved_keluar_by_kadept_danang = $kadept_danang,
                                 approved_keluar_by_staff_eng_briant = $staff_eng_briant,
                                 approved_keluar_by_staff_eng_iqbal = $staff_eng_iqbal,
                                 approved_keluar_by_staff_eng_khodir = $staff_eng_khodir,
                                 approved_keluar_by_staff_eng_nikade = $staff_eng_nikade,
                                 approved_keluar_by_staff_eng_aldo = $staff_eng_aldo,
                                 approved_keluar_by_staff_eng_sulkan = $staff_eng_sulkan
                             WHERE id = $id AND jumlah_keluar > 0";

        if (mysqli_query($conn, $update_query)) {
            echo '<div class="alert alert-success">Persetujuan berhasil disimpan! <a href="stok_digunakan.php">Kembali ke Barang Digunakan</a></div>';
        } else {
            echo '<div class="alert alert-danger">Gagal menyimpan persetujuan: ' . mysqli_error($conn) . '</div>';
        }
    }

    $query = "SELECT nomor_surat, nama_barang, diambil_oleh, keperluan, 
                         approved_keluar_by_kadept_danang, approved_keluar_by_staff_eng_briant, 
                         approved_keluar_by_staff_eng_iqbal, approved_keluar_by_staff_eng_khodir, 
                         approved_keluar_by_staff_eng_nikade, approved_keluar_by_staff_eng_aldo, 
                         approved_keluar_by_staff_eng_sulkan 
                  FROM stok_transaksi_gardening 
                  WHERE id = $id AND jumlah_keluar > 0";
    $result = mysqli_query($conn, $query);
    $data = mysqli_fetch_assoc($result);

    if (!$data) {
        echo '<div class="alert alert-warning">Data tidak ditemukan untuk ID ini!</div>';
        echo '<a href="stok_digunakan.php" class="btn btn-secondary">Kembali ke Barang Digunakan</a>';
        exit;
    }
    ?>

    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Nomor Surat</label>
            <input type="text" class="form-control" value="<?php echo htmlspecialchars($data['nomor_surat'] ?: '-'); ?>" disabled>
        </div>

        <div class="mb-3">
            <label class="form-label">Nama Barang</label>
            <input type="text" class="form-control" value="<?php echo htmlspecialchars($data['nama_barang']); ?>" disabled>
        </div>

        <div class="mb-3">
            <label class="form-label">Diambil Oleh</label>
            <input type="text" class="form-control" value="<?php echo htmlspecialchars($data['diambil_oleh']); ?>" disabled>
        </div>

        <div class="mb-3">
            <label class="form-label">Keperluan</label>
            <input type="text" class="form-control" value="<?php echo htmlspecialchars($data['keperluan']); ?>" disabled>
        </div>

        <div class="mb-3 form-check">
            <input type="checkbox" class="form-check-input" id="kadept_danang" name="kadept_danang" <?php echo $data['approved_keluar_by_kadept_danang'] ? 'checked' : ''; ?>>
            <label class="form-check-label" for="kadept_danang">Approved by Kadept Engineering - Danang P</label>
        </div>

        <div class="mb-3 form-check">
            <input type="checkbox" class="form-check-input" id="staff_eng_briant" name="staff_eng_briant" <?php echo $data['approved_keluar_by_staff_eng_briant'] ? 'checked' : ''; ?>>
            <label class="form-check-label" for="staff_eng_briant">Approved by Staff Engineering - Briant</label>
        </div>

        <div class="mb-3 form-check">
            <input type="checkbox" class="form-check-input" id="staff_eng_iqbal" name="staff_eng_iqbal" <?php echo $data['approved_keluar_by_staff_eng_iqbal'] ? 'checked' : ''; ?>>
            <label class="form-check-label" for="staff_eng_iqbal">Approved by Staff Engineering - Iqbal</label>
        </div>

        <div class="mb-3 form-check">
            <input type="checkbox" class="form-check-input" id="staff_eng_khodir" name="staff_eng_khodir" <?php echo $data['approved_keluar_by_staff_eng_khodir'] ? 'checked' : ''; ?>>
            <label class="form-check-label" for="staff_eng_khodir">Approved by Staff Engineering - Khodir</label>
        </div>

        <div class="mb-3 form-check">
            <input type="checkbox" class="form-check-input" id="staff_eng_nikade" name="staff_eng_nikade" <?php echo $data['approved_keluar_by_staff_eng_nikade'] ? 'checked' : ''; ?>>
            <label class="form-check-label" for="staff_eng_nikade">Approved by Staff Engineering - Nikade</label>
        </div>

        <div class="mb-3 form-check">
            <input type="checkbox" class="form-check-input" id="staff_eng_aldo" name="staff_eng_aldo" <?php echo $data['approved_keluar_by_staff_eng_aldo'] ? 'checked' : ''; ?>>
            <label class="form-check-label" for="staff_eng_aldo">Approved by Staff Engineering - Aldo</label>
        </div>

        <div class="mb-3 form-check">
            <input type="checkbox" class="form-check-input" id="staff_eng_sulkan" name="staff_eng_sulkan" <?php echo $data['approved_keluar_by_staff_eng_sulkan'] ? 'checked' : ''; ?>>
            <label class="form-check-label" for="staff_eng_sulkan">Approved by Staff Engineering - Sulkan</label>
        </div>

        <button type="submit" class="btn btn-primary">Simpan Persetujuan</button>
        <a href="stok_digunakan.php" class="btn btn-secondary">Batal</a>
    </form>
</div>

<?php include 'footer.php'; ?>