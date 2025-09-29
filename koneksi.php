<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "db_neglasari";

$koneksi = mysqli_connect($servername, $username, $password, $dbname);

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>