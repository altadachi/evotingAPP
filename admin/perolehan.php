<!-- <div class="text-right"><button id="save-img" class="btn btn-success">Simpan Grafik</button></div>
<div style="font-size:18px;">
   <canvas id="canvas"></canvas>
</div> -->

<div class="view_pilih">
   <div class="row">
      <div class="col-md-9 col-sm-9">
         <h3>Rekap Perolehan Kandidat</h3>
      </div>
      <!-- <div class="col-md-3 col-sm-3" style="padding-top:10px;">
      <a class="btn btn-primary" href="?page=user&action=tambah">Tambah Mahasiswa</a>
   </div> -->
      <div style="clear:both"></div>
      <hr />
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
               require('../include/connection.php');

               if (isset($_GET['hlm'])) {
                  $hlm = $_GET['hlm'];
                  $no  = (5 * $hlm) - 4;
               } else {
                  $hlm = 1;
                  $no  = 1;
               }
               $start  = ($hlm - 1) * 5;

               $sql = mysqli_query($con, "SELECT * FROM t_kandidat  LIMIT $start,10");

               if (mysqli_num_rows($sql) > 0) {

                  $i = 1;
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
               <a href="?page=user&hlm=<?php echo $i; ?>">
                  <?php echo $i; ?>
               </a>
            </li>
         <?php
         } // end for

         if ($hlm < $total) { //start if $hlm < $total
            $next = $hlm + 1;
         ?>
            <li class="waves-effect">
               <a href="?page=user&hlm=<?php echo $next; ?>">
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

<div>
<div style="width: 800px;margin: 0px auto;">
		<canvas id="myChart"></canvas>
	</div>

   <script>
	var ctx = document.getElementById("myChart").getContext('2d');
	var myChart = new Chart(ctx, {
		type: 'bar',
		data: {
			labels: [
            <?php 
               $data = mysqli_query($con,"select * from mahasiswa");
               while ($data = mysqli_fetch_array($sql)){  
               ?>
"<?php echo $data['nama_calon']; ?>"
<?php
               }

?>
         ],
			datasets: [{
				label: '',
				data: [
				<?php 
				$jumlah_teknik = mysqli_query($koneksi,"select * from mahasiswa where fakultas='teknik'");
				echo mysqli_num_rows($jumlah_teknik);
				?>, 
				<?php 
				$jumlah_ekonomi = mysqli_query($koneksi,"select * from mahasiswa where fakultas='ekonomi'");
				echo mysqli_num_rows($jumlah_ekonomi);
				?>, 
				<?php 
				$jumlah_fisip = mysqli_query($koneksi,"select * from mahasiswa where fakultas='fisip'");
				echo mysqli_num_rows($jumlah_fisip);
				?>, 
				<?php 
				$jumlah_pertanian = mysqli_query($koneksi,"select * from mahasiswa where fakultas='pertanian'");
				echo mysqli_num_rows($jumlah_pertanian);
				?>
				],
				backgroundColor: [
				'rgba(255, 99, 132, 0.2)',
				'rgba(54, 162, 235, 0.2)',
				'rgba(255, 206, 86, 0.2)',
				'rgba(75, 192, 192, 0.2)'
				],
				borderColor: [
				'rgba(255,99,132,1)',
				'rgba(54, 162, 235, 1)',
				'rgba(255, 206, 86, 1)',
				'rgba(75, 192, 192, 1)'
				],
				borderWidth: 1
			}]
		},
		options: {
			scales: {
				yAxes: [{
					ticks: {
						beginAtZero:true
					}
				}]
			}
		}
	});
</script>
</div>

