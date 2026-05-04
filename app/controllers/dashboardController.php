<?php
class DashboardController {
    function index($f3) {
        $db = $f3->get('DB');
        $modelProduk = new produkModel($db);
        
        $f3->set('total_produk', $modelProduk->hitungTotal());
        $f3->set('total_stok', $modelProduk->totalStok());
        $f3->set('menu_aktif', 'dashboard');
        
        $f3->set('judul_halaman', 'Dashboard');
        $f3->set('konten_halaman', 'ui/dashboard.html');
        echo \Template::instance()->render('ui/layout.html');
    }
}