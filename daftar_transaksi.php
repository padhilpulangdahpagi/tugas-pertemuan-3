<!DOCTYPE html>
<html lang="id">
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
    <div class="container">
        <h1>Daftar Transaksi Peminjaman</h1>
        <table class="table table-bordered">
            <thead>
                <tr><th>No</th><th>ID</th><th>Peminjam</th><th>Buku</th><th>Status</th></tr>
            </thead>
            <tbody>
                <?php
                for ($i = 1; $i <= 10; $i++) {
                    if ($i > 8) break;      // Stop di transaksi 8
                    if ($i % 2 == 0) continue; // Skip transaksi genap

                    $id = "TRX-" . str_pad($i, 4, "0", STR_PAD_LEFT);
                    $status = ($i % 3 == 0) ? "Dikembalikan" : "Dipinjam";
                    $badge = ($status == "Dikembalikan") ? "bg-success" : "bg-warning";
                    
                    echo "<tr>
                        <td>$i</td>
                        <td>$id</td>
                        <td>Anggota $i</td>
                        <td>Buku Vol. $i</td>
                        <td><span class='badge $badge'>$status</span></td>
                    </tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>