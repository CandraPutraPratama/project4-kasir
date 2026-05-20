# Sistem Kasir Sederhana

Sistem Kasir Sederhana adalah aplikasi web berbasis PHP Native dan PostgreSQL yang digunakan untuk mengelola produk, transaksi penjualan, laporan penjualan, serta stok barang.

Project ini dibuat sebagai salah satu project portofolio untuk menunjukkan kemampuan dalam membangun aplikasi CRUD sederhana dengan database relasional.

## Fitur Aplikasi

- Dashboard ringkasan
- CRUD data produk
- Pencarian produk
- Transaksi penjualan
- Detail transaksi
- Print struk transaksi
- Riwayat transaksi
- Laporan penjualan
- Filter laporan berdasarkan tanggal
- Print laporan
- Stok masuk
- Stok keluar
- Riwayat perubahan stok
- Tampilan responsif menggunakan Bootstrap

## Teknologi yang Digunakan

- PHP Native
- PostgreSQL
- Bootstrap 5
- HTML
- CSS

## Struktur Folder

```txt
project4-kasir/
├── assets/
│   └── style.css
├── config/
│   └── koneksi.php
├── produk/
│   ├── index.php
│   ├── tambah.php
│   ├── simpan.php
│   ├── edit.php
│   ├── update.php
│   └── hapus.php
├── transaksi/
│   ├── index.php
│   ├── simpan.php
│   ├── riwayat.php
│   ├── detail.php
│   └── laporan.php
├── stok/
│   ├── index.php
│   ├── tambah.php
│   ├── proses.php
│   └── riwayat.php
├── index.php
├── database.sql
└── README.md
```

## Database

kasir_db

## Struktur Tabel

# Tabel Produk

CREATE TABLE produk (
id_produk SERIAL PRIMARY KEY,
nama_produk VARCHAR(100) NOT NULL,
harga INTEGER NOT NULL,
stok INTEGER NOT NULL,
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

# Tabel Transaksi

CREATE TABLE transaksi (
id_transaksi SERIAL PRIMARY KEY,
tanggal TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
total INTEGER NOT NULL,
bayar INTEGER NOT NULL,
kembalian INTEGER NOT NULL
);

# Tabel Detail Transaksi

CREATE TABLE detail_transaksi (
id_detail SERIAL PRIMARY KEY,
id_transaksi INTEGER REFERENCES transaksi(id_transaksi) ON DELETE CASCADE,
id_produk INTEGER REFERENCES produk(id_produk) ON DELETE CASCADE,
jumlah INTEGER NOT NULL,
subtotal INTEGER NOT NULL
);

# Tabel Stok Log

CREATE TABLE stok_log (
id_log SERIAL PRIMARY KEY,
id_produk INTEGER REFERENCES produk(id_produk) ON DELETE CASCADE,
tipe VARCHAR(20) NOT NULL,
jumlah INTEGER NOT NULL,
keterangan TEXT,
tanggal TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

# Data Contoh

INSERT INTO produk (nama_produk, harga, stok) VALUES
('Indomie Goreng', 3500, 50),
('Aqua 600ml', 4000, 40),
('Teh Pucuk', 5000, 35),
('Roti Coklat', 6000, 25),
('Kopi Sachet', 2000, 100);

## Cara Menjalankan Project

1. Clone repositori ini:
   git clone https://github.com/username/sistem-kasir-php-postgresql.git
2. Pindahkan folder project ke direktori web server.
   C:\laragon\www\project4-kasir
3. Buat database baru di PostgreSQL dengan nama:
   kasir_db
4. Jalankan query pembuatan tabel yang ada dibagian struktur database
5. Atur koneksi database pada file:
   config/koneksi.php

   Contoh konfigurasi:
   <?php
    $host = "localhost";
    $port = "5432";
    $dbname = "kasir_db";
    $user = "postgres";
    $password = "password_postgres";
   
    $conn = pg_connect("host=$host port=$port dbname=$dbname user=$user password=$password");
   
    if (!$conn) {
        die("Koneksi database gagal.");
    }
    ?>

6. Jalankan Laragon atau web server lokal
7. Buka aplikasi melalui browser:
   http://localhost/project4-kasir
