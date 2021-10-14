<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../assets/css/paper.css">
    <style>
        @page { size: A4 }
        th{
            border: 1px black solid;
        }
    </style>
</head>
<body>

<a href="./print_page.php" target="_blank" class="btn btn-primary">PRINT</a>

<div class="A4" id="print_all">
    <table class="table table-striped table-condensed table-bordered table-hover">
        <thead>
            <tr>
                <th style="text-align:left;">#</th>
                <th style="text-align:center;">Foto</th>
                <th style="text-align:left;">Nama Calon</th>
                <th style="text-align:left;">Kategori</th>
                <th style="text-align:center;">Perolehan Suara</th>
                <th style="text-align:left">Periode</th>

            </tr>
        </thead>
        <tbody>
            <?php
            require('../include/connection.php');

            if (isset($_GET['hlm'])) {
                $hlm = $_GET['hlm'];
                $no  = (5 * $hlm) - 4;
            } else {
                $hlm = 1;
                $no  = 1;
            }
            $start  = ($hlm - 1) * 5;

            $sql = mysqli_query($con, "SELECT * FROM t_kandidat  LIMIT $start,10");

            if (mysqli_num_rows($sql) > 0) {

                $i = 1;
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
