<?php include('header.php'); ?>
<?php include('koneksi.php'); ?>

</br>

<div class="container">

    <div class="row">

        <div class="col-lg-12">
            <h1 class="card-title text-center justify-center gap-4" style="color: black;">Data Laporan Pekerjaan Harian</h1>
        </div>
        <!-- /.col-lg-12 -->
    </div>



    <!-- /.row -->
    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-default">

                <!-- /.panel-heading -->
                <div class="row">
                    <div class="col-lg-12">
                        <div class="panel panel-default">

                            <div class="panel-body">
                                <div class="table-responsive">
                                    <table id="basic-datatables" class="display table table-striped table-hover">
                                        <thead>
                                            <tr>
                                                <th>No.</th>
                                                <th>Pekerjaan</th>
                                                <th>Lokasi</th>
                                                <th>Jenis Pekerjaan</th>
                                                <th>Tanggal</th>
                                                <th>Hari Ke</th>
                                                <th>Waktu Pelaksanaan</th>
                                                <th>Sisa</th>
                                                <th>Jum. Tukang</th>
                                                <th>Nama Tukang</th>
                                                <th>Jum. Pembantu</th>
                                                <th>Nama Pembantu</th>
                                                <th>Kendala</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <!-- Loop through your data and generate rows -->
                                        <?php

                                        $sql = mysqli_query($koneksi, "SELECT * FROM laporan_harian ORDER BY id ASC");
                                        $no = 1;
                                        while ($data = mysqli_fetch_array($sql)) {
                                            $hariKerja_format = date("d-m-Y", strtotime($data['tanggal']));
                                        ?>
                                            <tbody>
                                                <tr>
                                                    <td style='text-align: center;'><?php echo $no++; ?></td>
                                                    <td style='text-align: center;'><?php echo $data['pekerjaan']; ?></td>
                                                    <td style='text-align: center;'><?php echo $data['lokasi']; ?></td>
                                                    <td style='text-align: center;'><?php echo $data['jenis_pekerjaan']; ?></td>
                                                    <td style='text-align: center;'><?php echo $hariKerja_format; ?></td>
                                                    <td style='text-align: center;'><?php echo $data['hari_ke']; ?></td>
                                                    <td style='text-align: center;'><?php echo $data['waktu_pelaksanaan']; ?></td>
                                                    <td style='text-align: center;'><?php echo $data['sisa_waktu']; ?></td>
                                                    <td style='text-align: center;'><?php echo $data['jumlah_tukang']; ?></td>
                                                    <td style='text-align: center;'><?php echo $data['nama_tukang']; ?></td>
                                                    <td style='text-align: center;'><?php echo $data['jumlah_pembantu_tukang']; ?></td>
                                                    <td style='text-align: center;'><?php echo $data['nama_pembantu_tukang']; ?></td>
                                                    <td style='text-align: center;'><?php echo $data['kendala_lapangan']; ?></td>
                                                    <td>
                                                        <a class='btn btn-warning btn-sm' href='edit_laporan_harian.php?id=<?php echo $data['id']; ?>'>EDIT</a>
                                                        <a class='btn btn-danger btn-sm' href='hapus_laporan.php?id=<?php echo $data['id']; ?>' onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">HAPUS</a>
                                                    </td>
                                                </tr>
                                            <?php
                                        }
                                            ?>
                                            </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
    <div class="d-flex justify-content-start mb-3 ms-3">
        <a class="btn btn-success btn-xl" href="excel_cetak_laporan.php">
            <i class="fas fa-file-excel"></i> Export Excel
        </a>
    </div>
</div>


<?php include('footer.php'); ?>