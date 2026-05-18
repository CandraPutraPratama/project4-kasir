<?php
include '../config/koneksi.php';

$id_produk = $_POST['id_produk'];
$nama_produk = $_POST['nama_produk'];
$harga = $_POST['harga'];
$stok = $_POST['stok'];

$query = pg_query_params(
    $conn,
    "UPDATE produk 
     SET nama_produk = $1, harga = $2, stok = $3 
     WHERE id_produk = $4",
    array($nama_produk, $harga, $stok, $id_produk)
);

if ($query) {
    echo "<script>
            alert('Produk berhasil diupdate!');
            window.location='index.php';
          </script>";
} else {
    echo "<script>
            alert('Produk gagal diupdate!');
            window.location='edit.php?id=$id_produk';
          </script>";
}
?>