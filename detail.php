<!DOCTYPE html>
<html>

<head>
   <meta charset="utf-8">
   <title>Profil Calon ~ E - Voting</title>
   <!-- <link rel="stylesheet" href="./assets/css/bootstrap.min.css"/> -->
   <!-- <style type="text/css">
         body {
            background-color: #011b3b;
         }

         .img {
            max-height: 250px;
            max-width: 250px;
            height:100%
         }
      </style> -->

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
   <header id="header" class="header fixed-top">
      <div class="container-fluid container-xl d-flex align-items-center justify-content-between">

         <a href="index.html" class="logo d-flex align-items-center">
            <img src="assets/img/logo-penusa.png" alt="">
            <span>E-Voting</span>
         </a>

         <nav id="navbar" class="navbar">
            <ul>

               <li><a class="getstarted scrollto">Detail Informasi</a></li>

            </ul>
            <i class="bi bi-list mobile-nav-toggle"></i>
         </nav><!-- .navbar -->

      </div>
   </header><!-- End Header -->

   <main id="main">
      <br>
      <section id="blog" class="team">
         <div class="container">
            <div class="text-center">
               <h2>Profil Peserta</h2>
            </div>
            <hr />

            <?php
            define('BASEPATH', dirname(__FILE__));
            session_start();

            if (!isset($_SESSION['mahasiswa'])) {
               header('location:./');
            }

            if (isset($_GET['id'])) {

               require('./include/connection.php');

               $sql = $con->prepare("SELECT * FROM t_kandidat WHERE id_kandidat = ?") or die($con->error);
               $sql->bind_param('i', $_GET['id']);
               $sql->execute();
               $sql->store_result();
               $sql->bind_result($id, $nama, $foto, $kategori, $visi, $misi, $suara, $periode);
               $sql->fetch();
            ?>
               <div class="row">
                  <div class="col-md-10 col-md-offset-1">
                     <div class="row">
                        <div class="col-md-4">
                           <div class="text-center">
                              <img src="./assets/img/kandidat/<?php echo $foto; ?>" class="img-responsive" style="max-height: 250px;max-width: 250px;height:100%">
                           </div>
                        </div>

                        <div class="col-md-8">
                           <div class="alert alert-success"> <h4>

                           <strong>Informasi</strong> <?php echo $kategori; ?>
                           </h4>
                              

                           </div>
                           

                           <table class="table table-striped" style="background: #fff;">
                              <tr>
                                 <td width="200px">Nama Calon</td>
                                 <td>: <?php echo $nama; ?></td>

                              </tr>
                              <tr>
                                 <td>Visi</td>
                                 <td>: <?php echo nl2br($visi); ?></td>
                              </tr>
                              <tr>
                                 <td>Misi</td>
                                 <td>: <?php echo nl2br($misi); ?></td>
                              </tr>
                              <tr>
                                 <td>Total Perolehan Suara</td>
                                 <td>: <?php echo $suara; ?> Suara</td>
                              </tr>
                              <tr>
                                 <td>Periode Pencalonan</td>
                                 <td>: <?php echo $periode; ?></td>
                              </tr>
                           </table>
                           <div>
                              <button onclick="window.history.go(-1)" class="btn btn-warning">Kembali</button>
                              <a href="./submit.php?id=<?php echo $id; ?>&s=<?php echo $suara; ?>" class="btn btn-success">Beri Suara</a>
                              <div class="spinner-grow text-muted"></div>
                              <div class="spinner-grow text-primary"></div>
                              <div class="spinner-grow text-success"></div>
                              <div class="spinner-grow text-info"></div>
                              <div class="spinner-grow text-warning"></div>
                              <div class="spinner-grow text-danger"></div>
                              <div class="spinner-grow text-secondary"></div>
                              <div class="spinner-grow text-dark"></div>
                              <div class="spinner-grow text-light"></div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>

            <?php

            } else {

               header('loaction: ./');
            }
            ?>
         </div>
      </section>
   </main>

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