<?php
include('header.php');
include('koneksi.php'); // File koneksi database

// Mendapatkan data laporan berdasarkan ID
$id = $_GET['id'];
$query = mysqli_query($koneksi, "SELECT * FROM laporan_harian WHERE id='$id'");
$data = mysqli_fetch_assoc($query);
?>
</br>
</br>
<div class="form-container">
    <h2 class="form-title">Form Edit Laporan Pekerjaan Harian</h2>
    <form action="update_laporan.php" method="post" enctype="multipart/form-data">
        <!-- Input hidden untuk ID laporan -->
        <input type="hidden" name="id" value="<?php echo $data['id']; ?>">

        <label for="pekerjaan" class="form-label">Pekerjaan:</label>
        <input type="text" id="pekerjaan" name="pekerjaan" class="form-input" value="<?php echo $data['pekerjaan']; ?>" required>

        <label for="lokasi" class="form-label">Lokasi:</label>
        <input type="text" id="lokasi" name="lokasi" class="form-input" value="<?php echo $data['lokasi']; ?>" required>

        <label for="jenis_pekerjaan" class="form-label">Jenis Pekerjaan:</label>
        <textarea id="jenis_pekerjaan" name="jenis_pekerjaan" class="form-textarea" rows="4"><?php echo $data['jenis_pekerjaan']; ?></textarea>

        <label for="tanggal" class="form-label">Hari / Tanggal:</label>
        <input type="date" id="tanggal" name="tanggal" class="form-input" value="<?php echo $data['tanggal']; ?>" required>

        <label for="hari_ke" class="form-label">Hari Ke:</label>
        <input type="number" id="hari_ke" name="hari_ke" class="form-input" value="<?php echo $data['hari_ke']; ?>" required>

        <label for="waktu_pelaksanaan" class="form-label">Waktu Pelaksanaan (hari):</label>
        <input type="number" id="waktu_pelaksanaan" name="waktu_pelaksanaan" class="form-input" value="<?php echo $data['waktu_pelaksanaan']; ?>" required>

        <label for="sisa_waktu" class="form-label">Sisa Waktu Pelaksanaan (hari):</label>
        <input type="number" id="sisa_waktu" name="sisa_waktu" class="form-input" value="<?php echo $data['sisa_waktu']; ?>" required>

        <label for="jumlah_tenaga_kerja" class="form-label">Jumlah Tenaga Kerja:</label>
        <div class="grid grid-cols-2 gap-4 mb-4">
            <div>
                <label for="tukang" class="form-label">Jumlah Tukang:</label>
                <input type="number" id="tukang" name="jumlah_tukang" class="form-input" min="0" value="<?php echo $data['jumlah_tukang']; ?>" required>
            </div>
            <div>
                <label for="nama_tukang" class="form-label">Nama Tukang:</label>
                <input type="text" id="nama_tukang" name="nama_tukang" class="form-input" value="<?php echo $data['nama_tukang']; ?>" required>
            </div>
            <div>
                <label for="pembantu_tukang" class="form-label">Jumlah Pembantu Tukang:</label>
                <input type="number" id="pembantu_tukang" name="jumlah_pembantu_tukang" class="form-input" min="0" value="<?php echo $data['jumlah_pembantu_tukang']; ?>" required>
            </div>
            <div>
                <label for="nama_pembantu_tukang" class="form-label">Nama Pembantu Tukang:</label>
                <input type="text" id="nama_pembantu_tukang" name="nama_pembantu_tukang" class="form-input" value="<?php echo $data['nama_pembantu_tukang']; ?>" required>
            </div>
        </div>

        <label for="kendala_lapangan" class="form-label">Kendala Lapangan:</label>
        <textarea id="kendala_lapangan" name="kendala_lapangan" class="form-textarea" rows="4"><?php echo $data['kendala_lapangan']; ?></textarea>

        <!-- Update and Back Buttons -->
        <div class="text-center flex justify-center gap-4">
            <button type="reset" class="form-button btn btn-success">Reset</button>
            <a href="index.php">
                <input type="button" value="Kembali" class="form-button btn btn-warning" />
            </a>
            <button type="submit" class="form-button">Update</button>
        </div>
    </form>
</div>


<?php include('footer.php'); ?>