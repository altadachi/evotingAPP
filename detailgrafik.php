<?php
require('include/koneksi.php');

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
                <ul>
                    <li>
                        <div class="text-center text-lg-start">
                            <a href="./" class="btn-get-started scrollto d-inline-flex align-items-center justify-content-center align-self-center">
                                <i class="bi bi-arrow-left"></i>
                                <span>Kembali ke halaman utama</span>
                            </a>
                        </div>
                    </li>
                </ul>
                <i class="bi bi-list mobile-nav-toggle"></i>
            </nav><!-- .navbar -->

        </div>
    </header><!-- End Header -->
    <br>
    <br>
    <section class="hero" style="margin-top: 10;">
        <div class="container">
            <div class="col-lg-12 d-flex flex-column justify-content-center">

                <form method="GET">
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
            </div>
        </div>
        <br>
        <br>


        <div class="container" data-aos="fade-up">
            <div class="row gx-0">

                <div class="col-lg-6 d-flex flex-column justify-content-center" data-aos="fade-up" data-aos-delay="200">



                    <canvas id="myChart" style="width:100%;max-width:600px"></canvas>

                    <script>
                        // var xValues = ["Italy", "France", "Spain", "USA", "Argentina"];
                        // var yValues = [55, 49, 44, 24, 15];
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
                        $tgl = $_GET['periode'];
                        $ktgr = $_GET['kategori'];

                        $where = array();
                        if ($tgl) $where[] = "periode = '" . $tgl . "'";
                        if ($ktgr) $where[] = "kategori = '" . $ktgr . "'";

                        $where_clause = "";
                        if (!empty($where)) $where_clause = " where " . implode(' and ', $where);

                        $sql_filter = "SELECT * FROM t_kandidat $where_clause ";

                        // echo $sql_filter; die();
                        $sql = mysqli_query($con, $sql_filter);

                        // $tgl = $_GET['kategori'];
                        // $sql = mysqli_query($con, "SELECT * FROM t_kandidat WHERE kategori ='$tgl' ");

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
                            type: "horizontalBar",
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
                                responsif: true,

                                scales: {
                                    xAxes: [{
                                        barPercentage: 0.5,
                                        barThickness: 6,
                                        maxBarThickness: 8,
                                        minBarLength: 2,
                                        ticks: {
                                            beginAtZero: true,
                                            min: 0
                                        },
                                        gridLines: {
                                            offsetGridLines: true
                                        }

                                    }],
                                    beginAtZero: true
                                },
                                legend: {
                                    display: false



                                },
                                title: {
                                    display: true,
                                    text: "Perolahan Suara <?php echo $ktgr; ?> "
                                }
                            }
                        });
                    </script>
                </div>





                <div class="col-lg-6 col-12">


                    <canvas id="myChartPie" style="width:100%;max-width:800px"></canvas>

                    <script>
                        <?php
                        $tgl = $_GET['periode'];
                        $ktgr = $_GET['kategori'];

                        $where = array();
                        if ($tgl) $where[] = "periode = '" . $tgl . "'";
                        if ($ktgr) $where[] = "kategori = '" . $ktgr . "'";

                        $where_clause = "";
                        if (!empty($where)) $where_clause = " where " . implode(' and ', $where);

                        $sql_filter = "SELECT * FROM t_kandidat $where_clause ";

                        // echo $sql_filter; die();
                        $sql = mysqli_query($con, $sql_filter);

                        // $tgl = $_GET['kategori'];
                        // $sql = mysqli_query($con, "SELECT * FROM t_kandidat WHERE kategori ='$tgl' ");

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


                        new Chart("myChartPie", {
                            type: "pie",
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
                                title: {
                                    display: true,
                                    text: "Perolahan Suara <?php echo $ktgr; ?>"
                                }
                            }
                        });
                    </script>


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