
   

<div class="perolehan">
   <div class="row">
      <div class="col-md-9 col-sm-9">
         <h3>Rekap Perolehan Kandidat</h3>
      </div>
      <?php
      require('../include/koneksi.php');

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


      // $get_periode ="";
      // $get_kategori = "";


      $get_periode = $_POST['periode'];
      $get_kategori = $_POST['kategori'];

      ?>
      <div style="clear:both"></div>
      <hr />

 
      <!-- <form method="POST" action="dashboard.php?page=perolehan&periode=2021%2F2022&kategori=Calon+Dosen+Terbaik">\ -->
      <form id="frm_perolehan" name="frm_perolehan" method="POST" action="?page=perolehan&periode=<?php echo $get_periode; ?>&kategori=<?php echo $get_kategori; ?>">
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

                        <button class="btn-get-started  align-items-center justify-content-center align-self-center" type="submit">Cari</button>
                    </div>
                </form>

      <div class="col-md-8 col-sm-12">
         <table class="table table-striped table-condensed table-bordered table-hover">
            <thead>
               <tr>
                  <th style="text-align:left;">#</th>
                  <th style="text-align:center;">Foto</th>
                  <th style="text-align:left;">Nama Calon</th>
                  <th style="text-align:left;">Kategori</th>
                  <th style="text-align:center;">Perolehan Suara</th>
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

                     if ($_POST['periode'] && $_POST['kategori']) {
                        if (!empty($_POST['periode']) && !empty($_POST['periode'])){
                           echo '<script>
                           window.location.href = "dashboard.php?page=perolehan&periode='.$_POST['periode'].'&kategori='.$_POST['kategori'].'"
                           </script>';

                        }
                     }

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
                              <td style="text-align:center;vertical-align:middle;">
                                 <?php echo $data['suara']; ?>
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
         <?php
         echo '<ul class="pagination">';
         if ($hlm > 1) { //start if
            $hlmn = $hlm - 1;
         ?>
            <li class="waves-effect">
               <a href="?page=user&hlm=<?php echo $hlmn; ?>">
                  <i class='fa fa-caret-left'></i> Prev
               </a>
            </li>
         <?php
         }      //end if $hlm > 1


         $hitung = mysqli_num_rows(mysqli_query($con, "SELECT * FROM t_user"));

         $total  = ceil($hitung / 5);
         for ($i = 1; $i <= $total; $i++) { //start for
         ?>
            <li <?php if ($hlm != $i) {
                     echo 'class="waves-effect"';
                  } else {
                     echo 'class="active"';
                  } ?>>
               <a href="?page=perolehan&hlm=<?php echo $i; ?>">
                  <?php echo $i; ?>
               </a>
            </li>
         <?php
         } // end for

         if ($hlm < $total) { //start if $hlm < $total
            $next = $hlm + 1;
         ?>
            <li class="waves-effect">
               <a href="?page=perolehan&hlm=<?php echo $next; ?>">
                  Next <i class='fa fa-caret-right'></i>
               </a>
            </li>
         <?php
         }   //end if $hlm < $total

         echo '</ul>';   //end pagination
         ?>
      </div>
   </div>
</div>


</div>

<div>
   <canvas id="myChart" style="width:100%;max-width:600px"></canvas>

   <script>
      // var xValues = ["Italy", "France", "Spain", "USA", "Argentina"];
      // var yValues = [55, 49, 44, 24, 15];
      var barColors = ["red", "green", "blue", "orange", "brown"];

      <?php


      // $where_clause = "";
      // if (!empty($where)) $where_clause = " where " . implode(' and ', $where);

      // if ($_POST['periode'] && $_POST['kategori']) {
      //    if (!empty($_POST['periode']) && !empty($_POST['periode'])){
      //       echo '<script>
      //       window.location.href = "dashboard.php?page=perolehan&periode='.$_POST['periode'].'&kategori='.$_POST['kategori'].'"
      //       </script>';

      //    }
      // }


      $sql = mysqli_query($con, "SELECT * FROM t_kandidat ".$where_clause." ");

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
               text: "Perolahan Suara calon dosen terbaik"
            }
         }
      });
   </script>

</div>


</div>

