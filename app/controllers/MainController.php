<?php

class MainController {
    
    function render($f3) {
        // 1. Panggil koneksi database yang tadi di-set di index.php
        $db = $f3->get('DB');

        // 2. Inisialisasi Model
        $modelProduk = new Produk($db);

        // 3. Ambil data
        $daftarProduk = $modelProduk->ambilSemua();

        // 4. Kirim data ke View
        $f3->set('isi_tabel', $daftarProduk);
        
        echo \Template::instance()->render('ui/dashboard.html');
    }
}