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
    <link href="../assets/style.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="../index.php">Project 4 - Sistem Kasir</a>
    </div>
</nav>

<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h3 class="page-title mb-0">Riwayat Transaksi</h3>
        <small class="text-muted">Daftar transaksi penjualan yang sudah tersimpan</small>
    </div>

    <a href="laporan.php" class="btn btn-warning">Laporan Penjualan</a>

    <div class="card content-card">
        <div class="card-body">

            <table class="table table-bordered table-striped align-middle">
                <thead class="table-dark">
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

            <a href="../index.php" class="btn btn-secondary">Kembali</a>

        </div>
    </div>
</div>

</body>
</html>