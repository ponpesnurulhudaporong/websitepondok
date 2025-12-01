<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Pendaftar</title>
</head>
<body>

<h2>Tambah Pendaftar Baru</h2>

<form action="update.php" method="POST" enctype="multipart/form-data">
    
    <input type="hidden" name="aksi" value="tambah">

    <label>Nama Lengkap:</label>
    <input type="text" name="nama" required><br><br>

    <label>Jenis Kelamin:</label>
    <select name="jk" required>
        <option value="">-- Pilih --</option>
        <option value="Laki-laki">Laki-laki</option>
        <option value="Perempuan">Perempuan</option>
    </select><br><br>

    <label>Alamat:</label><br>
    <textarea name="alamat" rows="3" required></textarea><br><br>

    <label>Sekolah Asal:</label><br>
    <input type="text" name="sekolah_asal" required><br><br>

    <label>Jenjang:</label>
    <select name="jenjang" required>
        <option value="">-- Pilih --</option>
        <option value="MTS">MTS</option>
        <option value="MA">MA</option>
        <option value="Tahfidz">Tahfidz</option>
        <option value="SMK">SMK</option>
    </select><br><br>

    <label>Pas Foto:</label>
    <input type="file" name="foto" required><br><br>

    <button type="submit">Simpan</button>
</form>

<br>
<a href="../lihat_pendaftar.php">← Kembali</a>

</body>
</html>
