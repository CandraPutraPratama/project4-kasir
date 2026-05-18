<?php
include '../config/koneksi.php';

$nama_produk = $_POST['nama_produk'];
$harga = $_POST['harga'];
$stok = $_POST['stok'];

$query = pg_query_params(
    $conn,
    "INSERT INTO produk (nama_produk, harga, stok) VALUES ($1, $2, $3)",
    array($nama_produk, $harga, $stok)
);

if ($query) {
    echo "<script>
            alert('Produk berhasil ditambahkan!');
            window.location='index.php';
          </script>";
} else {
    echo "<script>
            alert('Produk gagal ditambahkan!');
            window.location='tambah.php';
          </script>";
}
?>