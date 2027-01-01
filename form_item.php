 <?php
// form_item.php - Form tambah item servis (jasa / sparepart)
require_once "auth_petugas.php";
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Tambah Item Servis</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php require_once "menu.php"; ?>
<h2>Tambah Item Servis</h2>
<a class="tombol sekunder" href="data_item.php">Lihat Data Item</a>

<form action="proses_item.php" method="post" class="form-validasi">
  <label for="nama_item">Nama Item</label>
  <input type="text" id="nama_item" name="nama_item" maxlength="100" data-wajib="Nama item wajib diisi.">

  <label for="jenis">Jenis</label>
  <select id="jenis" name="jenis" data-wajib="Jenis wajib dipilih.">
    <option value="">-- Pilih Jenis --</option>
    <option value="Jasa">Jasa</option>
    <option value="Sparepart">Sparepart</option>
  </select>

  <label for="harga">Harga (Rp)</label>
  <input type="text" id="harga" name="harga" maxlength="9" data-wajib="Harga wajib diisi." data-angka
         data-min="1" data-min-pesan="Harga harus lebih dari nol.">

  <div id="kotak_stok">
    <label for="stok">Stok (khusus Sparepart)</label>
    <input type="text" id="stok" name="stok" maxlength="5" value="0" data-wajib="Stok wajib diisi." data-angka>
  </div>

  <button type="submit">Simpan</button>
</form>
<script src="js/validasi.js"></script>
</body>
</html>
