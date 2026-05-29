<?php
include '../config/koneksi.php';

$id_produk = $_GET['id'] ?? '';
$tipe = $_GET['tipe'] ?? '';

if (empty($id_produk) || empty($tipe)) {
    echo "<script>
            alert('Parameter tidak valid!');
            window.location='index.php';
          </script>";
    exit;
}

if ($tipe != 'masuk' && $tipe != 'keluar') {
    echo "<script>
            alert('Tipe stok tidak valid!');
            window.location='index.php';
          </script>";
    exit;
}

$query_produk = pg_query_params(
    $conn,
    "SELECT * FROM produk WHERE id_produk = $1",
    array($id_produk)
);

$produk = pg_fetch_assoc($query_produk);

if (!$produk) {
    echo "<script>
            alert('Produk tidak ditemukan!');
            window.location='index.php';
          </script>";
    exit;
}

$judul = $tipe == 'masuk' ? 'Stok Masuk' : 'Stok Keluar';
$warna_tombol = $tipe == 'masuk' ? 'btn-success' : 'btn-danger';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= $judul; ?></title>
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
            <h3 class="page-title mb-1"><?= $judul; ?></h3>
            <small class="text-muted">Catat perubahan stok agar riwayat barang tetap rapi.</small>
        </div>
    </div>

    <div class="card content-card">
        <div class="card-body">

            <div class="summary-strip mb-3">
                <div class="summary-item">
                    <span>Produk</span>
                    <strong><?= htmlspecialchars($produk['nama_produk']); ?></strong>
                </div>
                <div class="summary-item">
                    <span>Stok Saat Ini</span>
                    <strong><?= $produk['stok']; ?></strong>
                </div>
            </div>

            <form action="proses.php" method="POST">
                <input type="hidden" name="id_produk" value="<?= $produk['id_produk']; ?>">
                <input type="hidden" name="tipe" value="<?= $tipe; ?>">

                <div class="mb-3">
                    <label class="form-label">Jumlah</label>
                    <input type="number" 
                           name="jumlah" 
                           class="form-control" 
                           required 
                           min="1"
                           placeholder="Masukkan jumlah stok">
                </div>

                <div class="mb-3">
                    <label class="form-label">Keterangan</label>
                    <textarea name="keterangan" 
                              class="form-control" 
                              rows="3"
                              placeholder="Contoh: Restock barang / Barang rusak / Koreksi stok"></textarea>
                </div>

                <div class="action-row">
                    <button type="submit" class="btn <?= $warna_tombol; ?>">Simpan</button>
                    <a href="index.php" class="btn btn-secondary">Batal</a>
                </div>
            </form>

        </div>
    </div>
</div>

</body>
</html>
