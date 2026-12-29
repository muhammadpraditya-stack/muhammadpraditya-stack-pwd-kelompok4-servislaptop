<?php // menu.php - Menu PETUGAS. Dipanggil setelah require_once "auth_petugas.php"; 
?>
<div class="menu">
<div class="menu-link">
<a href="data_transaksi.php">Riwayat Transaksi</a>
<a href="data_transaksi.php?filter=Menunggu">Pesanan Masuk</a>
<a href="form_transaksi.php">Transaksi Baru</a>
<a href="data_pelanggan.php">Pelanggan</a>
<a href="data_item.php">Item Servis</a>
</div>
<div class="menu-user">
<span>Halo, <strong><?php echo htmlspecialchars($_SESSION["nama_lengkap"]); 
?></strong> (Petugas)</span>
<form action="logout.php" method="post" class="inline"
onsubmit="return confirm('Yakin ingin logout?');">
<button type="submit" class="kecil sekunder">Logout</button>
</form>
</div>
</div>