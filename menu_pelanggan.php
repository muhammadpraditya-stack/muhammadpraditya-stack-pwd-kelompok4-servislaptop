<?php // menu_pelanggan.php - Menu PELANGGAN. Dipanggil setelah require_once 
"auth_pelanggan.php"; ?>
<div class="menu">
<div class="menu-link">
<a href="beranda_pelanggan.php">Beranda</a>
<a href="pesan_servis.php">Pesan Servis</a>
<a href="pesanan_saya.php">Pesanan Saya</a>
</div>
<div class="menu-user">
<span>Halo, <strong><?php echo htmlspecialchars($_SESSION["nama_lengkap"]); 
?></strong></span>
<form action="logout.php" method="post" class="inline"
onsubmit="return confirm('Yakin ingin logout?');">
<button type="submit" class="kecil sekunder">Logout</button>
</form>
</div>
</div>