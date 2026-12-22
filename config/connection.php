<?php 
$database = "localhost";
$username = "root";
$password = "";
$dbname ="inventaris";

$link = mysqli_connect($database,$username,$password,$dbname);

if(!$link){
        die("koneksi database eror".mysqli_connect_errno()."-".mysqli_connect_error());
}

?>