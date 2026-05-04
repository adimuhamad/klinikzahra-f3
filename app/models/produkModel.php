<?php

class produkModel extends \DB\SQL\Mapper {

    public function __construct(\DB\SQL $db) {
        parent::__construct($db, 'produk');
    }

    public function ambilSemua() {
        return $this->find();
    }

    public function hitungTotal() {
        return $this->count();
    }

    // Fungsi Keamanan: Cek apakah nama produk sudah ada di database
    public function cekDuplikat($nama) {
        // Mengembalikan true jika ada > 0 data dengan nama tersebut
        return $this->count(['nama_produk=?', $nama]) > 0;
    }

    // Fungsi Dashboard: Menghitung jumlah produk per jenis
    public function hitungPerJenis() {
        // Menggunakan eksekusi SQL mentah yang aman untuk query grouping
        return $this->db->exec('SELECT jenis_produk, COUNT(*) as jumlah FROM produk GROUP BY jenis_produk');
    }

    // Menghitung total semua stok produk
    public function totalStok() {
        $hasil = $this->db->exec('SELECT SUM(stok) as total_stok FROM produk');
        return $hasil[0]['total_stok'] ?? 0; // Kembalikan 0 jika kosong
    }
}