<div class="perolehan">
   <div class="container-fluid">
      <div class="row">
         <div class="col-sm-6">

            <h3>Rekap Perolehan Kandidat</h3>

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

            <div class="A4" id="print_all">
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
                        if (!empty($_POST['periode']) && !empty($_POST['periode'])) {
                           echo '<script>
                           window.location.href = "dashboard.php?page=perolehan&periode=' . $_POST['periode'] . '&kategori=' . $_POST['kategori'] . '"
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


         <div class="col-sm-6">


            <canvas id="myChart" style="width:100%; max-width:800px;"></canvas>
            <script>
               var barColors = [
                  'rgba(255, 0, 0, 0.2)',
                  'rgba(0, 0, 255, 0.2)',
                  'rgba(60, 179, 113, 0.2)',
                  'rgba(238, 130, 238, 0.2)',
                  'rgba(255, 165, 0, 0.2)',
                  'rgba(106, 90, 205, 0.2)',
                  'rgba(255, 99, 132, 0.2)',
                  'rgba(255, 99, 132, 0.2)',
                  'rgba(255, 159, 64, 0.2)',
                  'rgba(255, 205, 86, 0.2)',
                  'rgba(75, 192, 192, 0.2)',
                  'rgba(54, 162, 235, 0.2)',
                  'rgba(153, 102, 255, 0.2)',
                  'rgba(201, 203, 207, 0.2)',
                  'rgba(128,0,0, 0.2)',
                  'rgba(139,0,0, 0.2)',
                  'rgba(165,42,42, 0.2)',
                  'rgba(178,34,34, 0.2)',
                  'rgba(220,20,60, 0.2)',
                  'rgba(255,0,0, 0.2)',
                  'rgba(255,99,71, 0.2)',
                  'rgba(255,127,80, 0.2)',
                  'rgba(205,92,92, 0.2)',
                  'rgba(240,128,128, 0.2)',
                  'rgba(233,150,122, 0.2)',
                  'rgba(250,128,114, 0.2)',
                  'rgba(255,160,122, 0.2)',
                  'rgba(255,69,0, 0.2)',
                  'rgba(255,140,0, 0.2)',
                  'rgba(255,165,0, 0.2)',
                  'rgba(255,215,0, 0.2)',
                  'rgba(184,134,11, 0.2)',
                  'rgba(218,165,32, 0.2)',
                  'rgba(238,232,170, 0.2)',
                  'rgba(189,183,107, 0.2)',
                  'rgba(240,230,140, 0.2)',
                  'rgba(128,128,0, 0.2)',
                  'rgba(255,255,0, 0.2)',
                  'rgba(154,205,50, 0.2)',
                  'rgba(85,107,47, 0.2)',
                  'rgba(107,142,35, 0.2)',
                  'rgba(124,252,0, 0.2)',
                  'rgba(127,255,0, 0.2)',
                  'rgba(173,255,47, 0.2)',
                  'rgba(0,100,0, 0.2)',
                  'rgba(0,128,0, 0.2)',
                  'rgba(34,139,34, 0.2)',
                  'rgba(0,255,0, 0.2)',
                  'rgba(50,205,50, 0.2)',
                  'rgba(144,238,144, 0.2)',
                  'rgba(152,251,152, 0.2)',
                  'rgba(143,188,143, 0.2)',
                  'rgba(0,250,154, 0.2)',
                  'rgba(0,255,127, 0.2)',
                  'rgba(46,139,87, 0.2)',
                  'rgba(102,205,170, 0.2)',
                  'rgba(60,179,113, 0.2)',
                  'rgba(32,178,170, 0.2)',
                  'rgba(47,79,79, 0.2)',
                  'rgba(0,128,128, 0.2)',
                  'rgba(0,139,139, 0.2)',
                  'rgba(0,255,255, 0.2)',
                  'rgba(0,255,255, 0.2)',
                  'rgba(224,255,255, 0.2)',
                  'rgba(0,206,209, 0.2)',
                  'rgba(64,224,208, 0.2)',
                  'rgba(72,209,204, 0.2)',
                  'rgba(175,238,238, 0.2)',
                  'rgba(127,255,212, 0.2)',
                  'rgba(176,224,230, 0.2)',
                  'rgba(95,158,160, 0.2)',
                  'rgba(70,130,180, 0.2)',
                  'rgba(100,149,237, 0.2)',
                  'rgba(0,191,255, 0.2)',
                  'rgba(30,144,255, 0.2)',
                  'rgba(173,216,230, 0.2)',
                  'rgba(135,206,235, 0.2)',
                  'rgba(135,206,250, 0.2)',
                  'rgba(25,25,112, 0.2)',
                  'rgba(0,0,128, 0.2)',
                  'rgba(0,0,139, 0.2)',
                  'rgba(0,0,205, 0.2)',
                  'rgba(0,0,255, 0.2)',
                  'rgba(65,105,225, 0.2)',
                  'rgba(138,43,226, 0.2)',
                  'rgba(75,0,130, 0.2)',
                  'rgba(72,61,139, 0.2)',
                  'rgba(106,90,205, 0.2)',
                  'rgba(123,104,238, 0.2)',
                  'rgba(147,112,219, 0.2)',
                  'rgba(139,0,139, 0.2)',
                  'rgba(148,0,211, 0.2)',
                  'rgba(153,50,204, 0.2)',
                  'rgba(186,85,211, 0.2)',
                  'rgba(128,0,128, 0.2)',
                  'rgba(216,191,216, 0.2)',
                  'rgba(221,160,221, 0.2)',
                  'rgba(238,130,238, 0.2)',
                  'rgba(255,0,255, 0.2)',
                  'rgba(218,112,214, 0.2)',
                  'rgba(199,21,133, 0.2)',
                  'rgba(219,112,147, 0.2)',
                  'rgba(255,20,147, 0.2)',
                  'rgba(255,105,180, 0.2)',
                  'rgba(255,182,193, 0.2)',

               ];

               var borderColor = [
                  'rgb(255, 0, 0)',
                  'rgb(0, 0, 255)',
                  'rgb(60, 179, 113)',
                  'rgb(238, 130, 238)',
                  'rgb(255, 165, 0)',
                  'rgb(106, 90, 205)',
                  'rgb(255, 99, 132)',
                  'rgb(255, 99, 132)',
                  'rgb(255, 159, 64)',
                  'rgb(255, 205, 86)',
                  'rgb(75, 192, 192)',
                  'rgb(54, 162, 235)',
                  'rgb(153, 102, 255)',
                  'rgb(201, 203, 207)',
                  'rgb(128,0,0)',
                  'rgb(139,0,0)',
                  'rgb(165,42,42)',
                  'rgb(178,34,34)',
                  'rgb(220,20,60)',
                  'rgb(255,0,0)',
                  'rgb(255,99,71)',
                  'rgb(255,127,80)',
                  'rgb(205,92,92)',
                  'rgb(240,128,128)',
                  'rgb(233,150,122)',
                  'rgb(250,128,114)',
                  'rgb(255,160,122)',
                  'rgb(255,69,0)',
                  'rgb(255,140,0)',
                  'rgb(255,165,0)',
                  'rgb(255,215,0)',
                  'rgb(184,134,11)',
                  'rgb(218,165,32)',
                  'rgb(238,232,170)',
                  'rgb(189,183,107)',
                  'rgb(240,230,140)',
                  'rgb(128,128,0)',
                  'rgb(255,255,0)',
                  'rgb(154,205,50)',
                  'rgb(85,107,47)',
                  'rgb(107,142,35)',
                  'rgb(124,252,0)',
                  'rgb(127,255,0)',
                  'rgb(173,255,47)',
                  'rgb(0,100,0)',
                  'rgb(0,128,0)',
                  'rgb(34,139,34)',
                  'rgb(0,255,0)',
                  'rgb(50,205,50)',
                  'rgb(144,238,144)',
                  'rgb(152,251,152)',
                  'rgb(143,188,143)',
                  'rgb(0,250,154)',
                  'rgb(0,255,127)',
                  'rgb(46,139,87)',
                  'rgb(102,205,170)',
                  'rgb(60,179,113)',
                  'rgb(32,178,170)',
                  'rgb(47,79,79)',
                  'rgb(0,128,128)',
                  'rgb(0,139,139)',
                  'rgb(0,255,255)',
                  'rgb(0,255,255)',
                  'rgb(224,255,255)',
                  'rgb(0,206,209)',
                  'rgb(64,224,208)',
                  'rgb(72,209,204)',
                  'rgb(175,238,238)',
                  'rgb(127,255,212)',
                  'rgb(176,224,230)',
                  'rgb(95,158,160)',
                  'rgb(70,130,180)',
                  'rgb(100,149,237)',
                  'rgb(0,191,255)',
                  'rgb(30,144,255)',
                  'rgb(173,216,230)',
                  'rgb(135,206,235)',
                  'rgb(135,206,250)',
                  'rgb(25,25,112)',
                  'rgb(0,0,128)',
                  'rgb(0,0,139)',
                  'rgb(0,0,205)',
                  'rgb(0,0,255)',
                  'rgb(65,105,225)',
                  'rgb(138,43,226)',
                  'rgb(75,0,130)',
                  'rgb(72,61,139)',
                  'rgb(106,90,205)',
                  'rgb(123,104,238)',
                  'rgb(147,112,219)',
                  'rgb(139,0,139)',
                  'rgb(148,0,211)',
                  'rgb(153,50,204)',
                  'rgb(186,85,211)',
                  'rgb(128,0,128)',
                  'rgb(216,191,216)',
                  'rgb(221,160,221)',
                  'rgb(238,130,238)',
                  'rgb(255,0,255)',
                  'rgb(218,112,214)',
                  'rgb(199,21,133)',
                  'rgb(219,112,147)',
                  'rgb(255,20,147)',
                  'rgb(255,105,180)',
                  'rgb(255,182,193)',

               ];

               <?php

               $sql = mysqli_query($con, "SELECT * FROM t_kandidat " . $where_clause . " ");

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
                  type: "polarArea",
                  data: {
                     labels: xValues,
                     datasets: [{
                        backgroundColor: barColors,
                        borderColor: borderColor,
                        borderWidth: 1,
                        data: yValues
                     }]
                  },
                  options: {
			legend:{ display:false },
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
</div>
