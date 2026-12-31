<?php
// detail_transaksi.php - Detail satu nota: data utama dan rincian item
require_once "auth_petugas.php";
require_once "koneksi.php";

$status = $_GET["status"] ?? "";

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
if ($id === false || $id === null || $id < 1) {
    header("Location: data_transaksi.php?status=tidak_valid");
    exit;
}

// 1. Data utama transaksi
$sql = "SELECT t.id, t.tanggal, t.merk_laptop, t.keluhan, t.status_servis, t.total, "
     . "t.catatan_petugas, "
     . "p.nama AS pelanggan, p.no_hp, u.nama_lengkap AS petugas "
     . "FROM transaksi t "
     . "JOIN pelanggan p ON t.id_pelanggan = p.id "
     . "LEFT JOIN users u ON t.id_user = u.id "
     . "WHERE t.id = ?";

$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$trx = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);

if (!$trx) {
    header("Location: data_transaksi.php?status=tidak_valid");
    exit;
}

// 2. Rincian item transaksi
$sql = "SELECT d.id, i.nama_item, i.jenis, d.jumlah, d.harga_satuan, d.subtotal "
     . "FROM detail_transaksi d "
     . "JOIN item_servis i ON d.id_item = i.id "
     . "WHERE d.id_transaksi = ? ORDER BY d.id ASC";

$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$rincian = mysqli_stmt_get_result($stmt);
$jml_item = mysqli_num_rows($rincian);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nota Servis #<?php echo (int) $trx["id"]; ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php require_once "menu.php"; ?>

    <h2>Nota Servis #<?php echo (int) $trx["id"]; ?></h2>

    <a class="tombol sekunder" href="data_transaksi.php">Kembali ke Riwayat</a>

    <table class="info">
        <tr>
            <td>Tanggal</td>
            <td>: <?php echo htmlspecialchars($trx["tanggal"]); ?></td>
        </tr>
        <tr>
            <td>Pelanggan</td>
            <td>: <?php echo htmlspecialchars($trx["pelanggan"]); ?>
                (<?php echo htmlspecialchars($trx["no_hp"]); ?>)
            </td>
        </tr>
        <tr>
            <td>Laptop</td>
            <td>: <?php echo htmlspecialchars($trx["merk_laptop"]); ?></td>
        </tr>
        <tr>
            <td>Keluhan</td>
            <td>: <?php echo nl2br(htmlspecialchars($trx["keluhan"])); ?></td>
        </tr>
        <tr>
            <td>Petugas</td>
            <td>: <?php echo htmlspecialchars($trx["petugas"] ?? "Belum ditangani petugas"); ?></td>
        </tr>
        <tr>
            <td>Status</td>
            <td>:
                <span class="badge <?php echo htmlspecialchars($trx["status_servis"]); ?>">
                    <?php echo htmlspecialchars($trx["status_servis"]); ?>
                </span>
            </td>
        </tr>
    </table>

    <h3>Rincian Item</h3>

    <?php if ($jml_item === 0) { ?>
        <p>Belum ada item pada transaksi ini.</p>
    <?php } else { ?>

        <table>
            <tr>
                <th>No</th>
                <th>Item</th>
                <th>Jenis</th>
                <th class="kanan">Harga</th>
                <th class="kanan">Jumlah</th>
                <th class="kanan">Subtotal</th>
            </tr>

            <?php
            $no = 1;
            while ($d = mysqli_fetch_assoc($rincian)) {
            ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo htmlspecialchars($d["nama_item"]); ?></td>
                    <td><?php echo htmlspecialchars($d["jenis"]); ?></td>
                    <td class="kanan">
                        Rp <span class="rp"><?php echo (int) $d["harga_satuan"]; ?></span>
                    </td>
                    <td class="kanan"><?php echo (int) $d["jumlah"]; ?></td>
                    <td class="kanan">
                        Rp <span class="rp"><?php echo (int) $d["subtotal"]; ?></span>
                    </td>
                </tr>
            <?php } ?>

            <tr>
                <th colspan="5" class="kanan">TOTAL</th>
                <th class="kanan">
                    Rp <span class="rp"><?php echo (int) $trx["total"]; ?></span>
                </th>
            </tr>
        </table>

    <?php } ?>

    <script src="js/validasi.js"></script>
</body>
</html>
