<?php
require_once "auth_petugas.php";
require_once "koneksi.php";

$status = $_GET["status"] ?? "";

$sql = "SELECT id, nama_item, jenis, harga, stok FROM item_servis ORDER BY jenis ASC, nama_item ASC";
$hasil = mysqli_query($koneksi, $sql);
$jumlah = mysqli_num_rows($hasil);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Item Servis</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php require_once "menu.php"; ?>
    <h2>Item Servis (Jasa dan Sparepart)</h2>
    <a class="tombol" href="form_item.php">Tambah Item</a>

    <?php if ($status === "sukses") { ?>
        <p class="sukses">Item servis berhasil disimpan.</p>
    <?php } elseif ($status === "diubah") { ?>
        <p class="sukses">Item servis berhasil diubah.</p>
    <?php } elseif ($status === "terhapus") { ?>
        <p class="sukses">Item servis berhasil dihapus.</p>
    <?php } elseif ($status === "dipakai") { ?>
        <p class="gagal">Item tidak dapat dihapus karena sudah dipakai pada transaksi.</p>
    <?php } elseif ($status === "tidak_valid") { ?>
        <p class="gagal">Data tidak valid atau tidak ditemukan.</p>
    <?php } ?>

    <p>Jumlah data: <?php echo $jumlah; ?></p>
    <table>
        <tr>
            <th>No</th>
            <th>Nama Item</th>
            <th>Jenis</th>
            <th>Harga</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>
        <?php $no = 1; while ($baris = mysqli_fetch_assoc($hasil)) { ?>
        <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo htmlspecialchars($baris["nama_item"]); ?></td>
            <td><?php echo htmlspecialchars($baris["jenis"]); ?></td>
            <td class="kanan">Rp <?php echo number_format($baris["harga"], 0, ",", "."); ?></td>
            <td class="kanan"><?php echo ($baris["jenis"] === "Sparepart") ? (int) $baris["stok"] : "-"; ?></td>
            <td>
                <a href="edit_item.php?id=<?php echo (int) $baris["id"]; ?>">Edit</a>
                <form class="inline" action="hapus_item.php" method="post"
                      onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                    <input type="hidden" name="id" value="<?php echo (int) $baris["id"]; ?>">
                    <button type="submit">Hapus</button>
                </form>
            </td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>
