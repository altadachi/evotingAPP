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
      <br>

      <!-- ======= Blog Section ======= -->

      <section id="blog" class="team">

         <div class="container">
            <?php
            require('./include/connection.php');

            $thn      = date('Y');
            $dpn      = date('Y') + 1;
            $periode  = $thn . '/' . $dpn;
            $kategori = $_POST['kategori'];



            $sql = $con->prepare("SELECT * FROM t_kandidat WHERE periode = ?") or die($con->error);
            $sql->bind_param('s', $periode);
            $sql->execute();
            $sql->store_result();


            if ($sql->num_rows() > 0) {
               $numb = $sql->num_rows();
               echo '<div class="alert alert-primary" role="alert" ">
           <h2>Daftar Calon  Pemilih Periode ' . $periode . '</h2>
           </div>
           
           <hr />';

               echo '<div class="row">';

               // echo '<div class="col-md-12 col-lg-12">';

               for ($i = 1; $i <= $numb; $i++) {
                  $sql->bind_result($id, $nama, $foto, $kategori, $visi, $misi, $suara, $periode);
                  $sql->fetch();

            ?>

                  <div class="col-md-4">
                    
                        <div class="col-md-8  d-flex align-items-stretch" data-aos="fade-up" data-aos-delay="100">
                           <div class="member">
                              <div class="member-img">

                                 <img src="./assets/img/kandidat/<?php echo $foto; ?>" class="img-fluid" alt="">

                                 <div class="caption">

                                 </div>
                              </div>
                              <div class="member-info">
                                 <h4 class="nama"><?php echo $nama; ?></h4>
                                 <span><?php echo $kategori ?></span>
                                 <a href="./detail.php?id=<?php echo $id; ?>" class="btn btn-warning btn-block">Lihat Visi Misi</a>
                                 <a href="./submit.php?id=<?php echo $id; ?>&s=<?php echo $suara; ?>" class="btn btn-success btn-block">Beri Suara</a>
                              </div>
                           </div>
                        </div>
                  
                  </div>

                

                     

                     <!--               

                        <div class="col-md-3 figure-img img-fluid rounded" data-aos="fade-up" data-aos-delay="100">
                           <div class="member">
                              <div class="member-img">
                                 <img src="assets/img/team/saqinah.jpeg" class="img-fluid" alt="">

                              </div>
                              <div class="member-info">
                                 <h4>Saqinah Aulia</h4>
                                 <span>Ketua Project</span>
                                 <p>Nim : 180121170<br>Mahasiswa STMIK Pelita Nusantara<br>7.3 TI Karyawan semester 7</p>
                              </div>
                           </div>
                        </div> -->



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