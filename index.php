<?php
include 'config/koneksi.php';

$query_produk = pg_query($conn, "SELECT COUNT(*) AS total_produk FROM produk");
$data_produk = pg_fetch_assoc($query_produk);

$query_stok = pg_query($conn, "SELECT SUM(stok) AS total_stok FROM produk");
$data_stok = pg_fetch_assoc($query_stok);

$query_transaksi = pg_query($conn, "SELECT COUNT(*) AS total_transaksi FROM transaksi");
$data_transaksi = pg_fetch_assoc($query_transaksi);

$query_pendapatan = pg_query($conn, "SELECT SUM(total) AS total_pendapatan FROM transaksi");
$data_pendapatan = pg_fetch_assoc($query_pendapatan);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Kasir</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="index.php">Project 4 - Sistem Kasir</a>
    </div>
</nav>

<div class="container mt-4">
    <h3 class="mb-4">Dashboard</h3>

    <div class="row">
        <div class="col-md-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h6>Total Produk</h6>
                    <h3><?= $data_produk['total_produk']; ?></h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h6>Total Stok</h6>
                    <h3><?= $data_stok['total_stok'] ?? 0; ?></h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h6>Total Transaksi</h6>
                    <h3><?= $data_transaksi['total_transaksi']; ?></h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h6>Pendapatan</h6>
                    <h3>Rp <?= number_format($data_pendapatan['total_pendapatan'] ?? 0, 0, ',', '.'); ?></h3>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-4">
        <a href="produk/index.php" class="btn btn-primary">Kelola Produk</a>
        <a href="transaksi/index.php" class="btn btn-success">Transaksi Baru</a>
        <a href="transaksi/riwayat.php" class="btn btn-secondary">Riwayat Transaksi</a>
        <a href="transaksi/laporan.php" class="btn btn-warning">Laporan</a>
    </div>
</div>

</body>
</html>