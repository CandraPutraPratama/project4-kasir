<?php
include 'config/koneksi.php';

$query_produk = pg_query($conn, "SELECT COUNT(*) AS total_produk FROM produk");
$data_produk = pg_fetch_assoc($query_produk);

$query_stok = pg_query($conn, "SELECT COALESCE(SUM(stok), 0) AS total_stok FROM produk");
$data_stok = pg_fetch_assoc($query_stok);

$query_transaksi = pg_query($conn, "SELECT COUNT(*) AS total_transaksi FROM transaksi");
$data_transaksi = pg_fetch_assoc($query_transaksi);

$query_pendapatan = pg_query($conn, "SELECT COALESCE(SUM(total), 0) AS total_pendapatan FROM transaksi");
$data_pendapatan = pg_fetch_assoc($query_pendapatan);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Kasir</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/style.css?v=2" rel="stylesheet">
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="index.php"><img src="assets/logo-creativity-infinity.png" alt="Creativity Infinity" class="navbar-logo" width="36" height="36">Sistem Kasir</a>

        <div>
            <a href="produk/index.php" class="btn btn-outline-light btn-sm">Produk</a>
            <a href="stok/index.php" class="btn btn-outline-light btn-sm">Stok</a>
            <a href="transaksi/index.php" class="btn btn-outline-light btn-sm">Transaksi</a>
            <a href="transaksi/laporan.php" class="btn btn-warning btn-sm">Laporan</a>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <div class="page-header">
        <div>
            <h3 class="page-title mb-1">Dashboard</h3>
            <p class="text-muted mb-0">Ringkasan produk, stok, transaksi, dan pendapatan toko.</p>
        </div>
        <div class="actions">
            <a href="transaksi/index.php" class="btn btn-primary">Transaksi Baru</a>
            <a href="transaksi/laporan.php" class="btn btn-outline-secondary">Laporan</a>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-md-3">
            <div class="card card-stat bg-gradient-blue shadow-sm">
                <div class="card-body">
                    <h6>Total Produk</h6>
                    <h3><?= $data_produk['total_produk']; ?></h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card card-stat bg-gradient-green shadow-sm">
                <div class="card-body">
                    <h6>Total Stok</h6>
                    <h3><?= $data_stok['total_stok']; ?></h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card card-stat bg-gradient-orange shadow-sm">
                <div class="card-body">
                    <h6>Total Transaksi</h6>
                    <h3><?= $data_transaksi['total_transaksi']; ?></h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card card-stat bg-gradient-red shadow-sm">
                <div class="card-body">
                    <h6>Pendapatan</h6>
                    <h3>Rp <?= number_format($data_pendapatan['total_pendapatan'], 0, ',', '.'); ?></h3>
                </div>
            </div>
        </div>
    </div>

    <div class="card content-card mt-4">
        <div class="card-body">
            <h5 class="mb-3">Akses Cepat</h5>

            <div class="main-menu dashboard-actions">
                <a href="produk/index.php" class="btn btn-primary">Kelola Produk</a>
                <a href="stok/index.php" class="btn btn-info">Kelola Stok</a>
                <a href="transaksi/index.php" class="btn btn-success">Transaksi Baru</a>
                <a href="transaksi/riwayat.php" class="btn btn-secondary">Riwayat Transaksi</a>
                <a href="transaksi/laporan.php" class="btn btn-warning">Laporan Penjualan</a>
            </div>
        </div>
    </div>

    <p class="text-center mt-4 footer-text">
        Project 4 - Sistem Kasir Sederhana
    </p>
</div>

</body>
</html>
