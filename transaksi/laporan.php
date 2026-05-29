<?php
include '../config/koneksi.php';

$tanggal_mulai = $_GET['tanggal_mulai'] ?? '';
$tanggal_selesai = $_GET['tanggal_selesai'] ?? '';

$where = "";
$params = [];

if (!empty($tanggal_mulai) && !empty($tanggal_selesai)) {
    $where = "WHERE DATE(tanggal) BETWEEN $1 AND $2";
    $params = [$tanggal_mulai, $tanggal_selesai];

    $query = pg_query_params(
        $conn,
        "SELECT * FROM transaksi $where ORDER BY tanggal DESC",
        $params
    );

    $query_total = pg_query_params(
        $conn,
        "SELECT 
            COUNT(*) AS total_transaksi, 
            COALESCE(SUM(total), 0) AS total_pendapatan 
         FROM transaksi $where",
        $params
    );
} else {
    $query = pg_query(
        $conn,
        "SELECT * FROM transaksi ORDER BY tanggal DESC"
    );

    $query_total = pg_query(
        $conn,
        "SELECT 
            COUNT(*) AS total_transaksi, 
            COALESCE(SUM(total), 0) AS total_pendapatan 
         FROM transaksi"
    );
}

$total_data = pg_fetch_assoc($query_total);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Penjualan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/style.css?v=2" rel="stylesheet">

    <style>
        @media print {
            .no-print {
                display: none;
            }

            body {
                background: white;
            }

            .card {
                border: none;
                box-shadow: none;
            }
        }
    </style>
</head>

<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark no-print">
    <div class="container">
        <a class="navbar-brand" href="../index.php"><img src="../assets/logo-creativity-infinity.png" alt="Creativity Infinity" class="navbar-logo" width="36" height="36">Sistem Kasir</a>

        <div>
            <a href="../index.php" class="btn btn-outline-light btn-sm">Dashboard</a>
            <a href="../produk/index.php" class="btn btn-outline-light btn-sm">Produk</a>
            <a href="../stok/index.php" class="btn btn-outline-light btn-sm">Stok</a>
            <a href="index.php" class="btn btn-outline-light btn-sm">Transaksi</a>
        </div>
    </div>
</nav>

<div class="container mt-4">

    <div class="page-header no-print">
        <div>
            <h3 class="page-title mb-1">Laporan Penjualan</h3>
            <small class="text-muted">Filter dan cetak laporan transaksi berdasarkan tanggal.</small>
        </div>
        <a href="../index.php" class="btn btn-secondary">Kembali</a>
    </div>

    <div class="card content-card mb-4 no-print">
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Tanggal Mulai</label>
                    <input type="date" 
                           name="tanggal_mulai" 
                           class="form-control" 
                           value="<?= htmlspecialchars($tanggal_mulai); ?>">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Tanggal Selesai</label>
                    <input type="date" 
                           name="tanggal_selesai" 
                           class="form-control" 
                           value="<?= htmlspecialchars($tanggal_selesai); ?>">
                </div>

                <div class="col-md-4 d-flex align-items-end">
                    <div class="action-row">
                        <button type="submit" class="btn btn-primary">Filter</button>
                        <a href="laporan.php" class="btn btn-warning">Reset</a>
                        <button type="button" onclick="window.print()" class="btn btn-success">Print</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card content-card">
        <div class="card-body">

            <h3 class="text-center page-title">Laporan Penjualan</h3>

            <?php if (!empty($tanggal_mulai) && !empty($tanggal_selesai)) { ?>
                <p class="text-center">
                    Periode: 
                    <?= date('d-m-Y', strtotime($tanggal_mulai)); ?> 
                    sampai 
                    <?= date('d-m-Y', strtotime($tanggal_selesai)); ?>
                </p>
            <?php } else { ?>
                <p class="text-center">Semua Periode</p>
            <?php } ?>

            <hr>

            <div class="summary-strip mb-3">
                <div class="summary-item">
                    <span>Total Transaksi</span>
                    <strong><?= $total_data['total_transaksi']; ?></strong>
                </div>

                <div class="summary-item">
                    <span>Total Pendapatan</span>
                    <strong>Rp <?= number_format($total_data['total_pendapatan'], 0, ',', '.'); ?></strong>
                </div>
            </div>

            <div class="table-responsive">
            <table class="table table-striped align-middle">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th>ID Transaksi</th>
                        <th>Tanggal</th>
                        <th>Total</th>
                        <th>Bayar</th>
                        <th>Kembalian</th>
                        <th class="no-print" width="12%">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php
                    $no = 1;
                    while ($data = pg_fetch_assoc($query)) {
                    ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= $data['id_transaksi']; ?></td>
                            <td><?= date('d-m-Y H:i', strtotime($data['tanggal'])); ?></td>
                            <td>Rp <?= number_format($data['total'], 0, ',', '.'); ?></td>
                            <td>Rp <?= number_format($data['bayar'], 0, ',', '.'); ?></td>
                            <td>Rp <?= number_format($data['kembalian'], 0, ',', '.'); ?></td>
                            <td class="no-print">
                                <a href="detail.php?id=<?= $data['id_transaksi']; ?>" 
                                   class="btn btn-info btn-sm">
                                   Detail
                                </a>
                            </td>
                        </tr>
                    <?php } ?>

                    <?php if (pg_num_rows($query) == 0) { ?>
                        <tr>
                            <td colspan="7" class="text-center">
                                Tidak ada data transaksi.
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
            </div>

            <div class="mt-4">
                <p><strong>Dicetak pada:</strong> <?= date('d-m-Y H:i'); ?></p>
            </div>

        </div>
    </div>

</div>

</body>
</html>
