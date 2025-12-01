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
<title>Dashboard Admin</title>
<style>
body {
  font-family: Arial, sans-serif;
  padding: 20px;
}

.logout {
  float: right;
  background: red;
  padding: 8px 12px;
  color: #fff;
  border-radius: 5px;
  text-decoration: none;
}
</style>
</head>
<body>

<a href="logout.php" class="logout">Logout</a>

<h1>Dashboard Admin</h1>
<p>Selamat datang, <b><?php echo $_SESSION['admin']; ?></b>!</p>

<ul>
  <li><a href="../lihat_pendaftar.php">Lihat Data Pendaftar</a></li>
</ul>

</body>
</html>
