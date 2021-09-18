<?php
define("BASEPATH", dirname(__FILE__));
session_start();
if(!isset($_SESSION['mahasiswa'])) {
   header('location:./index.php');
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Voting  STMIK PELITA NUSANTARA</title>

    <link rel="stylesheet" href="./assets/css/bootstrap.min.css"/>
    <link rel="stylesheet" href="./assets/css/animate.css"/>


</head>

<body>
    <div class="container">
    <?php
        require('./include/connection.php');

        $thn     = date('Y');
        $dpn     = date('Y') + 1;
        $periode = $thn.'/'.$dpn;

        $sql = $con->prepare("SELECT * FROM t_kandidat WHERE periode = ?") or die($con->error);
        $sql->bind_param('s', $periode);
        $sql->execute();
        $sql->store_result();

        if ($sql->num_rows() > 0) {
            $numb = $sql->num_rows();
            echo '<div class="text-center" style="padding-top:20px;">
                     <h2>Daftar Calon '.$kategori.' Periode '.$periode.'</h2>
                  </div>
                  <a href="logout.php">Kembali</a>
                  <hr />';

            echo '<div class="row">';

            echo '<div class="col-md-10 col-md-offset-1">';

               for ($i = 1; $i <= $numb; $i++) {
                  $sql->bind_result($id, $nama, $foto, $kategori, $visi, $misi, $suara, $periode);
                  $sql->fetch();

    ?>    

            <div class="col-md-3">
                <section class="wow fadeInDown" data-wow-delay="<?php echo $i; ?>s">
                    <div class="thumbnail">
                        <div class="text-center">
                           <img src="./assets/img/kandidat/<?php echo $foto; ?>" class="img">
                           <p class="nama"><?php echo $nama; ?></p>
                           <div class="caption">
                              <a href="./detail.php?id=<?php echo $id; ?>" class="btn btn-warning btn-block">Lihat Visi Misi</a>
                              <a href="./submit.php?id=<?php echo $id; ?>&s=<?php echo $suara; ?>" class="btn btn-success btn-block">Beri Suara</a>
                           </div>
                          </div>
                        </div>
                     </section>
                  </div>

                  <?php
               }

            echo '</div>';

         } else {

            echo '<div class="callout warning">
                     <h2>Belum Ada Calon Ketua</h2>
                     <a href="logout.php">Kembali</a>
                  </div>';
         }

         echo '</div>';
         ?>

    </div>
    <script type="text/javascript" src="./assets/js/jquery.js"></script>
      <script type="text/javascript" src="./assets/js/wow.js"></script>
      <script type="text/javascript">
        wow = new WOW(
            {
               animateClass: 'animated',
               offset:100,
               callback:function(box) {
                  console.log("WOW: animating <" + box.tagName.toLowerCase() + ">")
               }
            }
         );
         wow.init();
      </script>

    
</body>
</html>