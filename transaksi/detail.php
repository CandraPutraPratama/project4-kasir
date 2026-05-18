<?php
include '../config/koneksi.php';

$id_transaksi = $_GET['id'];

$query_transaksi = pg_query_params(
    $conn,
    "SELECT * FROM transaksi WHERE id_transaksi = $1",
    array($id_transaksi)
);

$transaksi = pg_fetch_assoc($query_transaksi);

if (!$transaksi) {
    echo "<script>
            alert('Transaksi tidak ditemukan!');
            window.location='riwayat.php';
          </script>";
    exit;
}

$query_detail = pg_query_params(
    $conn,
    "SELECT detail_transaksi.*, produk.nama_produk, produk.harga
     FROM detail_transaksi
     JOIN produk ON detail_transaksi.id_produk = produk.id_produk
     WHERE detail_transaksi.id_transaksi = $1",
    array($id_transaksi)
);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Transaksi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/style.css" rel="stylesheet">

    <style>
        @media print {
            .no-print {
                display: none;
            }

            body {
                background: white;
            }

            .card {
                border: none;
                box-shadow: none;
            }
        }
    </style>
</head>

<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark no-print">
    <div class="container">
        <a class="navbar-brand" href="../index.php">Project 4 - Sistem Kasir</a>
    </div>
</nav>

<div class="container mt-4">
    <div class="card content-card">
        <div class="card-body">

            <h3 class="text-center page-title">Struk Transaksi</h3>
            <hr>

            <p>
                <strong>ID Transaksi:</strong> <?= $transaksi['id_transaksi']; ?><br>
                <strong>Tanggal:</strong> <?= date('d-m-Y H:i', strtotime($transaksi['tanggal'])); ?>
            </p>

            <table class="table table-bordered align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Produk</th>
                        <th>Harga</th>
                        <th>Jumlah</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>

                <tbody>
                    <?php
                    $no = 1;
                    while ($detail = pg_fetch_assoc($query_detail)) {
                    ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= htmlspecialchars($detail['nama_produk']); ?></td>
                            <td>Rp <?= number_format($detail['harga'], 0, ',', '.'); ?></td>
                            <td><?= $detail['jumlah']; ?></td>
                            <td>Rp <?= number_format($detail['subtotal'], 0, ',', '.'); ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>

            <div class="text-end">
                <p><strong>Total:</strong> Rp <?= number_format($transaksi['total'], 0, ',', '.'); ?></p>
                <p><strong>Bayar:</strong> Rp <?= number_format($transaksi['bayar'], 0, ',', '.'); ?></p>
                <p><strong>Kembalian:</strong> Rp <?= number_format($transaksi['kembalian'], 0, ',', '.'); ?></p>
            </div>

            <div class="no-print">
                <button onclick="window.print()" class="btn btn-primary">Print Struk</button>
                <a href="riwayat.php" class="btn btn-secondary">Riwayat</a>
                <a href="index.php" class="btn btn-success">Transaksi Baru</a>
            </div>

        </div>
    </div>
</div>

</body>
</html>