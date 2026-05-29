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
    <link href="../assets/style.css?v=2" rel="stylesheet">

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
        <a class="navbar-brand" href="../index.php"><img src="../assets/logo-creativity-infinity.png" alt="Creativity Infinity" class="navbar-logo" width="36" height="36">Sistem Kasir</a>

        <div>
            <a href="../index.php" class="btn btn-outline-light btn-sm">Dashboard</a>
            <a href="riwayat.php" class="btn btn-outline-light btn-sm">Riwayat</a>
            <a href="laporan.php" class="btn btn-warning btn-sm">Laporan</a>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <div class="card content-card">
        <div class="card-body">

            <div class="text-center mb-4">
                <h3 class="page-title mb-1">Struk Transaksi</h3>
                <small class="text-muted">Detail pembayaran dan produk yang dibeli.</small>
            </div>

            <div class="summary-strip mb-3">
                <div class="summary-item">
                    <span>ID Transaksi</span>
                    <strong><?= $transaksi['id_transaksi']; ?></strong>
                </div>
                <div class="summary-item">
                    <span>Tanggal</span>
                    <strong><?= date('d-m-Y H:i', strtotime($transaksi['tanggal'])); ?></strong>
                </div>
            </div>

            <div class="table-responsive">
            <table class="table align-middle">
                <thead>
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
            </div>

            <div class="receipt-total mt-3">
                <p><span>Total</span> <strong>Rp <?= number_format($transaksi['total'], 0, ',', '.'); ?></strong></p>
                <p><span>Bayar</span> <strong>Rp <?= number_format($transaksi['bayar'], 0, ',', '.'); ?></strong></p>
                <p><span>Kembalian</span> <strong>Rp <?= number_format($transaksi['kembalian'], 0, ',', '.'); ?></strong></p>
            </div>

            <div class="no-print action-row mt-3">
                <button onclick="window.print()" class="btn btn-primary">Print Struk</button>
                <a href="riwayat.php" class="btn btn-secondary">Riwayat</a>
                <a href="index.php" class="btn btn-success">Transaksi Baru</a>
            </div>

        </div>
    </div>
</div>

</body>
</html>
