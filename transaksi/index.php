<?php
include '../config/koneksi.php';

$query_produk = pg_query($conn, "SELECT * FROM produk WHERE stok > 0 ORDER BY nama_produk ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Transaksi Baru</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/style.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="../index.php">Project 4 - Sistem Kasir</a>
    </div>
</nav>

<div class="mb-3">
    <h3 class="page-title mb-0">Transaksi Baru</h3>
    <small class="text-muted">Pilih produk, masukkan jumlah beli, lalu simpan transaksi</small>

    <div class="card content-card">
        <div class="card-body">

            <form action="simpan.php" method="POST">
                <table class="table table-bordered align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th width="5%">Pilih</th>
                            <th>Nama Produk</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th width="20%">Jumlah Beli</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php while ($produk = pg_fetch_assoc($query_produk)) { ?>
                            <tr>
                                <td class="text-center">
                                    <input type="checkbox" 
                                           name="id_produk[]" 
                                           value="<?= $produk['id_produk']; ?>">
                                </td>

                                <td><?= htmlspecialchars($produk['nama_produk']); ?></td>

                                <td>
                                    Rp <?= number_format($produk['harga'], 0, ',', '.'); ?>
                                </td>

                                <td><?= $produk['stok']; ?></td>

                                <td>
                                    <input type="number" 
                                           name="jumlah[<?= $produk['id_produk']; ?>]" 
                                           class="form-control" 
                                           min="1" 
                                           max="<?= $produk['stok']; ?>"
                                           placeholder="0">
                                </td>
                            </tr>
                        <?php } ?>

                        <?php if (pg_num_rows($query_produk) == 0) { ?>
                            <tr>
                                <td colspan="5" class="text-center">
                                    Tidak ada produk yang stoknya tersedia.
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>

                <div class="mb-3">
                    <label class="form-label">Uang Bayar</label>
                    <input type="number" name="bayar" class="form-control" required min="0">
                </div>

                <button type="submit" class="btn btn-success">Simpan Transaksi</button>
                <a href="../index.php" class="btn btn-secondary">Kembali</a>
            </form>

        </div>
    </div>
</div>

</body>
</html>