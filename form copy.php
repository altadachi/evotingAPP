<?php defined('BASEPATH') or die("No Access Allowed");?>

<h2>Selamat Datang di  Aplikasi E-Voting STMIK Pelita Nusantara </h2>


<div class="col-md-6 form">
        <span class="info-login">Silahkan Login untuk dapat melakukan pemilihan</span>
        <br />
        <br />
        <form action="" method="post">
            <div class="form-group">
                <label>Masukkan NIM :</label>
                <input type="number" class="form-control" placeholder="NIM" required="NIM" name="nim"/>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="text" class="form-control" placeholder="password" required="passw" name="passw"/>
            </div>
            <br />
            <div class="row">

                <div class="text-right" style="padding-right:15px;">
                    <input type="submit" name="submit" class="btn btn-success btn-lg" value="Login">
                </div>
                <div class="text-right" style="margin-top:3px;padding-right:15px;">
                    <a href="admin/" class="btn btn-warning btn-lg">Login Admin</a>
                </div>
            </div>
        </form>

    </div>

</div>