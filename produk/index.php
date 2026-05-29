<?php
include '../config/koneksi.php';

$keyword = $_GET['keyword'] ?? '';

if (!empty($keyword)) {
    $query = pg_query_params(
        $conn,
        "SELECT * FROM produk 
         WHERE nama_produk ILIKE $1 
         ORDER BY id_produk DESC",
        array('%' . $keyword . '%')
    );
} else {
    $query = pg_query($conn, "SELECT * FROM produk ORDER BY id_produk DESC");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/style.css?v=2" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="../index.php"><img src="../assets/logo-creativity-infinity.png" alt="Creativity Infinity" class="navbar-logo" width="36" height="36">Sistem Kasir</a>

        <div>
            <a href="../index.php" class="btn btn-outline-light btn-sm">Dashboard</a>
            <a href="../stok/index.php" class="btn btn-outline-light btn-sm">Stok</a>
            <a href="../transaksi/index.php" class="btn btn-outline-light btn-sm">Transaksi</a>
            <a href="../transaksi/laporan.php" class="btn btn-warning btn-sm">Laporan</a>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <div class="page-header">
        <div>
            <h3 class="page-title mb-1">Data Produk</h3>
            <small class="text-muted">Kelola data produk, harga, dan stok barang.</small>
        </div>
        <a href="tambah.php" class="btn btn-primary">Tambah Produk</a>
    </div>

    <div class="card content-card mb-3">
        <div class="card-body">
            <form method="GET" class="row g-2">
                <div class="col-md-9">
                    <input type="text"
                        name="keyword"
                        class="form-control"
                        placeholder="Cari nama produk..."
                        value="<?= htmlspecialchars($keyword); ?>">
                </div>

                <div class="col-md-3">
                    <div class="action-row">
                        <button type="submit" class="btn btn-primary">Cari</button>
                        <a href="index.php" class="btn btn-secondary">Reset</a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <?php if (!empty($keyword)) { ?>
        <div class="alert alert-info">
            Hasil pencarian untuk: <strong><?= htmlspecialchars($keyword); ?></strong>
        </div>
    <?php } ?>

    <div class="card content-card">
        <div class="card-body">

            <div class="table-responsive">
            <table class="table table-striped align-middle">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th>Nama Produk</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th width="20%">Aksi</th>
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
                                <a href="edit.php?id=<?= $data['id_produk']; ?>" class="btn btn-warning btn-sm">Edit</a>
                                <a href="hapus.php?id=<?= $data['id_produk']; ?>" 
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Yakin mau hapus produk ini?')">
                                   Hapus
                                </a>
                                </div>
                            </td>
                        </tr>
                    <?php } ?>

                    <?php if (pg_num_rows($query) == 0) { ?>
                        <tr>
                            <td colspan="5" class="text-center">
                                <?php if (!empty($keyword)) { ?>
                                    Produk dengan kata kunci <strong><?= htmlspecialchars($keyword); ?></strong> tidak ditemukan.
                                <?php } else { ?>
                                    Belum ada data produk.
                                <?php } ?>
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
