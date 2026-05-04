<?php

class pemasokController {
    
    // Menampilkan Halaman Pemasok
    function index($f3) {
        $db = $f3->get('DB');
        $modelPemasok = new pemasokModel($db);
        
        // Mengambil semua data dan mengurutkannya berdasarkan nama pemasok (A-Z)
        $f3->set('isi_tabel', $modelPemasok->find(null, ['order' => 'nama_pemasok ASC']));
        $f3->set('menu_aktif', 'pemasok'); 
        $f3->set('judul_halaman', 'Klinik Zahra - Data Pemasok');
        
        $f3->set('konten_halaman', 'ui/pemasok.html');
        echo \Template::instance()->render('ui/layout.html');
    }

    // Aksi Tambah Data
    function tambah($f3) {
        $db = $f3->get('DB');
        $pemasok = new pemasokModel($db);
        
        $pemasok->copyFrom('POST'); 
        $pemasok->save();
        
        $f3->reroute('/pemasok');
    }

    // Aksi Edit Data
    function edit($f3) {
        $db = $f3->get('DB');
        $pemasok = new pemasokModel($db);
        $id = $f3->get('POST.id');

        $pemasok->load(['id=?', $id]);
        if (!$pemasok->dry()) { 
            $pemasok->copyFrom('POST');
            $pemasok->save();
        }
        $f3->reroute('/pemasok');
    }

    // Aksi Hapus Data
    function hapus($f3) {
        $db = $f3->get('DB');
        $pemasok = new pemasokModel($db);
        $id = $f3->get('POST.id');

        $pemasok->load(['id=?', $id]);
        if (!$pemasok->dry()) {
            $pemasok->erase(); 
        }
        $f3->reroute('/pemasok');
    }
}