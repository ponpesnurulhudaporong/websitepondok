<?php
include "../koneksi.php";

$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM pendaftar WHERE id=$id");
$data = mysqli_fetch_assoc($result);

if (!$data) {
    echo "Data tidak ditemukan!";
    exit;
}
?>

<h2>Edit Data Santri</h2>
<form action="update.php" method="POST" enctype="multipart/form-data">
  <input type="hidden" name="aksi" value="edit">
  <input type="hidden" name="id" value="<?= $data['id'] ?>">

  <label>Nama Lengkap</label><br>
  <input type="text" name="nama" value="<?= $data['nama'] ?>" required><br><br>

  <label>Jenis Kelamin</label><br>
  <select name="jk" required>
    <option value="Laki-laki" <?= ($data['jk']=="Laki-laki")?'selected':'' ?>>Laki-laki</option>
    <option value="Perempuan" <?= ($data['jk']=="Perempuan")?'selected':'' ?>>Perempuan</option>
  </select><br><br>

  <label>Alamat</label><br>
  <textarea name="alamat" required><?= $data['alamat'] ?></textarea><br><br>

  <label>Sekolah Asal</label><br>
  <input type="text" name="sekolah_asal" value="<?= $data['sekolah_asal'] ?>" required><br><br>

  <label>Jenjang</label><br>
  <select name="jenjang" required>
    <option value="MTS" <?= ($data['jenjang']=="MTS")?'selected':'' ?>>MTS</option>
    <option value="MA" <?= ($data['jenjang']=="MA")?'selected':'' ?>>MA</option>
    <option value="SMK" <?= ($data['jenjang']=="SMK")?'selected':'' ?>>SMK</option>
    <option value="Tahfidz" <?= ($data['jenjang']=="Tahfidz")?'selected':'' ?>>Tahfidz</option>
  </select><br><br>

  <label>Foto Lama</label><br>
  <img src="../uploads/<?= $data['foto'] ?>" width="80"><br><br>

  <label>Ganti Foto (opsional)</label><br>
  <input type="file" name="foto" accept="image/*"><br><br>

  <button type="submit">Update</button>
</form>
