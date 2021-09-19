<?php 
define('BASEPATH', dirname(__FILE__));
session_start();

if (isset($_SESSION['mahasiswa'])) 
{
    header ('location:./vote.php');
}

// if (isset($_POST['submit'])) {

//     require('include/connection.php');

//     $nim        = $_POST['nim'];
//     $thn        = date('Y');
//     $dpn        = date('Y') + 1;
//     $periode    = $thn.'/'.$dpn;

//     $cek = $con->prepare("SELECT * FROM t_pemilih WHERE nim = ? && periode = ?") or die($con->error);
//     $cek->bind_param('ss', $nim, $periode);
//     $cek->execute();
//     $cek->store_result();

//     if ($cek->num_rows() > 0){
//         echo '<script type="text/javascript">alert("Anda sudah memberikan suara");</script>';
//     } else {
//         $sql = $con->prepare("SELECT * FROM t_user WHERE id_user = ? && pemilih = 'Y'") or die($con->error);

//         $sql->bind_param('s', $nim);
//         $sql->execute();
//         $sql->store_result();

//         if ($sql->num_rows() > 0) {
//             $sql->bind_result($id, $user, $kelas, $jk, $pemilih, $passw);
//             $sql->fetch();

//             $_SESSION['mahasiswa'] = $id;

//             header('location:./vote.php');

//         } else {
//             echo '<script type="text/javascript">alert("Anda tidak berhak memberikan suara");</script>';
//         }

//     }

// }

include('include/functions.php');

Home();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Voting  STMIK PELITA NUSANTARA</title>
    <link rel="stylesheet" href="./assets/css/bootstrap.min.css"/>
    <link rel="stylesheet" href="./assets/css/custom.css"/>
</head>
<body>
    <div class="container">
        <div class="row">
            <div class="col-md-12">
            <?php
                        if (isset($_GET['page'])) {
                        switch ($_GET['page']) {
                              case 'thanks':
                              include('./thanks.php');
                              break;

                              default:
                              include('./form.php');
                              break;
                        }
                        } else {
                        include('./form.php');
                        }
                        ?>
                        <footer>
                            <strong>STMIK Pelita Nusantara</strong>
                        </footer>

            </div>
        </div>
    </div>
    <!-- <script type="text/javascript" src="./assets/js/jquery-2.2.3.min.js"></script>
            <script type="text/javascript" src="./assets/js/jquery-cycle.min.js"></script>
            <script type="text/javascript">
            $(document).ready(function() {
            $('#content-slider').cycle({
                  fx: 'fade',
                  speed: 1000,
                  timeout: 500
            });
            });
            </script> -->


</body>
</html>
