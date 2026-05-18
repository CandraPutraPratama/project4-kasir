<?php
include '../config/koneksi.php';

$id_produk = $_POST['id_produk'] ?? '';
$tipe = $_POST['tipe'] ?? '';
$jumlah = isset($_POST['jumlah']) ? (int) $_POST['jumlah'] : 0;
$keterangan = $_POST['keterangan'] ?? '';

if (empty($id_produk) || empty($tipe) || $jumlah <= 0) {
    echo "<script>
            alert('Data tidak valid!');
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

if ($tipe == 'keluar' && $jumlah > $produk['stok']) {
    echo "<script>
            alert('Stok keluar tidak boleh melebihi stok saat ini!');
            window.location='tambah.php?id=$id_produk&tipe=keluar';
          </script>";
    exit;
}

if ($tipe == 'masuk') {
    $query_update = pg_query_params(
        $conn,
        "UPDATE produk SET stok = stok + $1 WHERE id_produk = $2",
        array($jumlah, $id_produk)
    );

    $tipe_log = "stok_masuk";
} else {
    $query_update = pg_query_params(
        $conn,
        "UPDATE produk SET stok = stok - $1 WHERE id_produk = $2",
        array($jumlah, $id_produk)
    );

    $tipe_log = "stok_keluar";
}

if (!$query_update) {
    echo "<script>
            alert('Stok gagal diperbarui!');
            window.location='index.php';
          </script>";
    exit;
}

pg_query_params(
    $conn,
    "INSERT INTO stok_log (id_produk, tipe, jumlah, keterangan)
     VALUES ($1, $2, $3, $4)",
    array($id_produk, $tipe_log, $jumlah, $keterangan)
);

echo "<script>
        alert('Stok berhasil diperbarui!');
        window.location='riwayat.php';
      </script>";
?>