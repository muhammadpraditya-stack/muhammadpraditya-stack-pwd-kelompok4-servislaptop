
<?php
// data_transaksi.php - Riwayat transaksi (JOIN)
require_once "auth_petugas.php";
require_once "koneksi.php";

// Mengambil data transaksi beserta nama pelanggan
$sql = "SELECT t.id, t.tanggal, p.nama AS pelanggan, t.merk_laptop, "
     . "t.status_servis, t.total "
     . "FROM transaksi t "
     . "JOIN pelanggan p ON t.id_pelanggan = p.id "
     . "ORDER BY t.id DESC";

$hasil = mysqli_query($koneksi, $sql);
$jumlah = mysqli_num_rows($hasil);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Transaksi</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php require_once "menu.php"; ?>

    <h2>Riwayat Transaksi Servis</h2>
    <a class="tombol" href="form_transaksi.php">Transaksi Baru</a>

    <p>Jumlah data: <?php echo $jumlah; ?></p>

    <table>
        <tr>
            <th>No. Nota</th>
            <th>Tanggal</th>
            <th>Pelanggan</th>
            <th>Laptop</th>
            <th>Status</th>
            <th class="kanan">Total</th>
            <th>Aksi</th>
        </tr>

        <?php
        $jumlah_total = 0;

        while ($baris = mysqli_fetch_assoc($hasil)) {
            $jumlah_total += (int) $baris["total"];
        ?>
            <tr>
                <td>#<?php echo (int) $baris["id"]; ?></td>
                <td><?php echo htmlspecialchars($baris["tanggal"]); ?></td>
                <td><?php echo htmlspecialchars($baris["pelanggan"]); ?></td>
                <td><?php echo htmlspecialchars($baris["merk_laptop"]); ?></td>
                <td>
                    <span class="badge <?php echo htmlspecialchars($baris["status_servis"]); ?>">
                        <?php echo htmlspecialchars($baris["status_servis"]); ?>
                    </span>
                </td>
                <td class="kanan">Rp <span class="rp"><?php echo (int) $baris["total"]; ?></span></td>
                <td><a href="detail_transaksi.php?id=<?php echo (int) $baris["id"]; ?>">Detail</a></td>
            </tr>
        <?php } ?>

        <tr>
            <th colspan="5" class="kanan">Jumlah total</th>
            <th class="kanan">
                Rp <span class="rp"><?php echo (int) $jumlah_total; ?></span>
            </th>
            <th></th>
        </tr>
    </table>

    <script src="js/validasi.js"></script>
</body>
</html>
