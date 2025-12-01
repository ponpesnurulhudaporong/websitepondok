<?php
session_start();
include "../koneksi.php";

$username = $_POST['username'];
$password = $_POST['password'];

$query = mysqli_query($conn, "SELECT * FROM admin WHERE username='$username' AND password='$password'");
$cek = mysqli_num_rows($query);

if($cek > 0){
    $_SESSION['admin'] = $username;
    header("location: dashboard.php");
} else {
    header("location: login.php?pesan=gagal");
}
?>
