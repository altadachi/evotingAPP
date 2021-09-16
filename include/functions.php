<?php

include_once('./connection.php');

function hello($nim) {

    global $con;

    $thn        = date('Y');
    $dpn        = date('Y') + 1;
    $periode    = $thn.'/'.$dpn;

    $cek = $con->prepare("SELECT * FROM t_pemilih WHERE nim = ? && periode = ?") or die($con->error);
    $cek->bind_param('ss', $nim, $periode);
    $cek->execute();
    $cek->store_result();

    $cek->bind_result($id, $user, $kelas, $jk, $pemilih);
    $cek->fetch();

    $data = $id;

    return $data;
}


?>