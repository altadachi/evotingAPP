<?php
//   defined('BASEPATH') or die("No Access Allowed");

// include ('include/koneksi.php');
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>E-Voting STMIK PELITA NUSANTARA</title>

    <meta content="" name="description">

    <meta content="" name="keywords">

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
    <script src="assets/js/Chart.js"></script>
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
                <!-- <ul>
                    <li><a class="nav-link scrollto active" href="#hero">Home</a></li>
                    <li><a class="nav-link scrollto" href="#about">Layanan</a></li>
                    <li><a class="nav-link scrollto" href="#features">Info</a></li>
                    <li><a class="nav-link scrollto" href="#team">Team</a></li>
                    <li><a class="getstarted scrollto" href="admin/">Login Admin</a></li>
                </ul> -->
                <i class="bi bi-list mobile-nav-toggle"></i>
            </nav><!-- .navbar -->

        </div>
    </header><!-- End Header -->

    <section id="hero" class="hero d-flex align-items-center">

        <div class="container">
            <div class="row">
                <div class="col-lg-6 d-flex flex-column justify-content-center">
                    <h1 data-aos="fade-up">Terima kasih atas partisipasi anda</h1>
                    <h2 data-aos="fade-up" data-aos-delay="400">Suara yang anda berikan menentukan masa depan kampus STMIK Pelita Nusantara</h2>
                    <div data-aos="fade-up" data-aos-delay="600">
                        <div class="text-center text-lg-start">
                            <a href="./" class="btn-get-started scrollto d-inline-flex align-items-center justify-content-center align-self-center">
                                <i class="bi bi-arrow-left"></i>
                                <span>Kembali ke halaman utama</span>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 hero-img" data-aos="zoom-out" data-aos-delay="200">
                    <!-- <img src="assets/img/logo-penusa.png" class="img-fluid" alt=""> -->
                    <?php include ('grafikpie.php') ?>
                </div>
            </div>
            
        </div>

    </section><!-- End Hero -->

    <!-- ======= Footer ======= -->
    <footer id="footer" class="footer">

        <div class="container">
            <div class="copyright">
                &copy; Copyright <strong><span>E-voting</span></strong>. STMIK Pelita Nusantara
            </div>
            <div class="credits">

                Designed by <a href="#">Kelompok 1</a>
            </div>
        </div>
    </footer><!-- End Footer -->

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

<!-- <div class="text-center" style="padding-top:20px;padding-bottom:40px;">
   <div style="padding-bottom:10px">
      <img src="assets/img/logo-penusa.png" class="img-thanks" alt="Slideshow 1">
   </div>
   <h2>Terima kasih atas partisipasi anda</h2>
   <p>Suara yang anda berikan menentukan masa depan kampus STMIK Pelita Nusantara</p>
   <a href="./" class="button alert large">Back to Home</a>
</div> -->