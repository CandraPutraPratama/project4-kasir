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
    <link href="../assets/style.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="../index.php">Project 4 - Sistem Kasir</a>
    </div>
</nav>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="page-title mb-0">Data Produk</h3>
        <small class="text-muted">Kelola data produk, harga dan stok barang</small>
        <a href="tambah.php" class="btn btn-primary">+ Tambah Produk</a>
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
                    <button type="submit" class="btn btn-primary">Cari</button>
                    <a href="index.php" class="btn btn-secondary">Reset</a>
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

            <table class="table table-bordered table-striped align-middle">
                <thead class="table-dark">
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
                                    <span class="badge bg-danger badge-stock"><?= $data['stok']; ?>Stok Rendah</span>
                                <?php } else { ?>
                                    <span class="badge bg-success badge-stock"><?= $data['stok']; ?>Tersedia</span>
                                <?php } ?>
                            </td>
                            <td>
                                <a href="edit.php?id=<?= $data['id_produk']; ?>" class="btn btn-warning btn-sm">Edit</a>
                                <a href="hapus.php?id=<?= $data['id_produk']; ?>" 
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Yakin mau hapus produk ini?')">
                                   Hapus
                                </a>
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

            <a href="../index.php" class="btn btn-secondary">Kembali</a>

        </div>
    </div>
</div>

</body>
</html>