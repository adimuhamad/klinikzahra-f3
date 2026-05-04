<?php

class penjualanModel extends \DB\SQL\Mapper {
    public function __construct(\DB\SQL $db) {
        // Mengarah ke tabel 'penjualan' sesuai strukturmu
        parent::__construct($db, 'penjualan'); 
    }
}