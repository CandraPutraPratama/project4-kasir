<?php
include '../config/koneksi.php';

$query = pg_query($conn, "SELECT * FROM produk ORDER BY nama_produk ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Stok</title>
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
            <a href="../stok/index.php" class="btn btn-outline-light btn-sm">Stok</a>
            <a href="../transaksi/index.php" class="btn btn-outline-light btn-sm">Transaksi</a>
            <a href="../transaksi/laporan.php" class="btn btn-warning btn-sm">Laporan</a>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <div class="page-header">
        <div>
            <h3 class="page-title mb-1">Kelola Stok</h3>
            <small class="text-muted">Tambah atau kurangi stok produk secara manual.</small>
        </div>

        <a href="riwayat.php" class="btn btn-secondary">Riwayat Stok</a>
    </div>

    <div class="card content-card">
        <div class="card-body">

            <div class="table-responsive">
            <table class="table table-striped align-middle">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th>Nama Produk</th>
                        <th>Harga</th>
                        <th>Stok Saat Ini</th>
                        <th width="25%">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php
                    $no = 1;
                    while ($data = pg_fetch_assoc($query)) {
                    ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= htmlspecialchars($data['nama_produk']); ?></td>
                            <td>Rp <?= number_format($data['harga'], 0, ',', '.'); ?></td>
                            <td>
                                <?php if ($data['stok'] <= 5) { ?>
                                    <span class="badge bg-danger badge-stock"><?= $data['stok']; ?> Stok Rendah</span>
                                <?php } else { ?>
                                    <span class="badge bg-success badge-stock"><?= $data['stok']; ?> Tersedia</span>
                                <?php } ?>
                            </td>
                            <td>
                                <div class="action-row">
                                <a href="tambah.php?id=<?= $data['id_produk']; ?>&tipe=masuk" class="btn btn-success btn-sm">
                                    Stok Masuk
                                </a>

                                <a href="tambah.php?id=<?= $data['id_produk']; ?>&tipe=keluar" class="btn btn-danger btn-sm">
                                    Stok Keluar
                                </a>
                                </div>
                            </td>
                        </tr>
                    <?php } ?>

                    <?php if (pg_num_rows($query) == 0) { ?>
                        <tr>
                            <td colspan="5" class="text-center">Belum ada data produk.</td>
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
