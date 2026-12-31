<?php
// form_transaksi.php

require_once "auth_petugas.php";
require_once "koneksi.php";

$daftar = mysqli_query($koneksi, "SELECT id, nama, no_hp FROM pelanggan ORDER BY
nama ASC");

$ada_pelanggan = ($daftar && mysqli_num_rows($daftar) > 0);

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaksi Baru</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php require_once "menu.php"; ?> 
    <h2>Transaksi Baru</h2>
    <p> Langkah 1 dari 2: isi data laptop.
        Item jasa dan sparepart ditambahkan pada langkah berikutnya.</p>

    <?php if (!$ada_pelanggan) { ?>
    <p class="gagal">Belum ada data pelanggan. <a href="form_pelanggan.php">Tambah pelanggan</a> terlebih dahulu.</p>
    <?php } else { ?>

    <form action="proses_transaksi.php" method="post" class="form-validasi">
 
        <label for="id_pelanggan">Pelanggan</label>
        <select id="id_pelanggan" name="id_pelanggan" data-wajib="Pelanggan wajib dipilih.">
            <option value="">-- Pilih Pelanggan --</option><?php while ($p = mysqli_fetch_assoc($daftar)) { ?>
            <option value="<?php echo (int) $p["id"]; ?>">
                <?php echo htmlspecialchars($p["nama"] . " - " . $p["no_hp"]); ?>
            </option>
        <?php } ?>
    </select>

    <label for="merk_laptop">Merk / Tipe Laptop</label>
    <input type="text" id="merk_laptop" name="merk_laptop" maxlength="100" data-wajib="Merk/tipe laptop wajib diisi.">
    
    <label for="keluhan">Keluhan / Kerusakan</label>
    <textarea id="keluhan" name="keluhan" rows="4" data-wajib="Keluhan wajib diisi."></textarea>

    <button type="submit">Lanjut: Tambah Item</button>
</form>
<?php } ?>
<script src="js/validasi.js"></script>
</body>
</html>
