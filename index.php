<?php
define('BASEPATH', dirname(__FILE__));
session_start();

if (isset($_SESSION['mahasiswa'])) {
    header('location:./vote.php');
}


include('include/functions.php');

Home();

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
                    <li><a class="nav-link scrollto active" href="#hero">Home</a></li>
                    <li><a class="nav-link scrollto" href="#about">Layanan</a></li>
                    <li><a class="nav-link scrollto" href="#features">Info</a></li>
                    <li><a class="nav-link scrollto" href="#team">Team</a></li>
                    <li><a class="getstarted scrollto" href="admin/">Login Admin</a></li>
                </ul>
                <i class="bi bi-list mobile-nav-toggle"></i>
            </nav><!-- .navbar -->

        </div>
    </header><!-- End Header -->

    <section id="hero" class="hero d-flex align-items-center">

        <div class="container">
            <div class="row">
                <div class="col-lg-6 d-flex flex-column justify-content-center">
                    <h1 data-aos="fade-up">Selamat Datang di Aplikasi E-Voting</h1>
                    <h2 data-aos="fade-up" data-aos-delay="400">STMIK Pelita Nusantara</h2>
                    <div data-aos="fade-up" data-aos-delay="600">
                        <div class="text-center text-lg-start">
                            <a href="#about" class="btn-get-started scrollto d-inline-flex align-items-center justify-content-center align-self-center">
                                <span>Get Started</span>
                                <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 hero-img" data-aos="zoom-out" data-aos-delay="200">
                    <img src="assets/public/assets/img/hero-img.png" class="img-fluid" alt="">
                </div>
            </div>
        </div>

    </section><!-- End Hero -->

    <main id="main">

        <!-- ======= About Section ======= -->
        <section id="about" class="about">

            <div class="container" data-aos="fade-up">
                <div class="row gx-0">

                    <div class="col-lg-6 d-flex flex-column justify-content-center" data-aos="fade-up" data-aos-delay="200">
                        <div class="content">

                            <h2>Silahkan vote untuk dapat melakukan pemilihan</h2>
                            <form action="" method="post">
                                <div class="form-group">
                                    <label><strong>Masukkan NIM :</strong></label>
                                    <input type="number" class="form-control" placeholder="NIM" required="NIM" name="nim" />
                                </div>
                                <div class="form-group">
                                    <label><strong>Kode Validasi</strong></label>
                                    <input type="text" class="form-control" placeholder="password" required="passw" name="passw" />
                                </div>
                                <br />
                                <div class="row">


                                </div>
                                <div class="text-right" style="padding-right:15px;">
                                    <input type="submit" name="submit" class="btn btn-primary btn-lg " value="V O T E">

                                </div>

                            </form>
                        </div>
                    </div>

                    <div class="col-lg-6 d-flex align-items-center" data-aos="zoom-out" data-aos-delay="200">
                        <img src="assets/public/assets/img/about.jpg" class="img-fluid" alt="">
                    </div>

                </div>
            </div>

        </section><!-- End About Section -->

        <!-- ======= Features Section ======= -->
        <section id="features" class="features">

            <div class="container" data-aos="fade-up">

                <header class="section-header">

                    <p>Sekilas Tentang Aplikasi</p>
                </header>



                <!-- Feature Tabs -->
                <div class="row feture-tabs" data-aos="fade-up">
                    <div class="col-lg-6">


                        <!-- Tabs -->
                        <ul class="nav nav-pills mb-3">
                            <li>
                                <a class="nav-link active" data-bs-toggle="pill" href="#tab1">Abstrak</a>

                        </ul><!-- End Tabs -->

                        <!-- Tab Content -->
                        <div class="tab-content">

                            <div class="tab-pane fade show active" id="tab1">
                                <p align="justify">Kehadiran teknologi informasi dan komunikasi dapat memberikan manfaat serta
                                    dapat menjadi solusi dalam berbagai kegiatan yang dilakukan termasuk salah
                                    satunya dalam sistem pemilihan. Berbagai kendala yang dihadapi dalam sebuah
                                    proses pemilihan dapat diatasi melalui e-voting. Namun kepercayaan masyarakat
                                    terhadap e-voting masih rendah. Hal ini disebabkan akan ketakutan masyarakat
                                    akan manipulasi hasil perolehan setiap kandidat.Untuk itu perlu dibuat sebuah
                                    sistem yang dapat menjamin akurasi hasil e-voting, integritas data ketika
                                    melakukan pengiriman hasil voting dari pemilih ke sistem, dan memvalidasi
                                    pemilih yang sesungguhnya dalam penerimaan hasil voting. </p>
                                <div class="d-flex align-items-center mb-2">
                                    <i class="bi bi-check2"></i>
                                    <h4>Pelaksanaan voting
                                        ini dikenal dengan istilah electronic voting atau lazim disebut e-voting.</h4>
                                </div>
                                <p>Implementasi sistem e-voting pada Stmik Pelita Nusantara terdapat beberapa
                                    opsi kandidat yaitu pemilihan ketua Bem, Pemilian Dosen Terbaik dan Pemilihan
                                    Ketua Unit Organisasi. .</p>
                                <div class="d-flex align-items-center mb-2">
                                    <i class="bi bi-check2"></i>
                                    <h4>Tujuan yang ingin dicapai </h4>
                                </div>
                                <p>menyediakan sistem yang akan dirancang dan dibangun dalam aplikasi berbasis
                                    WEB yang dapat memfasilitasi pelaksana voting dalam memberikan hak
                                    suaranya. Pemilih dapat ikut serta dalam kegiatan voting langsung menggunakan
                                    Aplikasi dan perangkat elektronik berupa smartphone Android yang terkoneksi
                                    dengan internet. </p>
                            </div><!-- End Tab 1 Content -->





                        </div>

                    </div>

                    <div class="col-lg-6">
                        <img src="assets/public/assets/img/features-2.png" class="img-fluid" alt="">
                    </div>

                </div><!-- End Feature Tabs -->



        </section><!-- End Services Section -->




        <!-- ======= Team Section ======= -->
        <section id="team" class="team">

            <div class="container" data-aos="fade-up">

                <header class="section-header">
                    <h2>Team</h2>
                    <p>Working team</p>
                </header>

                <div class="row gy-4">

                    <div class="col-md-3 col-md-6 d-flex align-items-stretch" data-aos="fade-up" data-aos-delay="100">
                        <div class="member">
                            <div class="member-img">
                                <img src="assets/img/team/team-1.jpg" class="img-fluid" alt="">
                                <div class="social">
                                    <a href=""><i class="bi bi-twitter"></i></a>
                                    <a href=""><i class="bi bi-facebook"></i></a>
                                    <a href=""><i class="bi bi-instagram"></i></a>
                                    <a href=""><i class="bi bi-linkedin"></i></a>
                                </div>
                            </div>
                            <div class="member-info">
                                <h4>Walter White</h4>
                                <span>Chief Executive Officer</span>
                                <p>Velit aut quia fugit et et. Dolorum ea voluptate vel tempore tenetur ipsa quae aut. Ipsum exercitationem iure minima enim corporis et voluptate.</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3 col-md-6 d-flex align-items-stretch" data-aos="fade-up" data-aos-delay="200">
                        <div class="member">
                            <div class="member-img">
                                <img src="assets/img/team/team-2.jpg" class="img-fluid" alt="">
                                <div class="social">
                                    <a href=""><i class="bi bi-twitter"></i></a>
                                    <a href=""><i class="bi bi-facebook"></i></a>
                                    <a href=""><i class="bi bi-instagram"></i></a>
                                    <a href=""><i class="bi bi-linkedin"></i></a>
                                </div>
                            </div>
                            <div class="member-info">
                                <h4>Sarah Jhonson</h4>
                                <span>Product Manager</span>
                                <p>Quo esse repellendus quia id. Est eum et accusantium pariatur fugit nihil minima suscipit corporis. Voluptate sed quas reiciendis animi neque sapiente.</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3 col-md-6 d-flex align-items-stretch" data-aos="fade-up" data-aos-delay="300">
                        <div class="member">
                            <div class="member-img">
                                <img src="assets/img/team/team-3.jpg" class="img-fluid" alt="">
                                <div class="social">
                                    <a href=""><i class="bi bi-twitter"></i></a>
                                    <a href=""><i class="bi bi-facebook"></i></a>
                                    <a href=""><i class="bi bi-instagram"></i></a>
                                    <a href=""><i class="bi bi-linkedin"></i></a>
                                </div>
                            </div>
                            <div class="member-info">
                                <h4>William Anderson</h4>
                                <span>CTO</span>
                                <p>Vero omnis enim consequatur. Voluptas consectetur unde qui molestiae deserunt. Voluptates enim aut architecto porro aspernatur molestiae modi.</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-3 col-md-6 d-flex align-items-stretch" data-aos="fade-up" data-aos-delay="400">
                        <div class="member">
                            <div class="member-img">
                                <img src="assets/img/team/team-4.jpg" class="img-fluid" alt="">
                                <div class="social">
                                    <a href=""><i class="bi bi-twitter"></i></a>
                                    <a href=""><i class="bi bi-facebook"></i></a>
                                    <a href=""><i class="bi bi-instagram"></i></a>
                                    <a href=""><i class="bi bi-linkedin"></i></a>
                                </div>
                            </div>
                            <div class="member-info">
                                <h4>Amanda Jepson</h4>
                                <span>Accountant</span>
                                <p>Rerum voluptate non adipisci animi distinctio et deserunt amet voluptas. Quia aut aliquid doloremque ut possimus ipsum officia.</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-3 col-md-6 d-flex align-items-stretch" data-aos="fade-up" data-aos-delay="400">
                        <div class="member">
                            <div class="member-img">
                                <img src="assets/img/team/team-4.jpg" class="img-fluid" alt="">
                                <div class="social">
                                    <a href=""><i class="bi bi-twitter"></i></a>
                                    <a href=""><i class="bi bi-facebook"></i></a>
                                    <a href=""><i class="bi bi-instagram"></i></a>
                                    <a href=""><i class="bi bi-linkedin"></i></a>
                                </div>
                            </div>
                            <div class="member-info">
                                <h4>Amanda Jepson</h4>
                                <span>Accountant</span>
                                <p>Rerum voluptate non adipisci animi distinctio et deserunt amet voluptas. Quia aut aliquid doloremque ut possimus ipsum officia.</p>
                            </div>
                        </div>
                    </div>

                </div>

            </div>

        </section><!-- End Team Section -->



    </main>


    <!-- ======= Footer ======= -->
    <footer id="footer" class="footer">





        <div class="container">
            <div class="copyright">
                &copy; Copyright <strong><span>E-voting</span></strong>. STMIK Pelita Nusantara
            </div>
            <div class="credits">
                <!-- All the links in the footer should remain intact. -->
                <!-- You can delete the links only if you purchased the pro version. -->
                <!-- Licensing information: https://bootstrapmade.com/license/ -->
                <!-- Purchase the pro version with working PHP/AJAX contact form: https://bootstrapmade.com/flexstart-bootstrap-startup-template/ -->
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