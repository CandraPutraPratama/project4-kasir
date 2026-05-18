<?php
include '../config/koneksi.php';

if (!isset($_POST['id_produk'])) {
    echo "<script>
            alert('Pilih minimal satu produk!');
            window.location='index.php';
          </script>";
    exit;
}

$id_produk_list = $_POST['id_produk'];
$jumlah_list = $_POST['jumlah'];
$bayar = (int) $_POST['bayar'];

$total = 0;
$items = [];

// Validasi dan hitung total
foreach ($id_produk_list as $id_produk) {
    $jumlah = isset($jumlah_list[$id_produk]) ? (int) $jumlah_list[$id_produk] : 0;

    if ($jumlah <= 0) {
        echo "<script>
                alert('Jumlah beli harus lebih dari 0!');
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

    if ($jumlah > $produk['stok']) {
        echo "<script>
                alert('Jumlah beli melebihi stok produk!');
                window.location='index.php';
              </script>";
        exit;
    }

    $subtotal = $produk['harga'] * $jumlah;
    $total += $subtotal;

    $items[] = [
        'id_produk' => $id_produk,
        'jumlah' => $jumlah,
        'subtotal' => $subtotal
    ];
}

if ($bayar < $total) {
    echo "<script>
            alert('Uang bayar kurang!');
            window.location='index.php';
          </script>";
    exit;
}

$kembalian = $bayar - $total;

// Simpan transaksi utama
$query_transaksi = pg_query_params(
    $conn,
    "INSERT INTO transaksi (total, bayar, kembalian) 
     VALUES ($1, $2, $3) 
     RETURNING id_transaksi",
    array($total, $bayar, $kembalian)
);

if (!$query_transaksi) {
    echo "<script>
            alert('Transaksi gagal disimpan!');
            window.location='index.php';
          </script>";
    exit;
}

$data_transaksi = pg_fetch_assoc($query_transaksi);
$id_transaksi = $data_transaksi['id_transaksi'];

// Simpan detail transaksi dan update stok
foreach ($items as $item) {
    pg_query_params(
        $conn,
        "INSERT INTO detail_transaksi (id_transaksi, id_produk, jumlah, subtotal)
         VALUES ($1, $2, $3, $4)",
        array(
            $id_transaksi,
            $item['id_produk'],
            $item['jumlah'],
            $item['subtotal']
        )
    );

    pg_query_params(
        $conn,
        "UPDATE produk 
         SET stok = stok - $1 
         WHERE id_produk = $2",
        array(
            $item['jumlah'],
            $item['id_produk']
        )
    );
}

echo "<script>
        alert('Transaksi berhasil disimpan!');
        window.location='detail.php?id=$id_transaksi';
      </script>";
?>