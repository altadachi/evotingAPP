<?php
// defined('BASEPATH') or die("No access direct allowed");

$host = 'localhost';
$user = 'admin';
$pass = 'manislo1';
$db   = 'db_vote';

$con  = new mysqli($host, $user, $pass, $db) or die(mysqli_error());

?>
