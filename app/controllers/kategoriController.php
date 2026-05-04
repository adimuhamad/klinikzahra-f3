<?php

class kategoriController {
    
    // Menampilkan Halaman
    function index($f3) {
        $db = $f3->get('DB');
        $modelKategori = new kategoriModel($db);
        
        $f3->set('isi_tabel', $modelKategori->ambilSemua());
        $f3->set('menu_aktif', 'kategori'); // Penanda untuk menu sidebar
        $f3->set('judul_halaman', 'Kategori Produk');
        
        $f3->set('konten_halaman', 'ui/kategori.html');
        echo \Template::instance()->render('ui/layout.html');
    }

    // Aksi Tambah
    function tambah($f3) {
        $db = $f3->get('DB');
        $kategori = new kategoriModel($db);
        $nama_input = $f3->get('POST.nama_kategori');

        if (!$kategori->cekDuplikat($nama_input)) {
            $kategori->copyFrom('POST'); 
            $kategori->save();
        }
        $f3->reroute('/kategori');
    }

    // Aksi Edit
    function edit($f3) {
        $db = $f3->get('DB');
        $kategori = new kategoriModel($db);
        $id = $f3->get('POST.id');

        $kategori->load(['id=?', $id]);
        if (!$kategori->dry()) { 
            $kategori->copyFrom('POST');
            $kategori->save();
        }
        $f3->reroute('/kategori');
    }

    // Aksi Hapus
    function hapus($f3) {
        $db = $f3->get('DB');
        $kategori = new kategoriModel($db);
        $id = $f3->get('POST.id');

        $kategori->load(['id=?', $id]);
        if (!$kategori->dry()) {
            $kategori->erase(); 
        }
        $f3->reroute('/kategori');
    }
}