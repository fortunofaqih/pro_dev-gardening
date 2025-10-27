<footer class="footer">
  <div class="container-fluid d-flex justify-content-center">
    <div class="copyright">
      &copy; 2025 Made by
      <i class="fa fa-heart heart text-danger"></i>
      <a href="http://www.surabayazoo.co.id">surabayazoo</a>
    </div>
  </div>
</footer>
</div>
</div>

<!--   Core JS Files   -->
<script src="assets/js/core/jquery-3.7.1.min.js"></script>
<!--<script src="assets/js/core/popper.min.js"></script>
<script src="assets/js/core/bootstrap.min.js"></script> -->

<!-- jQuery Scrollbar -->
<script src="assets/js/plugin/jquery-scrollbar/jquery.scrollbar.min.js"></script>

<!-- Chart JS -->
<script src="assets/js/plugin/chart.js/chart.min.js"></script>

<!-- jQuery Sparkline -->
<script src="assets/js/plugin/jquery.sparkline/jquery.sparkline.min.js"></script>

<!-- Chart Circle -->
<script src="assets/js/plugin/chart-circle/circles.min.js"></script>

<!-- Datatables -->
<script src="assets/js/plugin/datatables/datatables.min.js"></script>

<!-- Bootstrap Notify 
<script src="assets/js/plugin/bootstrap-notify/bootstrap-notify.min.js"></script>-->

<!-- jQuery Vector Maps -->
<script src="assets/js/plugin/jsvectormap/jsvectormap.min.js"></script>
<script src="assets/js/plugin/jsvectormap/world.js"></script>

<!-- Sweet Alert -->
<script src="assets/js/plugin/sweetalert/sweetalert.min.js"></script>

<!-- Kaiadmin JS -->
<script src="assets/js/kaiadmin.min.js"></script>

<!-- Kaiadmin DEMO methods, don't include it in your project! 
<script src="assets/js/setting-demo.js"></script>
<script src="assets/js/demo.js"></script>-->

<script>
  $(document).ready(function() {
    $("#basic-datatables").DataTable({});

    $("#multi-filter-select").DataTable({
      pageLength: 5,
      initComplete: function() {
        this.api()
          .columns()
          .every(function() {
            var column = this;
            var select = $(
                '<select class="form-select"><option value=""></option></select>'
              )
              .appendTo($(column.footer()).empty())
              .on("change", function() {
                var val = $.fn.dataTable.util.escapeRegex($(this).val());

                column
                  .search(val ? "^" + val + "$" : "", true, false)
                  .draw();
              });

            column
              .data()
              .unique()
              .sort()
              .each(function(d, j) {
                select.append(
                  '<option value="' + d + '">' + d + "</option>"
                );
              });
          });
      },
    });

    // Add Row
    $("#add-row").DataTable({
      pageLength: 5,
    });

    var action =
      '<td> <div class="form-button-action"> <button type="button" data-bs-toggle="tooltip" title="" class="btn btn-link btn-primary btn-lg" data-original-title="Edit Task"> <i class="fa fa-edit"></i> </button> <button type="button" data-bs-toggle="tooltip" title="" class="btn btn-link btn-danger" data-original-title="Remove"> <i class="fa fa-times"></i> </button> </div> </td>';

    $("#addRowButton").click(function() {
      $("#add-row")
        .dataTable()
        .fnAddData([
          $("#addName").val(),
          $("#addPosition").val(),
          $("#addOffice").val(),
          action,
        ]);
      $("#addRowModal").modal("hide");
    });
  });
</script>
<!-- javascript stok -->

<!-- Custom JS untuk toggle sidebar -->
<script>
  function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('overlay');
    sidebar.classList.toggle('active');
    overlay.classList.toggle('active');
  }
</script>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
  // Fungsi untuk menambah baris barang baru
  document.getElementById('addBarang').addEventListener('click', function() {
    const container = document.getElementById('barangContainer');
    const newRow = document.createElement('div');
    newRow.className = 'row mb-3 barang-item';
    newRow.innerHTML = `
                <div class="col-md-4">
                    <input type="text" class="form-control" name="nama_barang[]" placeholder="Masukkan nama barang" required>
                    <div class="invalid-feedback">Nama barang wajib diisi!</div>
                </div>
                <div class="col-md-3">
                    <input type="number" class="form-control" name="jumlah_masuk[]" min="1" placeholder="Masukkan jumlah" required>
                    <div class="invalid-feedback">Jumlah harus lebih dari 0!</div>
                </div>
                <div class="col-md-3">
                    <input type="text" class="form-control" name="satuan[]" placeholder="Masukkan satuan" required>
                    <div class="invalid-feedback">Satuan wajib diisi!</div>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="button" class="btn btn-danger btn-sm remove-barang">Hapus</button>
                </div>
            `;
    container.appendChild(newRow);
    updateRemoveButtons();
  });

  // Fungsi untuk menghapus baris barang
  document.addEventListener('click', function(e) {
    if (e.target.classList.contains('remove-barang')) {
      e.target.closest('.barang-item').remove();
      updateRemoveButtons();
    }
  });

  // Fungsi untuk mengatur tombol hapus (disable jika hanya 1 baris)
  function updateRemoveButtons() {
    const items = document.querySelectorAll('.barang-item');
    const removeButtons = document.querySelectorAll('.remove-barang');
    if (items.length === 1) {
      removeButtons[0].disabled = true;
    } else {
      removeButtons.forEach(btn => btn.disabled = false);
    }
  }

  // Validasi form Bootstrap
  (function() {
    'use strict'
    var form = document.getElementById('stokForm');
    form.addEventListener('submit', function(event) {
      if (!form.checkValidity()) {
        event.preventDefault();
        event.stopPropagation();
      }
      form.classList.add('was-validated');
    }, false);
  })();
</script>

<script>
  (function() {
    'use strict'
    var forms = document.querySelectorAll('.needs-validation')
    Array.prototype.slice.call(forms).forEach(function(form) {
      form.addEventListener('submit', function(event) {
        if (!form.checkValidity()) {
          event.preventDefault()
          event.stopPropagation()
        }
        form.classList.add('was-validated')
      }, false)
    })
  })()

  function updateNomorSurat(select) {
    var selectedOption = select.options[select.selectedIndex];
    var nomorSurat = selectedOption.getAttribute('data-nomor-surat');
    document.getElementById('nomor_surat').value = nomorSurat;
  }
</script>

<script>
  document.getElementById('searchInput').addEventListener('keyup', function() {
    let searchValue = this.value.toLowerCase();
    let rows = document.getElementById('stokTableBody').getElementsByTagName('tr');
    for (let row of rows) {
      let noSurat = row.cells[2].textContent.toLowerCase();
      let perihal = row.cells[3].textContent.toLowerCase();
      let namaBarang = row.cells[5].textContent.toLowerCase();
      row.style.display = (noSurat.includes(searchValue) || perihal.includes(searchValue) || namaBarang.includes(searchValue)) ? '' : 'none';
    }
  });
</script>


<script>
  document.getElementById('searchInput').addEventListener('keyup', function() {
    let searchValue = this.value.toLowerCase();
    let rows = document.getElementById('stokTableBody').getElementsByTagName('tr');
    for (let row of rows) {
      let noSurat = row.cells[1].textContent.toLowerCase();
      let perihal = row.cells[2].textContent.toLowerCase();
      let namaBarang = row.cells[4].textContent.toLowerCase();
      let diambilOleh = row.cells[7].textContent.toLowerCase();
      let keperluan = row.cells[8].textContent.toLowerCase();
      row.style.display = (noSurat.includes(searchValue) || perihal.includes(searchValue) ||
        namaBarang.includes(searchValue) || diambilOleh.includes(searchValue) ||
        keperluan.includes(searchValue)) ? '' : 'none';
    }
  });
</script>

<script>
  (function() {
    'use strict'
    var form = document.querySelector('.needs-validation');
    form.addEventListener('submit', function(event) {
      if (!form.checkValidity()) {
        event.preventDefault();
        event.stopPropagation();
      }
      form.classList.add('was-validated');
    }, false);
  })();
</script>

</body>

</html>