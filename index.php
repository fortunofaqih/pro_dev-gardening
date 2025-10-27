<?php
session_start(); // Mulai session
include('header.php');
include('koneksi2.php');
?>

<div style="background-image: url('assets/img/proning.png'); background-size: 612px 382px; background-repeat: no-repeat; background-position: center;" class="container">
  <div class="page-inner">

    <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4">
      <div>
        <h3 class="fw-bold mb-3">Dashboard - Gardening</h3>
      </div>
    </div>

    <?php if (isset($_SESSION['user'])) { ?>
      <?php if ($_SESSION['user']['role'] == 'admin') { ?>
        <!-- Tampilan untuk Admin -->
        <div class="col-12" style="max-width: 600px;">
          <div class="card bg-white text-dark border-light">
            <div class="card-body">
              <div class="row align-items-center">
                <div class="col-3">
                  <i class="fa fa-leaf" style="font-size:72px"></i>
                </div>
                <div class="col-9 text-end">
                  <h5 class="card-title mb-1">Laporan Harian Tukang dan Stok Barang</h5>
                  <p class="card-text mb-0">Dept. Enginering & Project Development</p>
                  <p class="card-text mb-0">GARDENING</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      <?php } elseif ($_SESSION['user']['role'] == 'staf') { ?>
        <!-- Tampilan untuk Staf -->
        <div class="alert alert-info">Selamat datang, <?php echo $_SESSION['user']['username']; ?>! Anda dapat mengakses fitur staf.</div>
        <a href="stok_digunakan.php" class="btn btn-primary">Lanjutkan</a>
      <?php } elseif ($_SESSION['user']['role'] == 'guest') { ?>
        <!-- Tampilan untuk Guest -->
        <div class="alert alert-info">Selamat datang, <?php echo $_SESSION['user']['username']; ?>! Anda hanya dapat mengakses halaman Stok Keluar.</div>
        <a href="stok_keluar_guest.php" class="btn btn-primary">Lanjutkan</a>
      <?php } ?>
    <?php } else { ?>
      <!-- Jika belum login -->
      <div class="alert alert-warning">Silakan login terlebih dahulu.</div>
      <a href="login.php" class="btn btn-success">Login</a>
    <?php } ?>
  </div>
</div>

<?php include('footer.php'); ?>