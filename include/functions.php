<?php

include_once('./connection.php');


function Home(){

   
    if (isset($_POST['submit'])) {

        require('include/connection.php');
    
        $nim        = $_POST['nim'];
        $passw      = $_POST['passw'];
        $thn        = date('Y');
        $dpn        = date('Y') + 1;
        $periode    = $thn.'/'.$dpn;
    
        $cek = $con->prepare("SELECT * FROM t_pemilih WHERE nim = ? && periode = ?") or die($con->error);
        $cek->bind_param('ss', $nim, $periode);
        $cek->execute();
        $cek->store_result();
    
        if ($cek->num_rows() > 0){
            echo '<script type="text/javascript">alert("Anda sudah memberikan suara");</script>';
        } else {
            $sql = $con->prepare("SELECT * FROM t_user WHERE id_user = ? && pemilih = 'Y' && passw = ? ") or die($con->error);
    
            $sql->bind_param('ss', $nim, $passw);
            $sql->execute();
            $sql->store_result();
    
            if ($sql->num_rows() > 0) {
                $sql->bind_result($id, $fullname, $kelas, $jk, $pemilih, $passw);
                $sql->fetch();
    
                $_SESSION['mahasiswa'] = $id; 
                $_SESSION['fullname'] = $fullname; 
    
                header('location:./vote.php');
    
            } else {
                echo '<script type="text/javascript">alert("Anda tidak berhak memberikan suara");</script>';
            }
    
        }
    
    }
}

function Submit(){
    if(!isset($_SESSION['mahasiswa']) || !isset($_GET['id'])) {
        header('location:./');
     }
     
     define('BASEPATH', dirname(__FILE__));
     
     require('./include/connection.php');
     
     $thn     = date('Y');
     $dpn     = date('Y') + 1;
     $periode = $thn.'/'.$dpn;
     $suara   = $_GET['s'] + 1;
     
     //update suara
     $update  = $con->prepare("UPDATE t_kandidat SET suara = ? WHERE id_kandidat = ?") or die($con->error);
     $update->bind_param('is', $suara, $_GET['id']);
     $update->execute();
     
     //simpan data pemilih
     $save = $con->prepare("INSERT INTO t_pemilih(nim, periode) VALUES(?,?)") or die($con->error);
     $save->bind_param('ss', $_SESSION['mahasiswa'], $periode);
     $save->execute();
     
     unset($_SESSION['mahasiswa']);
     
     header('location:./index.php?page=thanks');
}




?>