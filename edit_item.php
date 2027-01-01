<?php
require_once "auth_petugas.php";
require_once "koneksi.php";

// Mengambil dan memvalidasi id dari URL
$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
if ($id === false || $id === null || $id < 1) {
    header("Location: data_item.php?status=tidak_valid");
    exit;
}

// Mengambil data item berdasarkan id
$query = "SELECT id, nama_item, jenis, harga, stok FROM item_servis WHERE id = ?";
$stmt = mysqli_prepare($koneksi, $query);
if (!$stmt) {
    die("Gagal menyiapkan query: " . htmlspecialchars(mysqli_error($koneksi)));
}
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$data) {
    header("Location: data_item.php?status=tidak_valid");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Item Servis</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php require_once "menu.php"; ?>
    <h2>Edit Item Servis</h2>

    <form action="proses_update_item.php" method="post" class="form-validasi">
        <input type="hidden" name="id" value="<?= (int) $data['id']; ?>">

        <label for="nama_item">Nama Item</label>
        <input type="text" id="nama_item" name="nama_item" maxlength="100"
               value="<?= htmlspecialchars($data['nama_item']); ?>" data-wajib="Nama item wajib diisi.">

        <label for="jenis">Jenis</label>
        <select id="jenis" name="jenis" data-wajib="Jenis wajib dipilih.">
            <option value="Jasa" <?= $data['jenis'] == "Jasa" ? "selected" : ""; ?>>Jasa</option>
            <option value="Sparepart" <?= $data['jenis'] == "Sparepart" ? "selected" : ""; ?>>Sparepart</option>
        </select>

        <label for="harga">Harga (Rp)</label>
        <input type="text" id="harga" name="harga" maxlength="9"
               value="<?= (int) $data['harga']; ?>" data-wajib="Harga wajib diisi." data-angka
               data-min="1" data-min-pesan="Harga harus lebih dari nol.">

        <div id="kotak_stok">
            <label for="stok">Stok (khusus Sparepart)</label>
            <input type="text" id="stok" name="stok" maxlength="5"
                   value="<?= (int) $data['stok']; ?>" data-wajib="Stok wajib diisi." data-angka>
        </div>

        <button type="submit" name="update">Update data</button>
        <a class="tombol sekunder" href="data_item.php">Kembali</a>
    </form>
    <script src="js/validasi.js"></script>
</body>
</html>
