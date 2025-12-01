<?php
include ("koneksi.php");

$sql = "SELECT * FROM pendaftaran ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar Santri Baru</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f8f9fa;
      padding: 20px;
    }
    h1 {
      text-align: center;
      color: #007b5e;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 30px;
    }
    table, th, td {
      border: 1px solid #ddd;
    }
    th {
      background: #007b5e;
      color: white;
      padding: 10px;
    }
    td {
      padding: 8px;
      text-align: center;
    }
    img {
      max-width: 80px;
      border-radius: 6px;
    }
    a.btn {
      padding: 6px 10px;
      margin: 2px;
      text-decoration: none;
      border-radius: 4px;
      font-size: 13px;
    }
    .edit { background: #ffc107; color: black; }
    .hapus { background: #dc3545; color: white; }
  </style>
</head>
<body>

  <h1>Daftar Santri Baru</h1>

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
    if (mysqli_num_rows($result) > 0) {
        $no = 1;
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>";
            echo "<td>".$no++."</td>";
            echo "<td>".$row['nama']."</td>";
            echo "<td>".$row['jk']."</td>";
            echo "<td>".$row['alamat']."</td>";
            echo "<td>".$row['sekolah_asal']."</td>";
            echo "<td>".$row['jenjang']."</td>";
            echo "<td><img src='uploads/".$row['foto']."' alt='Foto'></td>";
            echo "<td>
                    <a href='edit.php?id=".$row['id']."' class='btn edit'>Edit</a>
                    <a href='hapus.php?id=".$row['id']."' class='btn hapus' onclick='return confirm(\"Yakin hapus?\")'>Hapus</a>
                  </td>";
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='8'>Belum ada data pendaftar.</td></tr>";
    }
    mysqli_close($conn);
    ?>
  </table>

</body>
</html>
