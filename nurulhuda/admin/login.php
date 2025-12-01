<?php session_start(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login Admin</title>
<style>
body {
  font-family: Arial, sans-serif;
  background: #f0f3f5;
  display: flex;
  justify-content: center;
  align-items: center;
  height: 100vh;
}

.login-box {
  background: #fff;
  padding: 30px;
  width: 350px;
  border-radius: 10px;
  box-shadow: 0 4px 6px rgba(0,0,0,0.2);
}

h2 {
  text-align: center;
  margin-bottom: 25px;
  color: #007b5e;
}

input {
  width: 100%;
  padding: 12px;
  margin-bottom: 18px;
  border-radius: 6px;
  border: 1px solid #ccc;
}

button {
  width: 100%;
  padding: 12px;
  background: #007b5e;
  color: white;
  border: none;
  border-radius: 8px;
  cursor: pointer;
  font-size: 16px;
}

button:hover {
  background: #005f47;
}

.error {
  color: red;
  margin-bottom: 10px;
  text-align: center;
}
</style>
</head>
<body>

<div class="login-box">
  <h2>Login Admin</h2>

  <?php if(isset($_GET['pesan']) && $_GET['pesan']=='gagal'){ ?>
    <p class="error">Username atau Password salah!</p>
  <?php } ?>

  <form action="cek_login.php" method="POST">
    <label>Username</label>
    <input type="text" name="username" required>

    <label>Password</label>
    <input type="password" name="password" required>

    <button type="submit">Masuk</button>
  </form>
</div>

</body>
</html>
