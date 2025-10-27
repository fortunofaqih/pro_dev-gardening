<?php include('header.php'); ?>

</br>
</br>

<div class="form-container">
  <h1 class="form-title">Form Isian Pekerjaan Tukang</h1>
  <form action="aksi_tukang.php" method="post" enctype="multipart/form-data">
    <!-- Nama Tukang -->
    <label for="namaTukang" class="form-label">Nama Tukang:</label>
    <input type="text" id="namaTukang" name="namaTukang" class="form-input" required>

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
    <input type="date" id="hariKerja" name="hariKerja" class="form-input" required>

    <!-- Jam Kerja -->
    <div class="flex-row">
      <div>
        <label for="awalBekerja" class="form-label">Awal Bekerja:</label>
        <input type="time" id="awalBekerja" name="awalBekerja" class="form-input" required>
      </div>
      <div>
        <label for="selesaiBekerja" class="form-label">Selesai Bekerja:</label>
        <input type="time" id="selesaiBekerja" name="selesaiBekerja" class="form-input" required>
      </div>
    </div>

    <!-- Pekerjaan -->
    <label for="pekerjaan" class="form-label">Pekerjaan:</label>
    <textarea id="pekerjaan" name="pekerjaan" rows="3" class="form-textarea" required></textarea>

    <!-- Material -->
    <label for="material" class="form-label">Material:</label>
    <textarea id="material" name="material" rows="3" class="form-textarea" required></textarea>

    <!-- Kendala Lapangan -->
    <label for="kendalaLapangan" class="form-label">Kendala Lapangan:</label>
    <textarea id="kendalaLapangan" name="kendalaLapangan" rows="3" class="form-textarea"></textarea>

    <!-- Submit and Back Buttons -->
    <div class="text-center flex justify-center gap-4">
      <button type="reset" class="form-button btn btn-success">Reset</button>
      <a href="index.php">
        <input type="button" value="Kembali" class="form-button btn btn-warning" />
      </a>
      <button type="submit" class="form-button">Submit</button>
    </div>
  </form>
</div>
</body>

<?php include('footer.php'); ?>