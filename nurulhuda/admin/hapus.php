<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("location: login.php");
    exit;
}

// koneksi, naik 1 folder (karena sekarang ada di /admin)
include "../koneksi.php";

$id = $_GET['id'];

// ambil foto
$ambil = mysqli_query($conn, "SELECT foto FROM pendaftar WHERE id=$id");
$f = mysqli_fetch_assoc($ambil);

// hapus file foto (folder upload ada di luar folder admin)
if(file_exists("../upload/" . $f['foto'])){
    unlink("../upload/" . $f['foto']);
}

// hapus data
mysqli_query($conn, "DELETE FROM pendaftar WHERE id=$id");

// kembali ke halaman data pendaftar
header("location: ../lihat_pendaftar.php");
exit;
?>
