<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("location: login.php");
    exit;
}

include "../koneksi.php";

// ambil aksi dari form
$aksi = $_POST['aksi'] ?? "";


// ---------------------- TAMBAH DATA ----------------------
if($aksi == "tambah"){

    // upload foto
    $foto = $_FILES['foto']['name'];
    $tmp  = $_FILES['foto']['tmp_name'];
    move_uploaded_file($tmp, "../upload/".$foto);

    mysqli_query($conn,"INSERT INTO pendaftar(nama,jk,alamat,sekolah_asal,jenjang,foto)
    VALUES(
        '$_POST[nama]',
        '$_POST[jk]',
        '$_POST[alamat]',
        '$_POST[sekolah_asal]',
        '$_POST[jenjang]',
        '$foto'
    )");

    header("location: ../lihat_pendaftar.php");
    exit;
}



// ---------------------- EDIT DATA ----------------------
if($aksi == "edit"){

    $id = $_POST['id'];

    // cek apakah ganti foto
    if($_FILES['foto_baru']['name'] != ""){

        // hapus foto lama
        $q = mysqli_query($conn, "SELECT foto FROM pendaftar WHERE id='$id'");
        $d = mysqli_fetch_assoc($q);

        if(file_exists("../upload/".$d['foto'])){
            unlink("../upload/".$d['foto']);
        }

        // upload foto baru
        $foto = $_FILES['foto_baru']['name'];
        $tmp  = $_FILES['foto_baru']['tmp_name'];
        move_uploaded_file($tmp, "../upload/".$foto);

        $foto_sql = ", foto='$foto'";
    } else {
        $foto_sql = "";
    }

    mysqli_query($conn,"
        UPDATE pendaftar SET 
            nama='$_POST[nama]',
            jk='$_POST[jk]',
            alamat='$_POST[alamat]',
            sekolah_asal='$_POST[sekolah_asal]',
            jenjang='$_POST[jenjang]'
            $foto_sql
        WHERE id='$id'
    ");

    header("location: ../lihat_pendaftar.php");
    exit;
}

?>
