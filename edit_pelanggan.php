<?php
require_once "auth_petugas.php";
require_once "koneksi.php";

// Mengambil dan memvalidasi id dari URL
$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
if ($id === false || $id === null || $id < 1) {
    header("Location: data_pelanggan.php?status=tidak_valid");
    exit;
}

// Mengambil data pelanggan berdasarkan id
$query = "SELECT id, nama, no_hp, alamat FROM pelanggan WHERE id = ?";
$stmt = mysqli_prepare($koneksi, $query);
if (!$stmt) {
    die("Gagal menyiapkan query: " . htmlspecialchars(mysqli_error($koneksi)));
}
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

// Memeriksa apakah data ditemukan
if (!$data) {
    header("Location: data_pelanggan.php?status=tidak_valid");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pelanggan</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php require_once "menu.php"; ?>
    <h2>Edit Data Pelanggan</h2>

    <form action="proses_update_pelanggan.php" method="post" class="form-validasi">
        <input type="hidden" name="id" value="<?= (int) $data['id']; ?>">

        <label for="nama">Nama Pelanggan</label>
        <input type="text" id="nama" name="nama" maxlength="100"
               value="<?= htmlspecialchars($data['nama']); ?>" data-wajib="Nama pelanggan wajib diisi.">

        <label for="no_hp">Nomor HP</label>
        <input type="text" id="no_hp" name="no_hp" maxlength="13"
               value="<?= htmlspecialchars($data['no_hp']); ?>" data-wajib="Nomor HP wajib diisi." data-angka>

        <label for="alamat">Alamat</label>
        <textarea id="alamat" name="alamat" rows="4" data-wajib="Alamat wajib diisi."><?= htmlspecialchars($data['alamat']); ?></textarea>

        <button type="submit" name="update">Update data</button>
        <a class="tombol sekunder" href="data_pelanggan.php">Kembali</a>
    </form>
    <script src="js/validasi.js"></script>
</body>
</html>
