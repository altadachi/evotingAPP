<div class="welcome">
   <h2>Selamat Datang di E - Voting</h2>
   <p style="font-size:18px;">Anda login sebagai <strong><?php echo $_SESSION['user']; ?></strong> </p>
</div>

<?php
require('../include/connection.php');

//ambil total data kandidat
$kandidat = mysqli_query($con, "SELECT * From t_kandidat");
$jum_kand = mysqli_num_rows($kandidat);

//ambil total data user
$user = mysqli_query($con, "SELECT * From t_user");
$jum_user = mysqli_num_rows($user);

//ambil total data user
$pemilih = mysqli_query($con, "SELECT * From t_pemilih");
$jum_pemilih = mysqli_num_rows($pemilih);

//ambil total data kelas
$kelas = mysqli_query($con, "SELECT * From t_kelas");
$jum_kelas = mysqli_num_rows($kelas);


?>
<div class="row">
   <div class="col-lg-3 col-6">
      <!-- small box -->
      <div class="small-box" style="background-color: limegreen; border-radius: 15px;box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19);">


         <div class="inner">
            <h3><?php echo $jum_kand; ?></h3>

            <p>Jumlah Kandidat</p>
         </div>
         <div class="icon">
            <i class="ion ion-ribbon-a"></i>
         </div>

      </div>
   </div>
   <!-- ./col -->
   <div class="col-lg-3 col-6">
      <!-- small box -->
      <div class="small-box" style="background-color: orange; border-radius: 15px;box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19);">
         <div class="inner">
            <h3><?php echo $jum_pemilih; ?></h3>

            <p>Jumlah Suara</p>
         </div>
         <div class="icon">
            <i class="ion ion-social-rss-outline"></i>
         </div>

      </div>
   </div>
   <!-- ./col -->
   <div class="col-lg-3 col-6">
      <!-- small box -->
      <div class="small-box" style="background-color: dodgerblue; border-radius: 15px;box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19);">
         <div class="inner">
            <h3><?php echo $jum_user; ?></h3>

            <p>Jumlah Pemilih</p>
         </div>
         <div class="icon">
            <i class="ion ion-person-add"></i>
         </div>

      </div>
   </div>
   <!-- ./col -->
   <div class="col-lg-3 col-6">
      <!-- small box -->
      <div class="small-box" style="background-color: tomato; border-radius: 15px; box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19);">
         <div class="inner">
            <h3><?php echo $jum_kelas; ?></h3>

            <p>Kelas yang terdaftar</p>
         </div>
         <div class="icon">
            <i class="ion ion-calendar"></i>
         </div>

      </div>
   </div>
   <!-- ./col -->
</div>
<br>
<div class="row">
   <div class="col-lg-4 col-6">
      <div class="panel panel-primary" style=" box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19);">
         <div class="panel-heading">Daftar Kandidat</div>
         <div class="panel-body">

            <form method="GET">

               <label>Piliha Tahun</label>
               <!-- <input type="text" name="periode"> -->
               <div class="form-group row">
                  <div class="col-xs-3">

                     <select id="periode" class="form-control" name="periode">
                        <option value="">-- Pilih Periode--</option>
                        <?php
                        for ($i = 21; $i < 40; $i++) {
                           $k = $i + 1;
                           echo '<option value="20' . $i . '/20' . $k . '"> 20' . $i . ' / 20' . $k . '</option>';
                        }
                        ?>
                     </select>
                  </div>

                  <div class="col-xs-3">
                     <select id="periode" class="form-control" name="kategori">
                        <option value="">-- Pilih Kategori--</option>
                        <option value="Calon Dosen Terbaik">Calon Dosen Terbaik</option>
                        <option value="Calon Ketua BEM">Calon Ketua BEM</option>
                     </select>
                     <!-- <input type="submit" value="Filter"> -->
                  </div>
                  <div class="input-group-btn">
                     <button class="btn btn-default" type="submit"><i class="glyphicon glyphicon-search"></i></button>
                  </div>
               </div>
            </form>

            <br />
            <div class="table-responsive">
               <table class="table table-striped table-condensed table-bordered table-hover">
                  <thead>
                     <tr>
                        <th style="text-align:left;">No</th>
                        <th style="text-align:center;">Foto</th>
                        <th style="text-align:left;">Nama Calon</th>
                        <th style="text-align:left;">Kategori</th>
                        <!-- <th style="text-align:center;">Perolehan Suara</th> -->
                        <th style="text-align:left">Periode</th>

                     </tr>
                  </thead>
                  <tbody>
                     <?php

                     $tgl = $_GET['periode'];
                     $ktgr = $_GET['kategori'];

                     $where = array();
                     if ($tgl) $where[] = "periode = '" . $tgl . "'";
                     if ($ktgr) $where[] = "kategori = '" . $ktgr . "'";

                     $where_clause = "";
                     if (!empty($where)) $where_clause = " where " . implode(' and ', $where);

                     $sql_filter = "SELECT * FROM t_kandidat $where_clause ";

                     // echo $sql_filter; die();
                     $sql = mysqli_query($con, $sql_filter);

                     if (mysqli_num_rows($sql) > 0) {

                        $no = 1;
                        while ($data = mysqli_fetch_array($sql)) {
                     ?>
                           <tr>
                              <td style="text-align:left;vertical-align:middle;">
                                 <?php echo $no++; ?>
                              </td>
                              <td align="center" style="width: 100px;">
                                 <img src="../assets/img/kandidat/<?php echo $data['foto']; ?>" style="width:70%">

                              </td>
                              <td style="padding-left:25px;vertical-align:middle;">
                                 <?php echo $data['nama_calon']; ?>
                              </td>
                              <td style="text-align:left;vertical-align:middle;">
                                 <?php echo $data['kategori']; ?>
                              </td>
                              <!-- <td style="text-align:center;vertical-align:middle;">
                                 <?php echo $data['suara']; ?>
                              </td> -->
                              <td style="text-align:left;vertical-align:middle;">
                                 <?php echo $data['periode']; ?>
                              </td>


                           </tr>
                     <?php
                        }
                     } else {

                        echo "<tr>
                              <td colspan='5' style='text-align:center;'><h4>Belum ada data</h4></td>
                        </tr>";
                     }
                     ?>
                  </tbody>
               </table>
            </div>

         </div>
      </div>

   </div>



   <div class="col-lg-4 col-12">
      <div class="panel panel-warning" style=" box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19);">
         <div class="panel-heading"> Grafik Perolehan</div>
         <div class="panel-body">

            <canvas id="myChart" style="width:100%;max-width:600px"></canvas>

            <script>
               // var xValues = ["Italy", "France", "Spain", "USA", "Argentina"];
               // var yValues = [55, 49, 44, 24, 15];
               var barColors = ["red", "green", "blue", "orange", "brown"];

               <?php
               $tgl = $_GET['periode'];
               $ktgr = $_GET['kategori'];

               $where = array();
               if ($tgl) $where[] = "periode = '" . $tgl . "'";
               if ($ktgr) $where[] = "kategori = '" . $ktgr . "'";

               $where_clause = "";
               if (!empty($where)) $where_clause = " where " . implode(' and ', $where);

               $sql_filter = "SELECT * FROM t_kandidat $where_clause ";

               // echo $sql_filter; die();
               $sql = mysqli_query($con, $sql_filter);

               // $tgl = $_GET['kategori'];
               // $sql = mysqli_query($con, "SELECT * FROM t_kandidat WHERE kategori ='$tgl' ");

               if (mysqli_num_rows($sql) > 0) {
                  $xValues = array();
                  $yValues = array();
                  $i = 1;
                  while ($data = mysqli_fetch_array($sql)) {
                     $xValues[] = $data['nama_calon'];
                     $yValues[] = $data['suara'];
                  }
               }

               ?>

               var xValues = <?php echo json_encode($xValues); ?>;
               var yValues = <?php echo json_encode($yValues); ?>;

               new Chart("myChart", {
                  type: "bar",
                  data: {
                     labels: xValues,
                     datasets: [{
                        backgroundColor: barColors,
                        data: yValues
                     }]
                  },
                  options: {
                     responsif: true,

                     scales: {
                        yAxes: [{
                           ticks: {
                              beginAtZero: true,
                              min: 0
                           }

                        }],
                        beginAtZero: true
                     },
                     legend: {
                        display: false



                     },
                     title: {
                        display: true,
                        text: "Perolahan Suara <?php echo $ktgr; ?> "
                     }
                  }
               });
            </script>
         </div>
      </div>

   </div>

   <div class="col-lg-4 col-12">
      <div class="panel panel-info" style=" box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19);">
         <div class="panel-heading">Grafik Pie</div>
         <div class="panel-body">

            <canvas id="myChartPie" style="width:100%;max-width:600px"></canvas>

            <script>
                <?php
               $tgl = $_GET['periode'];
               $ktgr = $_GET['kategori'];

               $where = array();
               if ($tgl) $where[] = "periode = '" . $tgl . "'";
               if ($ktgr) $where[] = "kategori = '" . $ktgr . "'";

               $where_clause = "";
               if (!empty($where)) $where_clause = " where " . implode(' and ', $where);

               $sql_filter = "SELECT * FROM t_kandidat $where_clause ";

               // echo $sql_filter; die();
               $sql = mysqli_query($con, $sql_filter);

               // $tgl = $_GET['kategori'];
               // $sql = mysqli_query($con, "SELECT * FROM t_kandidat WHERE kategori ='$tgl' ");

               if (mysqli_num_rows($sql) > 0) {
                  $xValues = array();
                  $yValues = array();
                  $i = 1;
                  while ($data = mysqli_fetch_array($sql)) {
                     $xValues[] = $data['nama_calon'];
                     $yValues[] = $data['suara'];
                  }
               }

               ?>

               var xValues = <?php echo json_encode($xValues); ?>;
               var yValues = <?php echo json_encode($yValues); ?>;

               new Chart("myChartPie", {
                  type: "pie",
                  data: {
                     labels: xValues,
                     datasets: [{
                        backgroundColor: barColors,
                        data: yValues
                     }]
                  },
                  options: {
                     title: {
                        display: true,
                        text: "Perolahan Suara <?php echo $ktgr; ?>"
                     }
                  }
               });
            </script>

         </div>
      </div>
   </div>

   <div class="col-lg-4 col-6">
      <div class="panel panel-danger" style=" box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19);">
         <div class="panel-heading">Tabel Pemilih</div>
         <div class="panel-body">
            <div class="table-responsive">

               <table class="table table-striped table-condensed table-bordered table-hover">
                  <thead>
                     <tr>
                        <th style="text-align:left;">#</th>
                        <th style="text-align:left;">Nim Pemilih</th>
                        <th style="text-align:left">Periode Pemilihan</th>

                     </tr>
                  </thead>
                  <tbody>
                     <?php


                     if (isset($_GET['hlm'])) {
                        $hlm = $_GET['hlm'];
                        $no  = (5 * $hlm) - 4;
                     } else {
                        $hlm = 1;
                        $no  = 1;
                     }
                     $start  = ($hlm - 1) * 5;

                     $sql = mysqli_query($con, "SELECT * FROM t_pemilih  LIMIT $start,10");

                     if (mysqli_num_rows($sql) > 0) {

                        $i = 1;
                        while ($data = mysqli_fetch_array($sql)) {
                     ?>
                           <tr>
                              <td style="text-align:left;vertical-align:middle;">
                                 <?php echo $no++; ?>
                              </td>
                              <td style="padding-left:25px;vertical-align:middle;">
                                 <?php echo $data['nim']; ?>
                              </td>
                              <td style="text-align:left;vertical-align:middle;">
                                 <?php echo $data['periode']; ?>
                              </td>


                           </tr>
                     <?php
                        }
                     } else {

                        echo "<tr>
                              <td colspan='5' style='text-align:center;'><h4>Belum ada data</h4></td>
                        </tr>";
                     }
                     ?>
                  </tbody>
               </table>
            </div>
         </div>
      </div>

   </div>

   <div class="col-lg-4 col-6">
      <div class="panel panel-success" style=" box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19);">
         <div class="panel-heading">Daftar Kelas</div>
         <div class="panel-body">
            <div class="table-responsive">
            <table class="table table-striped">
         <thead>
            <tr>
               <th width="80px" style="text-align:center;">#</th>
               <th style="text-align:center;">Nama Kelas</th>
               <th width="150px" style="text-align:center;">Jumlah Mahasiswa</th>
        
            </tr>
         </thead>
         <tbody>
            <?php
           
            $sql = mysqli_query($con, "SELECT a.*, (SELECT COUNT(id_kelas) FROM t_user WHERE id_kelas = a.id_kelas) AS jumlah FROM t_kelas a ORDER BY a.id_kelas ASC");

            if (mysqli_num_rows($sql) > 0) {

               while ($data = mysqli_fetch_array($sql)) {
            ?>
                  <tr>
                     <td style="text-align:center; vertical-align:middle">
                        <?php echo $data['id_kelas']; ?>
                     </td>
                     <td style="text-align:center; vertical-align:middle">
                        <?php echo $data['nama_kelas']; ?>
                     </td>
                     <td style="text-align:center; vertical-align:middle">
                        <?php echo $data['jumlah']; ?> Mahasiswa
                     </td>
                  
                  </tr>
            <?php
               }
            } else {

               echo "<tr>
                        <td colspan='4' style='text-align:center;'><h4>Belum ada data</h4></td>
                     </tr>";
            }
            ?>
         </tbody>
      </table>
            </div>
         </div>
      </div>
   </div>



</div>