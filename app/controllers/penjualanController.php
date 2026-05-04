<?php

class penjualanController {
    
    function index($f3) {
        $db = $f3->get('DB');
        $modelPenjualan = new penjualanModel($db);
        $modelProduk = new produkModel($db);
        
        $f3->set('isi_tabel', $modelPenjualan->find());
        // Kirim data produk untuk dropdown (diurutkan abjad)
        $f3->set('produk_list', $modelProduk->find(null, ['order' => 'nama_produk ASC'])); 
        
        $f3->set('menu_aktif', 'penjualan'); 
        $f3->set('judul_halaman', 'Klinik Zahra - Penjualan Produk');
        
        $f3->set('konten_halaman', 'ui/penjualan.html');
        echo \Template::instance()->render('ui/layout.html');
    }

    // Aksi Tambah (Mendukung Multi-Input)
    function tambah($f3) {
        $db = $f3->get('DB');
        
        // Ambil data array dari form
        $nama_produk_arr = $f3->get('POST.nama_produk');
        $harga_jual_arr = $f3->get('POST.harga_jual');
        $jumlah_jual_arr = $f3->get('POST.jumlah_jual');
        $total_harga_arr = $f3->get('POST.total_harga');
        
        // Data tanggal dan waktu sama untuk satu kali transaksi (bukan array)
        $tanggal_jual = $f3->get('POST.tanggal_jual');
        $waktu_jual = $f3->get('POST.waktu_jual');

        // Lakukan perulangan sebanyak produk yang diinput
        for ($i = 0; $i < count($nama_produk_arr); $i++) {
            // Pastikan baris form tidak kosong
            if (!empty($nama_produk_arr[$i]) && $jumlah_jual_arr[$i] > 0) {
                
                // 1. Simpan ke tabel penjualan
                $penjualan = new penjualanModel($db);
                $penjualan->nama_produk = $nama_produk_arr[$i];
                $penjualan->harga_jual = $harga_jual_arr[$i];
                $penjualan->jumlah_jual = $jumlah_jual_arr[$i];
                $penjualan->total_harga = $total_harga_arr[$i];
                $penjualan->tanggal_jual = $tanggal_jual;
                $penjualan->waktu_jual = $waktu_jual;
                $penjualan->save();

                // 2. Kurangi stok di tabel produk
                $produk = new produkModel($db);
                $produk->load(['nama_produk=?', $nama_produk_arr[$i]]);
                if (!$produk->dry()) {
                    $produk->stok = $produk->stok - $jumlah_jual_arr[$i];
                    $produk->save();
                }
            }
        }
        $f3->reroute('/penjualan');
    }

    // Aksi Edit (Untuk 1 Baris)
    function edit($f3) {
        $db = $f3->get('DB');
        $penjualan = new penjualanModel($db);
        $produk = new produkModel($db);
        
        $id = $f3->get('POST.id');
        $penjualan->load(['id=?', $id]);

        if (!$penjualan->dry()) { 
            // Hitung selisih jumlah jual untuk mengembalikan/mengurangi stok produk
            $jumlah_lama = $penjualan->jumlah_jual;
            $jumlah_baru = $f3->get('POST.jumlah_jual');
            $selisih = $jumlah_baru - $jumlah_lama;

            $penjualan->copyFrom('POST');
            // Pastikan total harga update jika jumlah diubah manual
            $penjualan->total_harga = $penjualan->harga_jual * $penjualan->jumlah_jual; 
            $penjualan->save();

            // Sesuaikan stok produk
            $produk->load(['nama_produk=?', $penjualan->nama_produk]);
            if (!$produk->dry()) {
                $produk->stok = $produk->stok - $selisih; // Jika nambah, stok ngurang. Jika ngurang, stok nambah.
                $produk->save();
            }
        }
        $f3->reroute('/penjualan');
    }

    // Aksi Hapus (Mengembalikan Stok)
    function hapus($f3) {
        $db = $f3->get('DB');
        $penjualan = new penjualanModel($db);
        $produk = new produkModel($db);
        
        $id = $f3->get('POST.id');
        $penjualan->load(['id=?', $id]);

        if (!$penjualan->dry()) {
            // Kembalikan stok produk sebelum data dihapus
            $produk->load(['nama_produk=?', $penjualan->nama_produk]);
            if (!$produk->dry()) {
                $produk->stok = $produk->stok + $penjualan->jumlah_jual;
                $produk->save();
            }
            $penjualan->erase(); 
        }
        $f3->reroute('/penjualan');
    }
}