<?php
session_start();
if (!isset($_SESSION['user'])) {
  header("Location: login.php");
  exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <title>Dashboard Gardening - KBS</title>
  <meta
    content="width=device-width, initial-scale=1.0, shrink-to-fit=no"
    name="viewport" />
  <link
    rel="icon"
    href="assets/img/sbyzoo.ico"
    type="image/x-icon" />
  <!-- Fonts and icons -->
  <script src="assets/js/plugin/webfont/webfont.min.js"></script>
  <script>
    WebFont.load({
      google: {
        families: ["Public Sans:300,400,500,600,700"]
      },
      custom: {
        families: [
          "Font Awesome 5 Solid",
          "Font Awesome 5 Regular",
          "Font Awesome 5 Brands",
          "simple-line-icons",
        ],
        urls: ["assets/css/fonts.min.css"],
      },
      active: function() {
        sessionStorage.fonts = true;
      },
    });
  </script>

  <!-- CSS Files -->
  <link rel="stylesheet" href="assets/css/bootstrap.min.css" />
  <link rel="stylesheet" href="assets/css/plugins.min.css" />
  <link rel="stylesheet" href="assets/css/kaiadmin.min.css" />

  <!-- CSS Just for demo purpose, don't include it in your project 
  <link rel="stylesheet" href="assets/css/demo.css" />-->
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
  <style>
    body {
      background-color: #f3f4f6;
      font-family: Arial, sans-serif;
    }

    .form-container {
      max-width: 800px;
      margin: 2.5rem auto;
      /* Mengurangi margin atas */
      padding: 3rem;
      /* Mengurangi padding */
      background-color: #ffffff;
      border-radius: 8px;
      box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }


    .form-title {
      font-size: 1.75rem;
      font-weight: 600;
      color: #333333;
      margin-bottom: 1.5rem;
      text-align: center;
    }

    .form-label {
      font-weight: 500;
      color: #555555;
      margin-bottom: 0.5rem;
      display: block;
    }

    .form-input,
    .form-textarea {
      width: 100%;
      padding: 0.75rem;
      border: 1px solid #d1d5db;
      border-radius: 4px;
      font-size: 1rem;
      color: #333333;
      margin-bottom: 1.25rem;
      transition: border-color 0.2s;
    }

    .form-input:focus,
    .form-textarea:focus {
      outline: none;
      border-color: #3b82f6;
      box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.2);
    }

    .form-button {
      display: inline-block;
      background-color: #3b82f6;
      color: #ffffff;
      font-size: 1rem;
      font-weight: 600;
      padding: 0.75rem 1.5rem;
      border-radius: 4px;
      cursor: pointer;
      transition: background-color 0.2s;
      text-align: center;
    }

    .form-button:hover {
      background-color: #2563eb;
    }
  </style>
</head>

<body>

  <div class="wrapper">
    <!-- Sidebar -->
    <?php if ($_SESSION['user']['role'] == 'admin') { ?>
      <div class="sidebar" data-background-color="dark">

        <div class="sidebar-wrapper scrollbar scrollbar-inner">
          <div class="sidebar-content">
            <ul class="nav nav-secondary">
              <li class="nav-item active">

                <a href="index.php">
                  <i class="fas fa-home"></i>
                  <p>Dashboard</p>
                </a>
              </li>
              <li class="nav-section">
                <span class="sidebar-mini-icon">
                  <i class="fa fa-ellipsis-h"></i>
                </span>
              </li>
              <li class="nav-item"></li>

              <!--form start
              <li class="nav-item">
                <a data-bs-toggle="collapse" href="#forms">
                  <i class="fas fa-pen-square"></i>
                  <p>Forms Tukang</p>
                  <span class="caret"></span>
                </a>
                <div class="collapse" id="forms">
                  <ul class="nav nav-collapse">
                    <li>
                      <a href="laporanharian.php">
                        <span class="sub-item">Input Tukang Harian</span>
                      </a>
                      <a href="tukangharian.php">
                        <span class="sub-item">Input Pekerjaan Harian </span>
                      </a>
                    </li>
                  </ul>
                </div>
              </li>
              form end-->

              <!--tabel start
              <li class="nav-item">
                <a data-bs-toggle="collapse" href="#tables">
                  <i class="fas fa-table"></i>
                  <p>Tabel Tukang</p>
                  <span class="caret"></span>
                </a>
                <div class="collapse" id="tables">
                  <ul class="nav nav-collapse">
                    <li>
                      <a href="tabellaporan.php">
                        <span class="sub-item">Laporan Tukang Harian</span>
                      </a>
                    </li>
                    <li>
                      <a href="tabeltukang.php">
                        <span class="sub-item">Laporan Pekerjaan Harian </span>
                      </a>
                    </li>
                  </ul>
                </div>
              </li>
              form end-->

              <li class="nav-item">
                <a data-bs-toggle="collapse" href="#stok">
                  <i class="fas fa-pen-square"></i>
                  <p>Forms Stok Garden</p>
                  <span class="caret"></span>
                </a>
                <div class="collapse" id="stok">
                  <ul class="nav nav-collapse">
                    <li>
                      <a href="create.php">
                        <span class="sub-item">Input Barang Datang Garden</span>
                      </a>
                      <a href="stok_keluar.php">
                        <span class="sub-item">Input Barang Keluar Garden</span>
                      </a>
                    </li>
                  </ul>
                </div>
              </li>
              <!--tabel end-->
              <!--tabel stok start-->
              <li class="nav-item">
                <a data-bs-toggle="collapse" href="#tables_stok">
                  <i class="fas fa-table"></i>
                  <p>Tabel Stok Barang Garden</p>
                  <span class="caret"></span>
                </a>
                <div class="collapse" id="tables_stok">
                  <ul class="nav nav-collapse">
                    <li>
                      <a href="stok_masuk.php">
                        <span class="sub-item">Laporan Stok Masuk Garden</span>
                      </a>
                    </li>
                    <li>
                      <a href="stok_digunakan.php">
                        <span class="sub-item">Laporan Stok Keluar Garden</span>
                      </a>
                    </li>
                    <li>
                      <a href="stok_akhir.php">
                        <span class="sub-item">Laporan Stok Akhir Garden</span>
                      </a>
                    </li>
                  </ul>
                </div>
              </li>

            </ul>
          </div>
        </div>
      </div>
    <?php } ?>
    <!-- End Sidebar -->

    <div class="main-panel">
      <div class="main-header">
        <div class="main-header-logo">
          <!-- Logo Header -->
          <div class="logo-header" data-background-color="dark">
            <div class="nav-toggle">
              <button class="btn btn-toggle toggle-sidebar">
                <i class="gg-menu-right"></i>
              </button>
              <button class="btn btn-toggle sidenav-toggler">
                <i class="gg-menu-left"></i>
              </button>
            </div>
            <button class="topbar-toggler more">
              <i class="gg-more-vertical-alt"></i>
            </button>
          </div>
          <!-- End Logo Header -->
        </div>
        <!-- Navbar Header -->
        <nav
          class="navbar navbar-header navbar-header-transparent navbar-expand-lg border-bottom">
          <div class="container-fluid">
            <nav
              class="navbar navbar-header-left navbar-expand-lg navbar-form nav-search p-0 d-none d-lg-flex">
              <div class="input-group align-items-center">
                <!-- Text Placeholder for Logo -->
                <input
                  type="text"
                  placeholder="PD. Taman Satwa Kebun Binatang Surabaya"
                  class="form-control"
                  readonly
                  style="cursor: default;" />
              </div>
            </nav>

            <ul class="navbar-nav topbar-nav ms-md-auto align-items-center">
              <li
                class="nav-item topbar-icon dropdown hidden-caret d-flex d-lg-none">
                <a
                  class="nav-link dropdown-toggle"
                  data-bs-toggle="dropdown"
                  href="#"
                  role="button"
                  aria-expanded="false"
                  aria-haspopup="true">
                </a>
                <ul>
                  <!-- Text Placeholder for Logo -->
                  <input
                    type="text"
                    placeholder="PDTS Kebun Binatang Surabaya"
                    class="form-control"
                    readonly
                    style="cursor: default;" />
                </ul>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="logout.php"><i class="fa fa-sign-out"></i><span class="fw-bold"> Logout</span></a>
              </li>
              <li class="nav-item topbar-user dropdown hidden-caret">
                <a
                  class="dropdown-toggle profile-pic"
                  data-bs-toggle="dropdown"
                  href="#"
                  aria-expanded="false">
                  <div class="avatar-sm">
                    <img
                      src="assets/img/bapak.png"
                      alt="..."
                      class="avatar-img rounded-circle" />
                  </div>
                  <span class="profile-username">
                    <span class="op-7">Hi,</span>
                    <span class="fw-bold">Kalian</span>
                  </span>
                </a>
              </li>
            </ul>
          </div>
        </nav>
      </div>

      <!-- End Navbar -->