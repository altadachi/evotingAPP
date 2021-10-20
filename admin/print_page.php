<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
        <title>Document</title>
        <!-- <link rel="stylesheet" href="../assets/css/paper.min.css"> -->
        <style>
            @page {
                size: A4
            }
            @media print {
                tr.report-tr { 
                    page-break-inside:avoid;
                    page-break-after:auto;
                }

                table.report-container {
                    page-break-after:always;
                    page-break-inside:auto
                }
                thead.report-header {
                    display:table-header-group;
                }
                tfoot.report-footer {
                    display:table-footer-group;
                } 
            }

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
                height: 50px;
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

        <?php
        require('../include/koneksi.php');

        //ambil total data kandidat
        $kandidat = mysqli_query($con, "SELECT * From t_kandidat");
        $row_query = mysqli_fetch_array($kandidat);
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

        <section class="sheet padding-10mm content-block">

            <table class="report-container">
                <thead class="report-header">
                    <tr>
                        <th class="report-header-cell">

                            <div>
                                <div class="grid-container">
                                    <div><img src="../assets/img/logo-penusa.png" style="width: 90px; height:90px;"></div>
                                    <div>
                                        <h3>&nbsp; &nbsp; <strong style=" font-size: 30px;"> Evoting </strong> <br>
                                            &nbsp; &nbsp; STMIK PELITA NUSANTARA
                                        </h3>

                                    </div>

                                </div>

                            </div>
                            <hr />

                            <h4 style="text-align: center;">Hasil Perolahan Suara <?php echo $row_query['kategori']; ?> <br> Periode : <?php echo $row_query['periode']; ?></h4>

                        </th>
                    </tr>
                </thead>
                <tfoot class="report-footer">
                    <tr>
                        <td class="report-footer-cell">
                            <div class="footer-info">
                                <i><small style="color: grey;">STMIK PELITA NUSANTARA</small></i>
                            </div>
                        </td>
                    </tr>
                </tfoot>
                <tbody class="report-content">
                    <tr>
                        <td class="report-content-cell">
                            <div class="main">

                                <table class="table table-striped table-condensed table-bordered table-hover">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Foto</th>
                                            <th>Nama Calon</th>
                                            <th>Kategori</th>
                                            <th>Perolehan Suara</th>
                                            <th>Periode</th>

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
                                                echo '<script>window.location.href = "print_page.php?page=print&periode=' . $_POST['periode'] . '&kategori=' . $_POST['kategori'] . '"</script>';
                                            }
                                        }

                                        $sql_filter = "SELECT * FROM t_kandidat $where_clause ";

                                        // echo $sql_filter; die();
                                        $sql = mysqli_query($con, $sql_filter);

                                        if (mysqli_num_rows($sql) > 0) {

                                            $no = 1;

                                            while ($data = mysqli_fetch_array($sql)) {
                                        ?>


                                                <tr class="report-tr">
                                                    <td style="text-align:left;vertical-align:middle;">
                                                        <?php echo $no++; ?>
                                                    </td>
                                                    <td align="center" style="width: 100px;">
                                                        <img src="../assets/img/kandidat/<?php echo $data['foto']; ?>" style="width:50%">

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
                            
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </section>


    </body>

</html>
