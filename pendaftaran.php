<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Penerimaan Siswa Baru</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 0;
      padding: 0;
      background: #f8f9fa;
      color: #333;
    }

    /* NAVBAR */
    nav {
      width: 100%;
      background: #007b5e;
      padding: 15px 0;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
      position: sticky;
      top: 0;
      z-index: 1000;
    }

    .nav-container {
      max-width: 900px;
      margin: auto;
      display: flex;
      justify-content: space-between;
      align-items: center;
      color: white;
      padding: 0 10px;
    }

    .nav-title {
      font-size: 22px;
      font-weight: bold;
    }

    .nav-menu a {
      color: white;
      text-decoration: none;
      margin-left: 20px;
      font-weight: bold;
    }

    .nav-menu a:hover {
      text-decoration: underline;
    }

    /* CONTAINER */
    .container {
      max-width: 900px;
      margin: auto;
      padding: 20px;
    }

    h1, h2 {
      text-align: center;
      color: #007b5e;
    }

    .intro {
      text-align: center;
      margin-bottom: 40px;
    }

    .info {
      background: #fff;
      padding: 20px;
      border-radius: 10px;
      margin-bottom: 40px;
      box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    }

    .info h2 {
      margin-top: 0;
    }

    ul {
      line-height: 1.8;
    }

    /* Formulir */
    form {
      background: #fff;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    }

    form label {
      display: block;
      margin-bottom: 8px;
      font-weight: bold;
    }

    form input,
    form select,
    form textarea {
      width: 100%;
      padding: 10px;
      margin-bottom: 20px;
      border-radius: 5px;
      border: 1px solid #ccc;
    }

    form button {
      background: #007b5e;
      color: white;
      padding: 12px 20px;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      font-size: 16px;
    }

    form button:hover {
      background: #005f47;
    }

    .contact {
      margin-top: 40px;
      text-align: center;
      font-size: 14px;
    }
  </style>
</head>
<body>

  <!-- NAVBAR -->
  <nav>
    <div class="nav-container">
      <div class="nav-title">PSB NURULHUDA</div>

      <div class="nav-menu">
        <a href="index.html">Beranda</a>
        <a href="admin/login.php">Login Admin</a>
      </div>
    </div>
  </nav>

  <div class="container">

    <!-- Judul -->
    <h1>Penerimaan Santri Baru</h1>
    <p class="intro">
      Selamat datang di halaman resmi Penerimaan Santri Baru (PSB) pondok pesantren Al-Hidayah.  
      Silakan simak informasi berikut dan isi formulir pendaftaran di bawah ini.
    </p>

    <!-- Informasi -->
    <div class="info">
      <h2>Informasi Pendaftaran</h2>
      <ul>
        <li><b>Periode Pendaftaran:</b> 1 Januari - 31 Desember</li>
        <li><b>Jenjang:</b> MTS, MA, Tahfidz, SMK</li>
        <li><b>Syarat:</b> Fotokopi KK, Akta Lahir, Ijazah Terakhir</li>
        <li><b>Biaya Pendaftaran:</b> Rp 150.000,-</li>
      </ul>
    </div>

    <!-- Formulir -->
    <form action="proses.php" method="POST" enctype="multipart/form-data">
      <h2>Formulir Pendaftaran</h2>

      <label for="nama">Nama Lengkap</label>
      <input type="text" id="nama" name="nama" required>

      <label for="jk">Jenis Kelamin</label>
      <select id="jk" name="jk" required>
        <option value="">-- Pilih --</option>
        <option value="Laki-laki">Laki-laki</option>
        <option value="Perempuan">Perempuan</option>
      </select>

      <label for="alamat">Alamat</label>
      <textarea id="alamat" name="alamat" rows="3" required></textarea>

      <label for="sekolah">Sekolah Asal</label>
      <textarea id="sekolah" name="sekolah_asal" rows="3" required></textarea>

      <label for="jenjang">Jenjang Pendidikan</label>
      <select id="jenjang" name="jenjang" required>
        <option value="">-- Pilih Jenjang --</option>
        <option value="MTS">MTS</option>
        <option value="MA">MA</option>
        <option value="Tahfidz">Tahfidz</option>
        <option value="SMK">SMK</option>
      </select>

      <label for="foto">Pas Foto</label>
      <input type="file" id="foto" name="foto" accept="image/*" required>

      <button type="submit">Kirim Pendaftaran</button>
    </form>

    <!-- Kontak -->
    <div class="contact">
      <p>📍 Alamat: Jl. Pondok Pesantren No. 123, Sidoarjo</p>
      <p>📞 Telp/WA: 0812-3456-7890</p>
    </div>

  </div>

</body>
</html>
