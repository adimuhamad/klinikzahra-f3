<?php

class restokModel extends \DB\SQL\Mapper {
    public function __construct(\DB\SQL $db) {
        // Sesuaikan dengan nama tabel di database kamu
        parent::__construct($db, 'pengadaan'); 
    }
    
    public function ambilSemua() {
        return $this->find();
    }
}