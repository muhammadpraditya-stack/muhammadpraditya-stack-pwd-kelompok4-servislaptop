<?php
// data_transaksi.php - Riwayat transaksi (JOIN)
require_once "auth_petugas.php";
require_once "koneksi.php";

$status = $_GET["status"] ?? "";
$filter = trim($_GET["filter"] ?? "");
$dari = trim($_GET["dari"] ?? "");
$sampai = trim($_GET["sampai"] ?? "");

// Bila filter kosong, pakai rentang tanggal yang sangat lebar
$tgl_awal = ($dari !== "") ? $dari : "1000-01-01";
$tgl_akhir = ($sampai !== "") ? $sampai : "9999-12-31";

// Pesanan dari pelanggan yang belum diterima petugas
$r = mysqli_query($koneksi, "SELECT COUNT(*) AS n FROM transaksi WHERE status_servis = 'Menunggu'");
$jml_menunggu = (int) mysqli_fetch_assoc($r)["n"];

// LEFT JOIN users: pesanan pelanggan belum punya petugas (id_user kosong)
// Filter status: bila kosong, semua status ditampilkan
$sql = "SELECT t.id, t.tanggal, p.nama AS pelanggan, t.merk_laptop, "
     . "u.nama_lengkap AS petugas, t.status_servis, t.total "
     . "FROM transaksi t "
     . "JOIN pelanggan p ON t.id_pelanggan = p.id "
     . "LEFT JOIN users u ON t.id_user = u.id "
     . "WHERE DATE(t.tanggal) BETWEEN ? AND ? "
     . "AND (? = '' OR t.status_servis = ?) "
     . "ORDER BY t.id DESC";

$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, "ssss", $tgl_awal, $tgl_akhir, $filter, $filter);
mysqli_stmt_execute($stmt);

$hasil = mysqli_stmt_get_result($stmt);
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

    <?php if ($status === "tidak_valid") { ?>
        <p class="gagal">Transaksi tidak valid atau tidak ditemukan.</p>
    <?php } ?>

    <?php if ($jml_menunggu > 0 && $filter !== "Menunggu") { ?>
        <p class="catatan">
            Ada <strong><?php echo $jml_menunggu; ?></strong> pesanan
            pelanggan yang menunggu konfirmasi.
            <a href="data_transaksi.php?filter=Menunggu">Lihat pesanan masuk</a>
        </p>
    <?php } ?>

    <form method="get" action="data_transaksi.php" class="filter">
        <div>
            <label for="dari">Dari tanggal</label>
            <input type="date" id="dari" name="dari"
                   value="<?php echo htmlspecialchars($dari); ?>">
        </div>

        <div>
            <label for="sampai">Sampai tanggal</label>
            <input type="date" id="sampai" name="sampai"
                   value="<?php echo htmlspecialchars($sampai); ?>">
        </div>

        <div>
            <label for="filter">Status</label>
            <select id="filter" name="filter">
                <option value="">Semua status</option>
                <option value="Menunggu" <?php if ($filter === "Menunggu") { echo "selected"; } ?>>Menunggu</option>
                <option value="Diterima" <?php if ($filter === "Diterima") { echo "selected"; } ?>>Diterima</option>
                <option value="Diproses" <?php if ($filter === "Diproses") { echo "selected"; } ?>>Diproses</option>
                <option value="Selesai" <?php if ($filter === "Selesai") { echo "selected"; } ?>>Selesai</option>
                <option value="Diambil" <?php if ($filter === "Diambil") { echo "selected"; } ?>>Diambil</option>
                <option value="Dibatalkan" <?php if ($filter === "Dibatalkan") { echo "selected"; } ?>>Dibatalkan</option>
            </select>
        </div>

        <button type="submit">Filter</button>
        <a class="tombol sekunder" href="data_transaksi.php" style="margin:0">Reset</a>
    </form>

    <p>Jumlah data: <?php echo $jumlah; ?></p>

    <table>
        <tr>
            <th>No. Nota</th>
            <th>Tanggal</th>
            <th>Pelanggan</th>
            <th>Laptop</th>
            <th>Petugas</th>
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
                <td><?php echo htmlspecialchars($baris["petugas"] ?? "-"); ?></td>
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
            <th colspan="6" class="kanan">Jumlah total</th>
            <th class="kanan">
                Rp <span class="rp"><?php echo (int) $jumlah_total; ?></span>
            </th>
            <th></th>
        </tr>
    </table>

    <script src="js/validasi.js"></script>
</body>
</html>