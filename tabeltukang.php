<?php include('header.php'); ?>
<?php include('koneksi.php'); ?>
</br>
<div class="container">

    <div class="row">
        <div class="col-lg-12">
            <h1 class="card-title text-center justify-center gap-4" style="color: black;">Data Pekerjaan Tukang</h1>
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
                                                <th>Nama Tukang</th>
                                                <th>Status Tukang</th>
                                                <th>Asal Tukang</th>
                                                <th>Hari Kerja</th>
                                                <th>Awal Bekerja</th>
                                                <th>Selesai Bekerja</th>
                                                <th>Pekerjaan</th>
                                                <th>Material</th>
                                                <th>Kendala Lapangan</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <!-- Loop through your data and generate rows -->
                                        <?php

                                        $sql = mysqli_query($koneksi, "SELECT * FROM tukang ORDER BY awalBekerja ASC");
                                        $no = 1;
                                        while ($data = mysqli_fetch_array($sql)) {
                                            $hariKerja_format = date("d-m-Y", strtotime($data['hariKerja']));
                                        ?>
                                            <tbody>
                                                <tr>
                                                    <td style='text-align: center;'><?php echo $no++; ?></td>
                                                    <td style='text-align: center;'><?php echo $data['namaTukang']; ?></td>
                                                    <td style='text-align: center;'><?php echo $data['statusTukang']; ?></td>
                                                    <td style='text-align: center;'><?php echo $data['asalTukang']; ?></td>
                                                    <td style='text-align: center;'><?php echo $hariKerja_format; ?></td>
                                                    <td style='text-align: center;'><?php echo $data['awalBekerja']; ?></td>
                                                    <td style='text-align: center;'><?php echo $data['selesaiBekerja']; ?></td>
                                                    <td style='text-align: center;'><?php echo $data['pekerjaan']; ?></td>
                                                    <td style='text-align: center;'><?php echo $data['material']; ?></td>
                                                    <td style='text-align: center;'><?php echo $data['kendalaLapangan']; ?></td>
                                                    <td>
                                                        <a class='btn btn-warning btn-sm' href='edittukangharian.php?id=<?php echo $data['id']; ?>'>EDIT</a>
                                                        <a class='btn btn-danger btn-sm' href='hapus_tukang.php?id=<?php echo $data['id']; ?>' onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">HAPUS</a>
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
        <a class="btn btn-success btn-xl" href="excel_cetak_tukang.php">
            <i class="fas fa-file-excel"></i> Export Excel
        </a>
    </div>
</div>


<?php include('footer.php'); ?>