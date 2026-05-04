<?php
$f3 = require('lib/base.php');
$f3->set('AUTOLOAD', 'app/controllers/|app/models/|lib/');

// Koneksi ke database 'klinik_zahra'
$db = new \DB\SQL(
    'mysql:host=localhost;port=3306;dbname=klinik_zahra',
    'root',
    ''
);
$f3->set('DB', $db);

// Rute Halaman
$f3->route('GET /', 'dashboardController->index');
$f3->route('GET /produk', 'produkController->index');
// Rute untuk aksi CRUD Produk
$f3->route('POST /produk/tambah', 'produkController->tambah');
$f3->route('POST /produk/edit', 'produkController->edit');
$f3->route('POST /produk/hapus', 'produkController->hapus');

// Rute Halaman Kategori
$f3->route('GET /kategori', 'kategoriController->index');
$f3->route('POST /kategori/tambah', 'kategoriController->tambah');
$f3->route('POST /kategori/edit', 'kategoriController->edit');
$f3->route('POST /kategori/hapus', 'kategoriController->hapus');

// Rute Halaman Restok
$f3->route('GET /restok', 'restokController->index');
$f3->route('POST /restok/tambah', 'restokController->tambah');
$f3->route('POST /restok/edit', 'restokController->edit');
$f3->route('POST /restok/hapus', 'restokController->hapus');

// Rute Halaman Pemasok
$f3->route('GET /pemasok', 'pemasokController->index');
$f3->route('POST /pemasok/tambah', 'pemasokController->tambah');
$f3->route('POST /pemasok/edit', 'pemasokController->edit');
$f3->route('POST /pemasok/hapus', 'pemasokController->hapus');

// Rute Halaman Penjualan
$f3->route('GET /penjualan', 'penjualanController->index');
$f3->route('POST /penjualan/tambah', 'penjualanController->tambah');
$f3->route('POST /penjualan/edit', 'penjualanController->edit');
$f3->route('POST /penjualan/hapus', 'penjualanController->hapus');

$f3->run();