<?php
include '../config/koneksi.php';

$query = pg_query(
    $conn,
    "SELECT stok_log.*, produk.nama_produk
     FROM stok_log
     JOIN produk ON stok_log.id_produk = produk.id_produk
     ORDER BY stok_log.id_log DESC"
);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Stok</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/style.css?v=2" rel="stylesheet">
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="../index.php"><img src="../assets/logo-creativity-infinity.png" alt="Creativity Infinity" class="navbar-logo" width="36" height="36">Sistem Kasir</a>

        <div>
            <a href="../index.php" class="btn btn-outline-light btn-sm">Dashboard</a>
            <a href="../produk/index.php" class="btn btn-outline-light btn-sm">Produk</a>
            <a href="../transaksi/index.php" class="btn btn-outline-light btn-sm">Transaksi</a>
            <a href="../transaksi/laporan.php" class="btn btn-warning btn-sm">Laporan</a>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <div class="page-header">
        <div>
            <h3 class="page-title mb-1">Riwayat Stok</h3>
            <small class="text-muted">Catatan stok masuk dan stok keluar manual.</small>
        </div>

        <a href="index.php" class="btn btn-primary">Kelola Stok</a>
    </div>

    <div class="card content-card">
        <div class="card-body">

            <div class="table-responsive">
            <table class="table table-striped align-middle">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th>Tanggal</th>
                        <th>Produk</th>
                        <th>Tipe</th>
                        <th>Jumlah</th>
                        <th>Keterangan</th>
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
                            <td><?= htmlspecialchars($data['nama_produk']); ?></td>
                            <td>
                                <?php if ($data['tipe'] == 'stok_masuk') { ?>
                                    <span class="badge bg-success">Stok Masuk</span>
                                <?php } else { ?>
                                    <span class="badge bg-danger">Stok Keluar</span>
                                <?php } ?>
                            </td>
                            <td><?= $data['jumlah']; ?></td>
                            <td><?= htmlspecialchars($data['keterangan']); ?></td>
                        </tr>
                    <?php } ?>

                    <?php if (pg_num_rows($query) == 0) { ?>
                        <tr>
                            <td colspan="6" class="text-center">Belum ada riwayat stok.</td>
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
