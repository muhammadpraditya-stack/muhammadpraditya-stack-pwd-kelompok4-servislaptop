<?php
// test_koneksi.php - Menguji koneksi ke db_servis_laptop
require_once "koneksi.php";
$versi_server = mysqli_get_server_info($koneksi);
mysqli_close($koneksi);
?>
<!DOCTYPE html>
<html lang="id">
    <head>
<meta charset="UTF-8">
<title>Tes Koneksi Database</title>
<link rel="stylesheet" href="css/style.css">
    </head>
        <body>
            <h2>Tes Koneksi Database</h2>
            <p class="sukses">Koneksi ke MySQL berhasil.</p>
            <p>Host : <?php echo htmlspecialchars($host); ?></p>
            <p>Database : <?php echo htmlspecialchars($database); ?></p>
            <p>Versi server : <?php echo htmlspecialchars($versi_server); ?></p>
        </body>
</html>