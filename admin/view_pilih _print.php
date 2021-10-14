
<?php 
include ('../include/koneksi.php');

$kandidat = mysqli_query($con, "SELECT * From t_kandidat");
    $row_query = mysqli_fetch_array($kandidat);

?>

<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Cetak Pemilih</title>
   <link rel="stylesheet" href="../assets/css/paper.min.css">
   <style>
      @page {
         size: A4
      }
   </style>

   <style>
      table,
      td,
      th {
         border: 1px solid black;
      }

      table {
         width: 100%;
         border-collapse: collapse;
      }

      th {
         height: 40px;
      }

      th,
      td {
         padding: 5px;

      }
   </style>
       <style>
        .item1 {
            grid-area: myArea;
        }

        .grid-container {
            display: flex;
            grid-template-areas: 'myArea myArea ';


        }

        .grid-container>div {

            text-align: left;

        }
    </style>
</head>

<body class="A4">

            <section class="sheet padding-10mm">

            <div>
            <div class="grid-container">
                <div><img src="../assets/img/logo-penusa.png" style="width: 60px; height:60px; margin-top:20px;"></div>
                <div>
                    <h3>&nbsp; &nbsp; <strong style=" font-size: 30px;"> Evoting </strong> <br>
                        &nbsp; &nbsp; STMIK PELITA NUSANTARA
                    </h3>

                </div>

            </div>

        </div>
   <div class="view_pilih">
      <div class="row">
         <div style="clear:both"></div>
         <hr />
         <div class="col-md-10 col-sm-12">
         
            
         <h4 style="text-align: center;">DAFTAR PESERTA YANG SUDAH MEMBERIKAN HAK SUARANYA  <br> Periode : <?php echo $row_query['periode']; ?></h4>
            
               <table class="table table-striped table-condensed table-bordered table-hover">
                  <thead>
                     <tr>
                        <th>No</th>
                        <th>Nim Pemilih</th>
                        <th>Periode Pemilihan</th>

                     </tr>
                  </thead>
                  <tbody>
                     <?php
                     require('../include/koneksi.php');

                     if (isset($_GET['hlm'])) {
                        $hlm = $_GET['hlm'];
                        $no  = (5 * $hlm) - 4;
                     } else {
                        $hlm = 1;
                        $no  = 1;
                     }
                     $start  = ($hlm - 1) * 5;

                     $sql = mysqli_query($con, "SELECT * FROM t_pemilih  ");

                     if (mysqli_num_rows($sql) > 0) {

                        $i = 1;
                        while ($data = mysqli_fetch_array($sql)) {
                     ?>
                           <tr>
                              <td style="text-align:center;vertical-align:middle;">
                                 <?php echo $no++; ?>
                              </td>
                              <td >
                                 <?php echo $data['nim']; ?>
                              </td>
                              <td style="text-align:center;vertical-align:middle;">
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
            </section>
         </div>

      </div>




   </div>

</body>

</html>