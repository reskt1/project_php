<?php
$host="localhost";
$username="root";
$pass="";
$db="quiz";

$koneksi= new mysqli($host,$username,$pass,$db);
if ($koneksi->connect_error){
    die("koneksi gagal:" .$koneksi->connect_error);
}



?>