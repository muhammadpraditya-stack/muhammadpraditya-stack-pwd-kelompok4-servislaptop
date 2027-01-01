<?php
require_once "auth_petugas.php";
require_once "koneksi.php";
$status = $_GET["status"] ?? "";
$sql = "SELECT id, nama, no_hp, alamat FROM pelanggan ORDER BY id DESC";
$hasil = mysqli_query($koneksi, $sql);
$jumlah = mysqli_num_rows($hasil);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Data Pelanggan</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php require_once "menu.php"; ?>
<h2>Data Pelanggan</h2>
<a class="tombol" href="form_pelanggan.php">Tambah Pelanggan</a>
<?php if ($status === "sukses") { ?>
<p class="sukses">Data pelanggan berhasil disimpan.</p>
<?php } elseif ($status === "diubah") { ?>
<p class="sukses">Data pelanggan berhasil diubah.</p>
<?php } elseif ($status === "terhapus") { ?>
<p class="sukses">Data pelanggan berhasil dihapus.</p>
<?php } elseif ($status === "dipakai") { ?>
<p class="gagal">Pelanggan tidak dapat dihapus karena sudah dipakai pada 
transaksi.</p>
<?php } elseif ($status === "tidak_valid") { ?>
<p class="gagal">Data tidak valid atau tidak ditemukan.</p>
<?php } ?>
<p>Jumlah data: <?php echo $jumlah; ?></p>
<table>
<tr>
<th>No</th>
<th>Nama</th>
<th>Nomor HP</th>
<th>Alamat</th>
<th>Aksi</th>
</tr>
<?php $no = 1; while ($baris = mysqli_fetch_assoc($hasil)) { ?>
<tr>
<td><?php echo $no++; ?></td>
<td><?php echo htmlspecialchars($baris["nama"]); ?></td>
<td><?php echo htmlspecialchars($baris["no_hp"]); ?></td>
<td><?php echo htmlspecialchars($baris["alamat"]); ?></td>
<td>
<a href="edit_pelanggan.php?id=<?php echo (int) $baris["id"]; ?
>">Edit</a>
<form class="inline" action="hapus_pelanggan.php" method="post"
onsubmit="return confirm('Yakin ingin menghapus data ini?');">
<input type="hidden" name="id" value="<?php echo (int) 
$baris["id"]; ?>">
<button type="submit">Hapus</button>
</form>
 [auth_petugas]
            </td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>