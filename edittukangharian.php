<?php
include('header.php');
include('koneksi.php');

// Mengambil data berdasarkan ID yang dipilih
if (isset($_GET['id'])) {
  $id = $_GET['id'];
  $query = mysqli_query($koneksi, "SELECT * FROM tukang WHERE id = '$id'");
  $data = mysqli_fetch_assoc($query);
} else {
  echo "<script>alert('ID tidak ditemukan');</script>";

  exit;
}
?>
</br>
</br>
<div class="form-container">
  <h1 class="form-title">Edit Data Pekerjaan Tukang</h1>
  <form action="update_tukang.php" method="post" enctype="multipart/form-data">
    <!-- ID tersembunyi untuk kebutuhan update -->
    <input type="hidden" name="id" value="<?php echo $data['id']; ?>">

    <!-- Nama Tukang -->
    <label for="namaTukang" class="form-label">Nama Tukang:</label>
    <input type="text" id="namaTukang" name="namaTukang" class="form-input" required value="<?php echo $data['namaTukang']; ?>">

    <!-- Status Tukang -->
    <label for="statusTukang" class="form-label">Status Tukang:</label>
    <div>
      <input type="radio" id="tukang" name="statusTukang" value="Tukang" required>
      <label for="tukang">Tukang</label>
    </div>
    <div>
      <input type="radio" id="pembantuTukang" name="statusTukang" value="Pembantu Tukang" required>
      <label for="pembantuTukang">Pembantu Tukang</label>
    </div><br>

    <!-- Asal Tukang -->
    <label for="asalTukang" class="form-label">Asal Tukang:</label>
    <div>
      <input type="radio" id="ep" name="asalTukang" value="EP" required>
      <label for="ep">EP</label>
    </div>
    <div>
      <input type="radio" id="ge" name="asalTukang" value="GE" required>
      <label for="ge">GE</label>
    </div>
    <div>
      <input type="radio" id="pu" name="asalTukang" value="PU" required>
      <label for="pu">PU</label>
    </div><br>

    <!-- Hari Kerja -->
    <label for="hariKerja" class="form-label">Hari Kerja:</label>
    <input type="date" id="hariKerja" name="hariKerja" class="form-input" required value="<?php echo $data['hariKerja']; ?>">

    <!-- Jam Kerja -->
    <div class="flex-row">
      <div>
        <label for="awalBekerja" class="form-label">Awal Bekerja:</label>
        <input type="time" id="awalBekerja" name="awalBekerja" class="form-input" required value="<?php echo $data['awalBekerja']; ?>">
      </div>
      <div>
        <label for="selesaiBekerja" class="form-label">Selesai Bekerja:</label>
        <input type="time" id="selesaiBekerja" name="selesaiBekerja" class="form-input" required value="<?php echo $data['selesaiBekerja']; ?>">
      </div>
    </div>

    <!-- Pekerjaan -->
    <label for="pekerjaan" class="form-label">Pekerjaan:</label>
    <textarea id="pekerjaan" name="pekerjaan" rows="3" class="form-textarea" required><?php echo $data['pekerjaan']; ?></textarea>

    <!-- Material -->
    <label for="material" class="form-label">Material:</label>
    <textarea id="material" name="material" rows="3" class="form-textarea" required><?php echo $data['material']; ?></textarea>

    <!-- Kendala Lapangan -->
    <label for="kendalaLapangan" class="form-label">Kendala Lapangan:</label>
    <textarea id="kendalaLapangan" name="kendalaLapangan" rows="3" class="form-textarea"><?php echo $data['kendalaLapangan']; ?></textarea>

    <!-- Submit and Back Buttons -->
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