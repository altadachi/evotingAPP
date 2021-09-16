<?php
include('include/functions.php');


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1> 
    <?php 
        // echo hello('123456');
    ?>


    <?php

    include('include/connection.php');

    $periode = $thn.'/'.$dpn;

    $sql = $con->prepare("SELECT * FROM t_kandidat WHERE periode = ?") or die($con->error);
    $sql->bind_param('s', $periode);
    $sql->execute();
    $sql->store_result();

    echo $sql->num_rows();

    ?>

    </h1>
</body>
</html>