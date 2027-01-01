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

// 3. Daftar item untuk dropdown tambah item
$daftar_item = mysqli_query($koneksi, "SELECT id, nama_item, jenis, harga, stok FROM item_servis ORDER BY jenis ASC, nama_item ASC");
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

    <?php if ($trx["status_servis"] === "Menunggu") { ?>
        <form action="proses_terima.php" method="post" class="no-print">
            <input type="hidden" name="id" value="<?php echo (int) $trx["id"]; ?>">
            <button type="submit">Terima Pesanan</button>
        </form>
    <?php } ?>

<h3>Ubah Status Servis</h3>

<form action="proses_status.php" method="post" class="kartu no-print">
    <input type="hidden" name="id" value="<?php echo (int) $trx["id"]; ?>">

    <label for="status_servis">Ubah status servis</label>
    <select id="status_servis" name="status_servis">
        <option value="Menunggu" <?php if ($trx["status_servis"] === "Menunggu") { echo "selected"; } ?>>Menunggu</option>
        <option value="Diterima" <?php if ($trx["status_servis"] === "Diterima") { echo "selected"; } ?>>Diterima</option>
        <option value="Diproses" <?php if ($trx["status_servis"] === "Diproses") { echo "selected"; } ?>>Diproses</option>
        <option value="Selesai" <?php if ($trx["status_servis"] === "Selesai") { echo "selected"; } ?>>Selesai</option>
        <option value="Diambil" <?php if ($trx["status_servis"] === "Diambil") { echo "selected"; } ?>>Diambil</option>
        <option value="Dibatalkan" <?php if ($trx["status_servis"] === "Dibatalkan") { echo "selected"; } ?>>Dibatalkan</option>
    </select>

    <button type="submit">Simpan Status</button>
</form>

<form action="proses_catatan.php" method="post" class="kartu no-print">
    <input type="hidden" name="id" value="<?php echo (int) $trx["id"]; ?>">

    <label for="catatan_petugas">Catatan untuk pelanggan</label>
    <textarea id="catatan_petugas" name="catatan_petugas" rows="3"
        maxlength="500"
        placeholder="Contoh: menunggu sparepart datang, estimasi 2 hari"><?php echo htmlspecialchars($trx["catatan_petugas"] ?? ""); ?></textarea>

    <button type="submit">Simpan Catatan</button>
</form>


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

<h3>Tambah Jasa / Sparepart</h3>

<form action="proses_detail.php" method="post" class="form-validasi lebar">

    <input type="hidden" name="id_transaksi"
           value="<?php echo (int) $trx["id"]; ?>">

    <label for="id_item">Item (Jasa / Sparepart)</label>
    <select id="id_item" name="id_item" data-wajib="Item wajib dipilih.">
        <option value="" data-harga="0" data-jenis="">-- Pilih Item --</option>

        <?php while ($i = mysqli_fetch_assoc($daftar_item)) { ?>
            <option value="<?php echo (int) $i["id"]; ?>"
                data-harga="<?php echo (int) $i["harga"]; ?>"
                data-jenis="<?php echo htmlspecialchars($i["jenis"]); ?>"
                data-stok="<?php echo (int) $i["stok"]; ?>">
                <?php echo htmlspecialchars($i["nama_item"]); ?>
                (<?php echo htmlspecialchars($i["jenis"]); ?> - Rp <?php echo (int) $i["harga"]; ?>)
            </option>
        <?php } ?>
    </select>

    <span id="info_stok"></span>

    <label for="jumlah">Jumlah</label>
    <input type="number" id="jumlah" name="jumlah" value="1" style="width: 120px;" data-wajib="Jumlah wajib diisi." data-angka data-min="1" data-min-pesan="Jumlah tidak boleh nol.">

    <p>Subtotal: <span class="estimasi" id="preview_subtotal">Rp 0</span></p>

    <button type="submit">Tambah Item</button>
</form>

    <script src="js/validasi.js"></script>
</body>
</html>
