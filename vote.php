<?php
define("BASEPATH", dirname(__FILE__));
session_start();
if (!isset($_SESSION['mahasiswa'])) {
   header('location:./index.php');
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>E-Voting STMIK PELITA NUSANTARA</title>

   <!-- <link rel="stylesheet" href="./assets/css/bootstrap.min.css"/>
    <link rel="stylesheet" href="./assets/css/animate.css"/> -->
   <!-- Favicons -->
   <link href="assets/img/logo-penusa.png" rel="icon">
   <link href="assets/public/assets/img/apple-touch-icon.png" rel="apple-touch-icon">

   <!-- Google Fonts -->
   <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

   <!-- Vendor CSS Files -->
   <link href="assets/public/assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
   <link href="assets/public/assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
   <link href="assets/public/assets/vendor/aos/aos.css" rel="stylesheet">
   <link href="assets/public/assets/vendor/remixicon/remixicon.css" rel="stylesheet">
   <link href="assets/public/assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">
   <link href="assets/public/assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">

   <!-- Template Main CSS File -->
   <link href="assets/public/assets/css/style.css" rel="stylesheet">


</head>

<body>


   <!-- ======= Header ======= -->
   <header id="header" class="header fixed-top">
      <div class="container-fluid container-xl d-flex align-items-center justify-content-between">

         <a href="index.html" class="logo d-flex align-items-center">
            <img src="assets/img/logo-penusa.png" alt="">
            <span>E-Voting</span>
         </a>

         <nav id="navbar" class="navbar">
            <ul>
               <li><a class="nav-link scrollto">[[ Selamat Datang ]] silahkan gunakan hak pilih kamu &nbsp;</a></li>
               <li><button class="btn btn-danger navbar-btn"><?php echo "Login Sebagai " . $_SESSION['fullname']; ?></button></li>
               <li><a class="getstarted scrollto btn-success" href="logout.php">log out</a></li>


            </ul>
            <i class="bi bi-list mobile-nav-toggle"></i>
         </nav><!-- .navbar -->

      </div>
   </header><!-- End Header -->

   <main id="main">

    
      <!-- ======= Blog Section ======= -->

      <section id="blog" class="grafik ">
      <hr />
         <div class="container" style="margin-top: 20px;">
<div class="card" style="box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19); border-radius: 10px; text-align: center; background-color: #3498DB; padding: 10px;">
            <?php
            require('./include/connection.php');

            $thn      = date('Y');
            $dpn      = date('Y') + 1;
            $periode  = $thn . '/' . $dpn;
            $kategori = $_POST['kategori'];



            $sql = $con->prepare("SELECT * FROM t_kandidat WHERE periode = ? && kategori = 'Calon Dosen Terbaik'") or die($con->error);
            $sql->bind_param('s', $periode);
            $sql->execute();
            $sql->store_result();


            if ($sql->num_rows() > 0) {
               $numb = $sql->num_rows();
               echo '<div class="card" style="box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19); border-radius: 10px; text-align: center; background-color: #3498DB;
               color: white;
               padding: 10px;" ">
           <h5>Daftar Calon  Pemilihan  Dosen Terbaik Periode ' . $periode . '</h5>
           </div>
           
           <hr />';

               echo '<div class="d-flex justify-content-center  mb-3">';

               // echo '<div class="col-md-12 col-lg-12">';

               for ($i = 1; $i <= $numb; $i++) {
                  $sql->bind_result($id, $nama, $foto, $kategori, $visi, $misi, $suara, $periode);
                  $sql->fetch();

            ?>

                  <div class="card center" style="width:230px; margin-left:20px; border-radius:24px; box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19);">
                     <center>
                        <img class="rounded-circle" src="./assets/img/kandidat/<?php echo $foto; ?>" alt="Card image" style="width:200px; height:200px; margin-top:10px; border-radius:24px">

                     </center>

                     <div class="card-body" style="text-align: center;">
                        <p class="card-title"><b><?php echo $nama; ?></b></p>
                        <p class="card-text"><?php echo $kategori ?></p>
                        <div class="btn-group">
                           <a href="./detail.php?id=<?php echo $id; ?>" class="btn btn-warning  btn-sm" role="button">Lihat Visi Misi</a>
                           <a href="./submit.php?id=<?php echo $id; ?>&s=<?php echo $suara; ?>" class="btn btn-success  btn-sm" role="button">Beri Suara</a>
                        </div>
                     </div>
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


</div>
      </section><!-- End Team Section -->
      <hr>
      <section id="blog" class="grafik">
         <div class="container">
            <div class="card" style="box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19); border-radius: 10px; text-align: center; background-color: #4CAF50; padding: 10px;">
               <?php
               require('./include/connection.php');

               $thn      = date('Y');
               $dpn      = date('Y') + 1;
               $periode  = $thn . '/' . $dpn;
               $kategori = $_POST['kategori'];



               $sql = $con->prepare("SELECT * FROM t_kandidat WHERE periode = ? && kategori = 'Calon Ketua BEM'") or die($con->error);
               $sql->bind_param('s', $periode);
               $sql->execute();
               $sql->store_result();


               if ($sql->num_rows() > 0) {
                  $numb = $sql->num_rows();
                  echo '<div class="card" style="box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19); border-radius: 10px; text-align: center; background-color: #4CAF50;
               color: white;
               padding: 10px;" ">
  <h5>Daftar Calon  Pemilihan  Ketua BEM Periode ' . $periode . '</h5>
  </div>
  
  <hr />';

                  echo '<div class="d-flex justify-content-center  mb-3">';

                  // echo '<div class="col-md-12 col-lg-12">';

                  for ($i = 1; $i <= $numb; $i++) {
                     $sql->bind_result($id, $nama, $foto, $kategori, $visi, $misi, $suara, $periode);
                     $sql->fetch();

               ?>

                     <div class="card center" style="width:230px; margin-left:20px; border-radius:24px; box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19);">
                        <center>
                           <img class="rounded-circle" src="./assets/img/kandidat/<?php echo $foto; ?>" alt="Card image" style="width:200px; height:200px; margin-top:10px; border-radius:24px">

                        </center>


                        <div class="card-body" style="text-align: center;">
                           <p class="card-title"><b><?php echo $nama; ?></b></p>
                           <p class="card-text"><?php echo $kategori ?></p>
                           <div class="btn-group">
                              <a href="./detail.php?id=<?php echo $id; ?>" class="btn btn-warning  btn-sm" role="button">Lihat Visi Misi</a>
                              <a href="./submit.php?id=<?php echo $id; ?>&s=<?php echo $suara; ?>" class="btn btn-success  btn-sm" role="button">Beri Suara</a>
                           </div>
                        </div>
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
         </div>


      </section><!-- End Team Section -->

   </main>

   <script type="text/javascript" src="./assets/js/jquery.js"></script>
   <script type="text/javascript" src="./assets/js/wow.js"></script>
   <script type="text/javascript">
      wow = new WOW({
         animateClass: 'animated',
         offset: 100,
         callback: function(box) {
            console.log("WOW: animating <" + box.tagName.toLowerCase() + ">")
         }
      });
      wow.init();
   </script>


   <!-- Vendor JS Files -->
   <script src="assets/public/assets/vendor/bootstrap/js/bootstrap.bundle.js"></script>
   <script src="assets/public/assets/vendor/aos/aos.js"></script>
   <script src="assets/public/assets/vendor/php-email-form/validate.js"></script>
   <script src="assets/public/assets/vendor/swiper/swiper-bundle.min.js"></script>
   <script src="assets/public/assets/vendor/purecounter/purecounter.js"></script>
   <script src="assets/public/assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>
   <script src="assets/public/assets/vendor/glightbox/js/glightbox.min.js"></script>

   <!-- Template Main JS File -->
   <script src="assets/public/assets/js/main.js"></script>


</body>

</html>