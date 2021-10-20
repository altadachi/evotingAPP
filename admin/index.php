<?php
session_start();

if (isset($_SESSION['id_admin'])) {
  header('location: ./dashboard.php');
}

if (isset($_POST['submit'])) {
  define('BASEPATH', dirname(__FILE__));
  include('../include/connection.php');

  $user = $_POST['username'];
  $pass = mysqli_real_escape_string($con, $_POST['pass']);

  if ($user == null || $pass == null) {

    echo '<script type="text/javascript">alert("Username / Password tidak boleh kosong");</script>';
  } else {

    $log = $con->prepare("SELECT * FROM t_admin WHERE username = ?") or die($con->error);
    $log->bind_param('s', $user);
    $log->execute();
    $log->store_result();
    $jml = $log->num_rows();
    $log->bind_result($id, $username, $fullname, $password);
    $log->fetch();

    if ($jml > 0) {

      if (password_verify($pass, $password)) {

        $_SESSION['id_admin']   = $id;
        $_SESSION['user']       = $fullname;

        header('location:./dashboard.php');
      } else {

        echo '<script type="text/javascript">alert("Password Salah");</script>';
      }
    } else {

      echo '<script type="text/javascript">alert("Username tidak dikenali");</script>';
    }
  }
}
?>

<!DOCTYPE html>
<html>

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>E-Voting - Login Form</title>
  <!-- Tell the browser to be responsive to screen width -->
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
  <!-- Bootstrap 3.3.6 -->
  <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="../assets/font-awesome/css/font-awesome.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="../assets/css/AdminLTE.min.css">
  <!-- <link rel="stylesheet" href="../assets/css/paper.cs"> -->
  <script src="../assets/js/Chart.js"></script>
  <!-- <script src="https://canvasjs.com/assets/script/canvasjs.min.js"></script> -->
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


  <!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.5.0/Chart.min.js"></script> -->

</head>

<body class="hold-transition login-page" style="background-color: #D6EAF8 ;">
  <div class="login-box">
    <div class="login-logo">
      <img src="../assets/img/logo-penusa.png" width="100" height="100" style="margin-bottom: 10pt;">
      <br>
      <a href="./"><b>Login Admin</b> E-Voting</a>
    </div>
    <!-- /.login-logo -->
    <div class="login-box-body" style="box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19); border-radius: 25px">
      <h3 class="login-box-msg">STMIK Pelita Nusantara</h3>

      <form action="" method="post">
        <div class="form-group has-feedback">
          <label>Username</label>
          <input type="text" class="form-control" placeholder="Username" name="username">
          <span class="glyphicon glyphicon-user form-control-feedback"></span>
        </div>
        <div class="form-group has-feedback">
          <label>Password</label>
          <input type="password" class="form-control" placeholder="Password" name="pass">
          <span class="glyphicon glyphicon-lock form-control-feedback"></span>
        </div>
        <div class="row">
          <!-- /.col -->
          <div class="col-xs-4">
            <button type="submit" name="submit" value="submit" class="btn btn-primary btn-block btn-flat">Masuk</button>

          </div>
          <div class="col-xs-4">
            <a class="btn btn-danger btn-block btn-flat" href="../index.php">Kembali</a>
          </div>
          <!-- /.col -->
        </div>
      </form>

    </div>
    <!-- /.login-box-body -->
  </div>
  <!-- /.login-box -->

  <!-- jQuery 2.2.3 -->
  <script src="../assets/js/jquery-2.2.3.min.js"></script>
  <!-- Bootstrap 3.3.6 -->
  <script src="../assets/js/bootstrap.min.js"></script>
</body>

</html>
