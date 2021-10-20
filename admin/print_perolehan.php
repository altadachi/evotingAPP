<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../assets/css/paper.min.css">
    <link rel="stylesheet" href="../assets/css/print.css">
    <style>
        @page {
            size: A4
        }
    </style>

<style>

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

</style> 

</head>

<body class="A4">


    <?php
    require('../include/koneksi.php');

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


    // $get_periode ="";
    // $get_kategori = "";


    $get_periode = $_POST['periode'];
    $get_kategori = $_POST['kategori'];

    ?>
    <h1>Print Perolehan Suara</h1>
    <div class="alert alert-success">
        <marquee><h4><strong> Silahkan pilih periode dan kategori sebelum mencetak perolehan suara</strong></h4></marquee>
    </div>
    <form id="frm_perolehan" name="frm_perolehan" method="POST" action="./print_page.php" target="_blank">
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

            <button class="btn-get-started  align-items-center justify-content-center align-self-center" type="submit">CETAK</button>
        </div>
    </form>


    <div class="A4" id="print_all">
        <table class="table table-striped table-condensed table-bordered table-hover">
            <thead>
                <tr>
                    <th style="text-align:left;">No</th>
                    <th style="text-align:center;">Foto</th>
                    <th style="text-align:left;">Nama Calon</th>
                    <th style="text-align:left;">Kategori</th>
                    <th style="text-align:center;">Perolehan Suara</th>
                    <th style="text-align:left">Periode</th>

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
                        echo '<script>
      window.location.href = "print_page.php?page=print&periode=' . $_POST['periode'] . '&kategori=' . $_POST['kategori'] . '"
      </script>';
                    }
                }

                $sql_filter = "SELECT * FROM t_kandidat $where_clause ";

                // echo $sql_filter; die();
                $sql = mysqli_query($con, $sql_filter);

                if (mysqli_num_rows($sql) > 0) {

                    $no = 1;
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

    </div>




</body>

</html>
