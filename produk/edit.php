<?php
include '../config/koneksi.php';

$id_produk = $_GET['id'];

$query = pg_query_params(
    $conn,
    "SELECT * FROM produk WHERE id_produk = $1",
    array($id_produk)
);

$data = pg_fetch_assoc($query);

if (!$data) {
    echo "<script>
            alert('Data produk tidak ditemukan!');
            window.location='index.php';
          </script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/style.css?v=2" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="../index.php"><img src="../assets/logo-creativity-infinity.png" alt="Creativity Infinity" class="navbar-logo" width="36" height="36">Sistem Kasir</a>

        <div>
            <a href="../index.php" class="btn btn-outline-light btn-sm">Dashboard</a>
            <a href="index.php" class="btn btn-outline-light btn-sm">Produk</a>
            <a href="../stok/index.php" class="btn btn-outline-light btn-sm">Stok</a>
            <a href="../transaksi/index.php" class="btn btn-outline-light btn-sm">Transaksi</a>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <div class="page-header">
        <div>
            <h3 class="page-title mb-1">Edit Produk</h3>
            <small class="text-muted">Perbarui nama, harga, atau stok awal produk.</small>
        </div>
    </div>

    <div class="card content-card">
        <div class="card-body">

            <form action="update.php" method="POST">
                <input type="hidden" name="id_produk" value="<?= $data['id_produk']; ?>">

                <div class="mb-3">
                    <label class="form-label">Nama Produk</label>
                    <input type="text" 
                           name="nama_produk" 
                           class="form-control" 
                           value="<?= htmlspecialchars($data['nama_produk']); ?>" 
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Harga</label>
                    <input type="number" 
                           name="harga" 
                           class="form-control" 
                           value="<?= $data['harga']; ?>" 
                           required 
                           min="0">
                </div>

                <div class="mb-3">
                    <label class="form-label">Stok</label>
                    <input type="number" 
                           name="stok" 
                           class="form-control" 
                           value="<?= $data['stok']; ?>" 
                           required 
                           min="0">
                </div>

                <div class="action-row">
                    <button type="submit" class="btn btn-warning">Update</button>
                    <a href="index.php" class="btn btn-secondary">Batal</a>
                </div>
            </form>

        </div>
    </div>
</div>

</body>
</html>
