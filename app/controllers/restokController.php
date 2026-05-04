<?php

class restokController {
    
    function index($f3) {
        $db = $f3->get('DB');
        $modelRestok = new restokModel($db);
        $modelProduk = new produkModel($db); 
        $modelPemasok = new pemasokModel($db); // Panggil model pemasok baru
        
        $f3->set('isi_tabel', $modelRestok->ambilSemua());
        
        // Urutkan dropdown produk dan pemasok berdasarkan abjad
        $f3->set('produk_list', $modelProduk->find(null, ['order' => 'nama_produk ASC'])); 
        $f3->set('pemasok_list', $modelPemasok->find(null, ['order' => 'nama_pemasok ASC'])); 
        
        $f3->set('menu_aktif', 'restok');
        $f3->set('judul_halaman', 'Pengadaan Produk');
        
        $f3->set('konten_halaman', 'ui/restok.html');
        echo \Template::instance()->render('ui/layout.html');
    }

    // Aksi Tambah (Otomatis Menambah Stok Produk)
    function tambah($f3) {
        $db = $f3->get('DB');
        $restok = new restokModel($db);
        $produk = new produkModel($db);

        // 1. Simpan data ke tabel restok
        $restok->copyFrom('POST'); 
        $restok->save();

        // 2. Tambah stok di tabel produk
        $nama_produk = $f3->get('POST.nama_produk');
        $jumlah_restok = $f3->get('POST.restok');

        $produk->load(['nama_produk=?', $nama_produk]);
        if (!$produk->dry()) {
            $produk->stok = $produk->stok + $jumlah_restok; // Tambahkan stok
            $produk->save();
        }
        
        $f3->reroute('/restok');
    }

    // Aksi Edit (Menyesuaikan Selisih Stok)
    function edit($f3) {
        $db = $f3->get('DB');
        $restok = new restokModel($db);
        $produk = new produkModel($db);
        
        $id = $f3->get('POST.id');
        $restok->load(['id=?', $id]);

        if (!$restok->dry()) { 
            // Hitung selisih restok lama dan baru
            $stok_lama = $restok->restok;
            $stok_baru = $f3->get('POST.restok');
            $selisih = $stok_baru - $stok_lama;

            // Simpan perubahan restok
            $restok->copyFrom('POST');
            $restok->save();

            // Sesuaikan stok di tabel produk
            $produk->load(['nama_produk=?', $restok->nama_produk]);
            if (!$produk->dry()) {
                $produk->stok = $produk->stok + $selisih;
                $produk->save();
            }
        }
        $f3->reroute('/restok');
    }

    // Aksi Hapus (Mengurangi Stok Kembali)
    function hapus($f3) {
        $db = $f3->get('DB');
        $restok = new restokModel($db);
        $produk = new produkModel($db);
        
        $id = $f3->get('POST.id');
        $restok->load(['id=?', $id]);

        if (!$restok->dry()) {
            // Kurangi stok produk sebelum data restok dihapus
            $produk->load(['nama_produk=?', $restok->nama_produk]);
            if (!$produk->dry()) {
                $produk->stok = $produk->stok - $restok->restok;
                $produk->save();
            }
            $restok->erase(); 
        }
        $f3->reroute('/restok');
    }
}