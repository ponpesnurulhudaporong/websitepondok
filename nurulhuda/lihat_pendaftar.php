<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("location: admin/login.php");
    exit;
}

include "koneksi.php";
$data = mysqli_query($conn, "SELECT * FROM pendaftar ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Pendaftar</title>
<style>
body {
    font-family: Arial, sans-serif;
    background: #f2f2f2;
    padding: 20px;
}

h1 {
    color: #007b5e;
    text-align: center;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 25px;
    background: white;
    border-radius: 10px;
    overflow: hidden;
}

table th, table td {
    border: 1px solid #ddd;
    padding: 12px;
    text-align: left;
}

table th {
    background: #007b5e;
    color: white;
}

img {
    width: 60px;
    height: 70px;
    object-fit: cover;
    border-radius: 5px;
}
.btn-edit {
    background: green;
    color: white;
    padding: 6px 10px;
    border-radius: 5px;
    text-decoration: none;
}

.btn-edit:hover {
    background: darkgreen;
}

.btn-hapus {
    background: red;
    color: white;
    padding: 6px 10px;
    border-radius: 5px;
    text-decoration: none;
}

.btn-hapus:hover {
    background: darkred;
}

.container {
    max-width: 1100px;
    margin: auto;
}

.top-menu {
    margin-bottom: 15px;
}

.top-menu a {
    background: #007b5e;
    color: #fff;
    padding: 10px 15px;
    border-radius: 8px;
    text-decoration: none;
}

.top-menu a:hover {
    background: #005f47;
}
</style>
</head>
<body>

<div class="container">

  <div class="top-menu">
    <a href="index.html">← Kembali ke beranda</a>
    <a href="admin/tambah.php">Tambah Data</a>

  </div>

  <h1>Data Pendaftar</h1>

  <table>
    <tr>
      <th>No</th>
      <th>Nama</th>
      <th>Jenis Kelamin</th>
      <th>Alamat</th>
      <th>Sekolah Asal</th>
      <th>Jenjang</th>
      <th>Foto</th>
      <th>Aksi</th>
    </tr>

    <?php 
    $no = 1;
    while($row = mysqli_fetch_assoc($data)){ 
    ?>

    <tr>
      <td><?= $no++; ?></td>
      <td><?= $row['nama']; ?></td>
      <td><?= $row['jk']; ?></td>
      <td><?= $row['alamat']; ?></td>
      <td><?= $row['sekolah_asal']; ?></td>
      <td><?= $row['jenjang']; ?></td>
      <td>
        <img src="upload/<?= $row['foto']; ?>" alt="Foto">
      </td>
      <td>
       <a href="admin/edit.php?id=<?= $row['id']; ?>" class="btn-edit">Edit</a>
<a href="admin/hapus.php?id=<?= $row['id']; ?>" class="btn-hapus" onclick="return confirm('Yakin hapus?')">Hapus</a>

      </td>
    </tr>

    <?php } ?>

  </table>

</div>

</body>
</html>
