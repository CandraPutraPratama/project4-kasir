<?php
include '../config/koneksi.php';

$id_produk = $_GET['id'];

$query = pg_query_params(
    $conn,
    "DELETE FROM produk WHERE id_produk = $1",
    array($id_produk)
);

if ($query) {
    echo "<script>
            alert('Produk berhasil dihapus!');
            window.location='index.php';
          </script>";
} else {
    echo "<script>
            alert('Produk gagal dihapus!');
            window.location='index.php';
          </script>";
}
?>