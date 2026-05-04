<?php

class produkController {
    function index($f3) {
        $db = $f3->get('DB');
        $modelProduk = new produkModel($db);
        $modelKategori = new kategoriModel($db);
        
        // Panggil juga model restok/pengadaan untuk mengintip datanya
        $modelPengadaan = new restokModel($db); 
        
        $produkData = $modelProduk->ambilSemua();
        $hasil_tabel = []; // Variabel baru untuk menampung data yang sudah di-mix

        // Looping setiap produk untuk mencari harga beli terbarunya
        foreach ($produkData as $p) {
            // cast() mengubah object F3 menjadi array biasa agar bisa kita tambah kolom buatan
            $item = $p->cast(); 

            // Cari data di tabel pengadaan berdasarkan nama_produk
            // 'order' => 'id DESC' berarti kita urutkan dari yang paling baru
            // 'limit' => 1 berarti kita hanya ambil 1 data teratas
            $pengadaan = $modelPengadaan->find(
                ['nama_produk=?', $item['nama_produk']], 
                ['order' => 'id DESC', 'limit' => 1]
            );

            // Jika riwayat pengadaannya ditemukan
            if ($pengadaan) {
                $harga_beli_satuan = $pengadaan[0]->harga_beli;
                $item['harga_beli'] = $harga_beli_satuan;
                $item['laba'] = $item['harga_jual'] - $harga_beli_satuan; 
            } else {
                $item['harga_beli'] = '-';
                $item['laba'] = '-';
            }

            // Masukkan data yang sudah lengkap ke dalam array penampung
            $hasil_tabel[] = $item;
        }
        
        // Kirim data hasil olahan kita ke tabel HTML
        $f3->set('isi_tabel', $hasil_tabel);
        // Mengambil data kategori dan mengurutkannya berdasarkan abjad (ASC)
        $f3->set('kategori_list', $modelKategori->find(null, ['order' => 'nama_kategori ASC']));
        
        $f3->set('menu_aktif', 'produk');
        $f3->set('judul_halaman', 'Daftar Produk');
        $f3->set('konten_halaman', 'ui/produk.html');
        echo \Template::instance()->render('ui/layout.html');
    }

    // Aksi Tambah
    function tambah($f3) {
        $db = $f3->get('DB');
        $produk = new produkModel($db);
        $nama_input = $f3->get('POST.nama_produk');

        if (!$produk->cekDuplikat($nama_input)) {
            $produk->copyFrom('POST'); 
            $produk->stok = 0; // Memaksa stok menjadi 0 dari awal
            $produk->save();
        }
        $f3->reroute('/produk');
    }

    // Fungsi Edit Data
    function edit($f3) {
        $db = $f3->get('DB');
        $produk = new produkModel($db);
        $id = $f3->get('POST.id');

        // Cari produk berdasarkan ID
        $produk->load(['id=?', $id]);
        if (!$produk->dry()) { // Jika data ditemukan
            $produk->copyFrom('POST');
            $produk->save();
        }
        $f3->reroute('/produk');
    }

    // Fungsi Hapus Data
    function hapus($f3) {
        $db = $f3->get('DB');
        $produk = new produkModel($db);
        $id = $f3->get('POST.id');

        $produk->load(['id=?', $id]);
        if (!$produk->dry()) {
            $produk->erase(); // Hapus data
        }
        $f3->reroute('/produk');
    }
}