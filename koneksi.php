<?php
$host = "localhost";
$user = "root";   // default XAMPP/Laragon
$pass = "";
$db   = "nurulhuda";
$port = "3306";

$conn = mysqli_connect($host, $user, $pass, $db, $port);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
