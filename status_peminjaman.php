<?php
$nama_anggota = "Budi Santoso";
$total_pinjaman = 2; // Ganti angka iki kanggo ngetes logic
$buku_terlambat = 1;
$hari_keterlambatan = 5;

// Logic IF-ELSEIF-ELSE
$denda = $buku_terlambat * $hari_keterlambatan * 1000;
$denda = ($denda > 50000) ? 50000 : $denda;

$bisa_pinjam = true;
$pesan = "Status: Anggota dapat meminjam buku.";

if ($buku_terlambat > 0) {
    $bisa_pinjam = false;
    $pesan = "Status: Tidak bisa pinjam, ada buku terlambat!";
} elseif ($total_pinjaman >= 3) {
    $bisa_pinjam = false;
    $pesan = "Status: Tidak bisa pinjam, kuota penuh (3 buku)!";
}

// Logic SWITCH
switch (true) {
    case ($total_pinjaman > 15): $level = "Gold"; break;
    case ($total_pinjaman >= 6): $level = "Silver"; break;
    default: $level = "Bronze"; break;
}
?>
<!DOCTYPE html>
<html>
<head><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="p-4">
    <h3>Data: <?php echo $nama_anggota; ?> (Level: <?php echo $level; ?>)</h3>
    <div class="alert <?php echo $bisa_pinjam ? 'alert-success' : 'alert-danger'; ?>">
        <?php echo $pesan; ?>
    </div>
    <p>Total Denda: Rp <?php echo number_format($denda); ?></p>
</body>
</html>