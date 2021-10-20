<?php
ob_start();

session_start();
if (!isset($_SESSION['id_admin'])) {
  header('location: ./');
}
define('BASEPATH', dirname(__FILE__));

include('../include/connection.php');
?>
<!DOCTYPE html>
<html>

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <link href="assets/img/logo-penusa.png" rel="icon">
  <link href="assets/public/assets/img/apple-touch-icon.png" rel="apple-touch-icon">
  <title>E-Voting | Dashboard</title>
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
  <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
  <link rel="stylesheet" href="../assets/font-awesome/css/font-awesome.min.css">
  <link rel="stylesheet" href="../assets/css/AdminLTE.min.css">
  <link rel="stylesheet" href="../assets/css/skins/_all-skins.min.css">
  <!-- Ionicons -->
  <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
     <link rel="stylesheet" href="../assets/css/paper.min.css">
    <link rel="stylesheet" href="../assets/css/print.css"> 

<script src="../assets/js/Chart.js"></script>
  <style>
    .box {
      padding: 30px;
    }

    img.kandidat {
      width: 250px;
      height: 230px;
    }

    .suara {
      position: absolute;
      right: 20px;
      bottom: 120px;
    }
  </style>


    <style>
        @page { size: A4 }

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

<body class="hold-transition skin-blue sidebar-mini A4">
  <div class="wrapper">

    <header class="main-header">

      <!-- Logo -->
      <a href="./" class="logo">
        <!-- mini logo for sidebar mini 50x50 pixels -->
        <span class="logo-mini"><b>E</b>-V</span>
        <!-- logo for regular state and mobile devices -->
        <span class="logo-lg"><b>E</b>-Voting</span>
      </a>

      <!-- Header Navbar: style can be found in header.less -->
      <nav class="navbar navbar-static-top">
        <!-- Sidebar toggle button-->
        <a href="#" class="sidebar-toggle" data-toggle="offcanvas" role="button">
          <span class="sr-only">Toggle navigation</span>
        </a>
        <!-- Navbar Right Menu -->
        <div class="navbar-custom-menu">
          <ul class="nav navbar-nav">
            <!-- User Account: style can be found in dropdown.less -->
            <li class="dropdown">
            
              <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                <span class="hidden-xs"><i class="fa fa-user"></i> Administrator</span> &nbsp;<i class="fa fa-caret-down"></i>
              </a>
              <ul class="dropdown-menu">
                <!-- User image -->
                <li>
                  <a href="?page=edit_profil">Edit Profil</a>
                </li>
                <li>
                  <a href="?page=change_password">Ganti Password</a>
                </li>
                <li>
                  <a data-toggle="modal" href="#myModal">Sign out</a>
                </li>
              </ul>
            </li>
          </ul>
        </div>

    </header>
    <!-- Left side column. contains the logo and sidebar -->
    <aside class="main-sidebar">
      <!-- sidebar: style can be found in sidebar.less -->
      <section class="sidebar">
        <!-- sidebar menu: : style can be found in sidebar.less -->
        <ul class="sidebar-menu">
          <li class="header">MAIN NAVIGATION</li>
          <li <?php if (!isset($_GET['page'])) {
                echo 'class="active"';
              } ?>>
            <a href="./"><i class="fa fa-dashboard"></i> <span>Dashboard</span></a>
          </li>
          <li <?php if (isset($_GET['page']) && $_GET['page'] == 'user') {
                echo 'class="active"';
              } ?>>
            <a href="?page=user"><i class="fa fa-users"></i> <span>Manajemen User</span></a>
          </li>
          <li <?php if (isset($_GET['page']) && $_GET['page'] == 'kandidat') {
                echo 'class="active"';
              } ?>>
            <a href="?page=kandidat"><i class="ion ion-ribbon-a"></i> <span>Manajemen Kandidat</span></a>
          </li>
          <li <?php if (isset($_GET['page']) && $_GET['page'] == 'kelas') {
                echo 'class="active"';
              } ?>>
            <a href="?page=kelas"><i class="fa fa-university"></i> <span>Manajemen Stambuk</span></a>
          </li>
          <li <?php if (isset($_GET['page']) && $_GET['page'] == 'perolehan') {
                echo 'class="active"';
              } ?>>
            <a href="?page=perolehan"><i class="ion ion-pie-graph"></i> <span>Perolehan</span></a>
          </li>
          <li <?php if (isset($_GET['page']) && $_GET['page'] == 'view_pilih') {
                echo 'class="active"';
              } ?>>
            <a href="?page=view_pilih"><i class="ion ion-person-add"></i> <span>Lihat Pemilih</span></a>
          </li>
          </li>
          <li <?php if (isset($_GET['page']) && $_GET['page'] == 'print_perolehan') {
                echo 'class="active"';
              } ?>>
            <a href="?page=print_perolehan"><i class="ion ion-printer"></i> <span>Print Perolehan </span></a>
          </li>
        </ul>
      </section>
      <!-- /.sidebar -->
    </aside>

    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
      <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
              <h4 class="modal-title" id="myModalLabel">Sign Out</h4>
            </div>
            <div class="modal-body">
              Apakah anda yakin ingin keluar dari aplikasi ini?
            </div>
            <div class="modal-footer">
              <a href="?page=logout" class="btn btn-danger">Sign Out</a>
              <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
          </div>
        </div>
      </div>
      </nav>
      <!-- Main content -->
      <section class="content">

        <div class="row">
          <div class="col-md-12">
            <div class="box box-success">
              <?php
              if (isset($_GET['page'])) {
                switch ($_GET['page']) {
                  case 'user':
                    include('./user/index.php');
                    break;
                  case 'kelas':
                    include('./kelas/index.php');
                    break;
                  case 'kandidat':
                    include('./kandidat/index.php');
                    break;
                  case 'user':
                    include('./user/index.php');
                    break;
                  case 'perolehan':
                    include('./perolehan.php');
                    break;
                  case 'edit_profil':
                    include('./edit.php');
                    break;
                  case 'change_password':
                    include('./pass.php');
                    break;
                  case 'logout':
                    unset($_SESSION['id_admin']);
                    unset($_SESSION['user']);

                    header('location:./');
                    break;
                  case 'view_pilih':
                    include('./view_pilih.php');
                    break;
                  case 'print_perolehan';
                    include('./print_perolehan.php');
                    break;
                  default:
                    include('./welcome.php');
                    break;
                }
              } else {
                include('./welcome.php');
              }
              ?>
            </div>
            <!-- /.box -->
          </div>
          <!-- /.col -->
        </div>
        <!-- /.row -->

      </section>
      <!-- /.content -->
    </div>
    <!-- /.content-wrapper -->

    <footer class="main-footer">
      <div class="pull-right hidden-xs">
        <b>Version</b> 1.0
      </div>

    </footer>

  </div>
  <!-- ./wrapper -->

  <!-- jQuery 2.2.3 -->
  <script src="../assets/js/jquery-2.2.3.min.js"></script>
  <!-- Bootstrap 3.3.6 -->
  <script src="../assets/js/bootstrap.min.js"></script>
  <!-- AdminLTE App -->
  <script src="../assets/js/app.min.js"></script>
  <?php if (isset($_GET['page']) && $_GET['page'] == 'perolehan') { ?>
    <script type="text/javascript" src="../assets/js/chart-bundle.js"></script>
    <script type="text/javascript" src="../assets/js/utils.js"></script>
    <script type="text/javascript" src="../assets/js/FileSaver.min.js"></script>
    <script type="text/javascript" src="../assets/js/canvas-toBlob.js"></script>
  <?php } ?>
  <script type="text/javascript">
    // slideToggle()
    $(document).ready(function() {
      $(".dropdown-toggle").click(function() {
        $(this).parent().find(".dropdown-menu").slideToggle();
      });
      $("#menu-toggle").click(function() {
        $(this).parent().find(".menu").slideToggle();
      });
    });

    $("#save-img").click(function() {
      $('#canvas').get(0).toBlob(function(blob) {
        saveAs(blob, 'chart.png');
      });
    });
    <?php
    if (isset($_GET['page']) && $_GET['page'] == 'kandidat') { ?>

      function tampil() {
        $.ajax({
          url: 'ajax.php',
          method: "GET",
          success: function(data) {
            $('#data').html(data);
          }
        });
      }

      $(document).ready(function() {
        $('#periode').change(function() {
          var periode = $('#periode').val();

          $.ajax({
            url: "ajax.php",
            method: "POST",
            data: {
              periode: periode
            },
            success: function(data) {
              $('#data').html(data);
            }
          });
        });
      });

      window.onload = function() {
        tampil();
      };
    <?php
    }
    ?>
    <?php
    if (isset($_GET['page']) && $_GET['page'] == 'perolehan') {
      $thn = date('Y');
      $dpn = date('Y') + 1;
      $periode = $thn . '/' . $dpn;
      $kan = $con->prepare("SELECT * FROM t_kandidat WHERE periode = ?") or die($con->error);
      $kan->bind_param('s', $periode);
      $kan->execute();
      $kan->store_result();
      $numb = $kan->num_rows();
      $label = '';
      $data = '';
      for ($i = 1; $i <= $numb; $i++) {
        $kan->bind_result($id, $nama, $foto, $visi, $misi, $suara, $kandidat);
        $kan->fetch();
        $label .= "'" . $nama . "',";
        $data .= $suara . ',';
      }
      $labels = trim($label, ',');
      $datas  = trim($data, ',');
    ?>
      var chartData = {
        labels: [
          <?php
          echo $labels;
          ?>
        ],
        datasets: [{
          type: 'bar',
          label: 'Jumlah Suara',
          borderColor: window.chartColors.green,
          backgroundColor: [
            window.chartColors.blue,
            window.chartColors.red,
            window.chartColors.green,
          ],
          borderWidth: 2,
          fill: false,
          data: [
            <?php
            echo $datas;
            ?>
          ]
        }],
      };
      window.onload = function() {
        var ctx = document.getElementById("canvas").getContext("2d");
        window.myMixedChart = new Chart(ctx, {
          type: 'bar',
          data: chartData,
          options: {
            responsive: true,
            title: {
              display: true,
              text: 'Perolehan Suara',
              fontSize: 30
            },
            legend: {
              labels: {
                fontSize: 20
              }
            },
            scales: {
              xAxes: [{
                ticks: {
                  fontSize: 15
                }
              }],
              yAxes: [{
                ticks: {
                  fontSize: 14,
                  min: 0
                }
              }]
            }
          }
        });
      };
    <?php
    }
    ?>
  </script>
</body>

</html>
<?php ob_flush(); ?>
