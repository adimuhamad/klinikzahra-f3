<?php
class kategoriModel extends \DB\SQL\Mapper {
    public function __construct(\DB\SQL $db) {
        parent::__construct($db, 'kategori'); 
    }
    
    public function ambilSemua() {
        return $this->find();
    }

    // Fungsi Keamanan: Mencegah nama kategori kembar
    public function cekDuplikat($nama) {
        return $this->count(['nama_kategori=?', $nama]) > 0;
    }
}