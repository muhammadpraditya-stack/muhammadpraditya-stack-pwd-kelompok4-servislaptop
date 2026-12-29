<?php
// halaman_error.php - Menampilkan pesan kesalahan dari file proses_*.php
// Variabel yang dibaca: $errors (array pesan validasi) dan $pesan_db (pesan MySQL)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$role_sekarang = $_SESSION["role"] ?? "";
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Hasil Proses Data</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php
// Menu mengikuti role pengguna (tamu yang mendaftar tidak memakai menu)
if ($role_sekarang === "petugas") {
    require_once "menu.php";
} elseif ($role_sekarang === "pelanggan") {
    require_once "menu_pelanggan.php";
}
?>
<?php if (!empty($errors)) { ?>
    <h2>Data Tidak Valid</h2>
    <p class="gagal">Data belum dapat disimpan. Perbaiki kesalahan berikut:</p>
    <ul>
    <?php foreach ($errors as $pesan) { ?>
        <li><?php echo htmlspecialchars($pesan); ?></li>
    <?php } ?>
    </ul>
<?php } else { ?>
    <h2>Proses Gagal</h2>
    <p class="gagal">Terjadi kesalahan saat memproses data ke database.</p>
    <p>Pesan dari MySQL: <?php echo htmlspecialchars($pesan_db); ?></p>
<?php } ?>
<p><a class="tombol sekunder" href="javascript:history.back()">Kembali dan perbaiki 
data</a></p>
</body>
</html>