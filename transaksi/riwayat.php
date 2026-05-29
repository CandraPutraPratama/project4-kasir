<?php
include '../config/koneksi.php';

$query = pg_query($conn, "SELECT * FROM transaksi ORDER BY id_transaksi DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Transaksi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/style.css?v=2" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="../index.php"><img src="../assets/logo-creativity-infinity.png" alt="Creativity Infinity" class="navbar-logo" width="36" height="36">Sistem Kasir</a>

        <div>
            <a href="../index.php" class="btn btn-outline-light btn-sm">Dashboard</a>
            <a href="../produk/index.php" class="btn btn-outline-light btn-sm">Produk</a>
            <a href="../stok/index.php" class="btn btn-outline-light btn-sm">Stok</a>
            <a href="index.php" class="btn btn-outline-light btn-sm">Transaksi</a>
            <a href="laporan.php" class="btn btn-warning btn-sm">Laporan</a>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <div class="page-header">
        <div>
            <h3 class="page-title mb-1">Riwayat Transaksi</h3>
            <small class="text-muted">Daftar transaksi penjualan yang sudah tersimpan.</small>
        </div>

        <a href="laporan.php" class="btn btn-warning">Laporan Penjualan</a>
    </div>

    <div class="card content-card">
        <div class="card-body">

            <div class="table-responsive">
            <table class="table table-striped align-middle">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th>Tanggal</th>
                        <th>Total</th>
                        <th>Bayar</th>
                        <th>Kembalian</th>
                        <th width="15%">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php
                    $no = 1;
                    while ($data = pg_fetch_assoc($query)) {
                    ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= date('d-m-Y H:i', strtotime($data['tanggal'])); ?></td>
                            <td>Rp <?= number_format($data['total'], 0, ',', '.'); ?></td>
                            <td>Rp <?= number_format($data['bayar'], 0, ',', '.'); ?></td>
                            <td>Rp <?= number_format($data['kembalian'], 0, ',', '.'); ?></td>
                            <td>
                                <a href="detail.php?id=<?= $data['id_transaksi']; ?>" 
                                   class="btn btn-info btn-sm">
                                   Detail
                                </a>
                            </td>
                        </tr>
                    <?php } ?>

                    <?php if (pg_num_rows($query) == 0) { ?>
                        <tr>
                            <td colspan="6" class="text-center">
                                Belum ada transaksi.
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
            </div>

            <div class="mt-3">
                <a href="../index.php" class="btn btn-secondary">Kembali</a>
            </div>

        </div>
    </div>
</div>

</body>
</html>
