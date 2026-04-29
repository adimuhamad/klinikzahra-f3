<?php

class Produk extends \DB\SQL\Mapper {

    // Constructor untuk menghubungkan model dengan tabel 'produk'
    public function __construct(\DB\SQL $db) {
        parent::__construct($db, 'produk');
    }

    // Fungsi tambahan untuk mengambil semua data
    public function ambilSemua() {
        return $this->find();
    }
}