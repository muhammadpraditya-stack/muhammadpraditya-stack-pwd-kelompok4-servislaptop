<?php
// form_pelanggan.php - Form tambah pelanggan
require_once "auth_petugas.php";
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Tambah Pelanggan</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php require_once "menu.php"; ?>
<h2>Tambah Pelanggan</h2>
<a class="tombol sekunder" href="data_pelanggan.php">Lihat Data Pelanggan</a>

<form action="proses_pelanggan.php" method="post" class="form-validasi">
  <label for="nama">Nama Pelanggan</label>
  <input type="text" id="nama" name="nama" maxlength="100" data-wajib="Nama pelanggan wajib diisi.">

  <label for="no_hp">Nomor HP</label>
  <input type="text" id="no_hp" name="no_hp" maxlength="13" data-wajib="Nomor HP wajib diisi." data-angka>

  <label for="alamat">Alamat</label>
  <textarea id="alamat" name="alamat" rows="4" data-wajib="Alamat wajib diisi.">
</textarea>
  <button type="submit">Simpan</button>
</form>
<script src="js/validasi.js"></script>
</body>
</html>
