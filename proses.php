<?php
include "koneksi.php";

// Ambil data dari form
$nama         = $_POST['nama'];
$jk           = $_POST['jk'];
$alamat       = $_POST['alamat'];
$sekolah_asal = $_POST['sekolah_asal'];
$jenjang      = $_POST['jenjang'];

// --- Upload foto ---
$foto         = $_FILES['foto']['name'];
$tmp_name     = $_FILES['foto']['tmp_name'];
$target_dir   = "uploads/"; // folder untuk simpan foto

// Pastikan folder uploads ada
if (!is_dir($target_dir)) {
    mkdir($target_dir, 0777, true);
}

$target_file = $target_dir . basename($foto);

// Pindahkan file ke folder uploads
if (move_uploaded_file($tmp_name, $target_file)) {
    // Simpan ke database
    $sql = "INSERT INTO pendaftar (nama, jk, alamat, sekolah_asal, jenjang, foto) 
            VALUES ('$nama', '$jk', '$alamat', '$sekolah_asal', '$jenjang', '$foto')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>
                alert('Pendaftaran berhasil!');
                window.location='pendaftaran.php';
              </script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
} else {
    echo "Gagal upload foto!";
}

mysqli_close($conn);
?>
