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
    <link href="../assets/style.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="../index.php">Project 4 - Sistem Kasir</a>
    </div>
</nav>

<div class="container mt-4">
    <h3 class="page-title mb-3">Edit Produk</h3>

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

                <button type="submit" class="btn btn-warning">Update</button>
                <a href="index.php" class="btn btn-secondary">Batal</a>
            </form>

        </div>
    </div>
</div>

</body>
</html>