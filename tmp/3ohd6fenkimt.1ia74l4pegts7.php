<div>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2><i class="fa-solid fa-cart-shopping text-primary me-2"></i>Penjualan Produk</h2>
            <p class="text-muted">Kelola transaksi dan riwayat penjualan produk klinik.</p>
        </div>
        <button class="btn btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambahPenjualan">
            <i class="fa-solid fa-plus me-1"></i> Catat Penjualan
        </button>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <div class="table-responsive">
                <!-- DataTables Lengkap, diurutkan default berdasarkan Tanggal (Kolom ke-6, indeks 5) Descending -->
                <table class="table table-hover table-striped align-middle datatable" data-order='[[ 5, "desc" ]]'>
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Nama Produk</th>
                            <th>Harga Satuan</th>
                            <th>Jumlah</th>
                            <th>Total Harga</th>
                            <th>Tanggal</th>
                            <th>Waktu</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $counter='1'; ?>
                        <?php foreach (($isi_tabel?:[]) as $item): ?>
                            <tr>
                                <td><?= ($counter) ?></td>
                                <td><?= ($item['nama_produk']) ?></td>
                                <td>Rp. <?= (number_format($item['harga_jual'], 0, ',', '.')) ?>,-</td>
                                <td><span class="badge bg-primary"><?= ($item['jumlah_jual']) ?></span></td>
                                <td class="fw-bold text-success">Rp. <?= (number_format($item['total_harga'], 0, ',', '.')) ?>,-</td>
                                <td><i class="fa-regular fa-calendar text-muted me-1"></i> <?= (date('d-m-Y', strtotime($item['tanggal_jual']))) ?></td>
                                <td><i class="fa-regular fa-clock text-muted me-1"></i> <?= ($item['waktu_jual']) ?></td>
                                <td>
                                    <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#modalEdit<?= ($item['id']) ?>"><i class="fa-solid fa-pen-to-square"></i></button>
                                    <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#modalHapus<?= ($item['id']) ?>"><i class="fa-solid fa-trash"></i></button>
                                </td>
                            </tr>
                            <?php $counter=$counter + 1; ?>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- ================= AREA MODAL ================= -->

<!-- MODAL TAMBAH (MULTI-INPUT) -->
<div class="modal fade" id="modalTambahPenjualan" tabindex="-1">
    <div class="modal-dialog modal-lg"> <!-- Menggunakan ukuran besar (lg) agar lebih proporsional -->
        <form action="<?= ($BASE) ?>/penjualan/tambah" method="POST" class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title fs-6"><i class="fa-solid fa-cart-plus"></i> Transaksi Penjualan Baru</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body bg-light">
                
                <!-- Info Waktu Transaksi -->
                <div class="row mb-3 bg-white p-3 rounded shadow-sm border mx-0">
                    <div class="col-md-5 mb-2 mb-md-0">
                        <label class="form-label text-muted small mb-1">Tanggal Transaksi</label>
                        <input type="date" class="form-control form-control-sm" name="tanggal_jual" required>
                    </div>
                    <div class="col-md-4 mb-2 mb-md-0">
                        <label class="form-label text-muted small mb-1">Waktu</label>
                        <!-- Ikon dipindah ke kanan dan dibuat menyatu tanpa border tengah -->
                        <div class="input-group input-group-sm">
                            <input type="time" class="form-control border-end-0" name="waktu_jual" step="1" required>
                            <span class="input-group-text bg-white border-start-0"><i class="fa-regular fa-clock text-muted"></i></span>
                        </div>
                    </div>
                    <div class="col-md-3 d-flex align-items-end">
                        <button type="button" class="btn btn-outline-primary btn-sm w-100 btn-terkini"><i class="fa-solid fa-bolt"></i> Terkini</button>
                    </div>
                </div>

                <!-- Kontainer Form Dinamis -->
                <div id="container-produk">
                    <!-- Baris Form Pertama -->
                    <div class="row align-items-end mb-2 baris-produk bg-white p-2 rounded border mx-0">
                        <!-- Porsi Lebar Baru: 4-2-2-1-3 (Total 12 Kolom) -->
                        
                        <!-- Nama Produk diubah menjadi col-md-4 (Lebih lebar) -->
                        <div class="col-md-4 px-1">
                            <label class="form-label small mb-1">Nama Produk</label>
                            <select class="form-select select-produk" name="nama_produk[]" required>
                                <option value="" data-harga="0" data-stok="0" disabled selected>-- Pilih --</option>
                                <?php foreach (($produk_list?:[]) as $prod): ?>
                                    <option value="<?= ($prod['nama_produk']) ?>" data-harga="<?= ($prod['harga_jual']) ?>" data-stok="<?= ($prod['stok']) ?>">
                                        <?= ($prod['nama_produk'])."
" ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="col-md-2 px-1">
                            <label class="form-label small mb-1">Sisa Stok</label>
                            <input type="number" class="form-control input-stok bg-light" disabled>
                        </div>
                        
                        <div class="col-md-2 px-1">
                            <label class="form-label small mb-1">Harga (Rp)</label>
                            <input type="number" class="form-control input-harga bg-light" name="harga_jual[]" disabled required>
                        </div>
                        
                        <!-- Form Jumlah diubah menjadi col-md-1 (Lebih kecil) -->
                        <div class="col-md-1 px-1">
                            <label class="form-label small mb-1">Jumlah</label>
                            <input type="number" class="form-control input-jumlah" name="jumlah_jual[]" min="1" required>
                        </div>
                        
                        <div class="col-md-3 px-1">
                            <label class="form-label small mb-1">Total Harga</label>
                            <div class="d-flex">
                                <input type="number" class="form-control input-total bg-light" name="total_harga[]" disabled required>
                                <button type="button" class="btn btn-danger ms-1 btn-hapus-baris" disabled><i class="fa-solid fa-xmark"></i></button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-3">
                    <button type="button" id="btn-tambah-baris" class="btn btn-success btn-sm shadow-sm"><i class="fa-solid fa-plus"></i> Tambah Baris Produk</button>
                </div>
            </div>
            
            <!-- Grand Total & Submit -->
            <div class="modal-footer bg-white d-flex justify-content-between p-3">
                <div>
                    <span class="text-muted">Total Pembayaran:</span>
                    <h4 class="text-success fw-bold mb-0" id="grand-total">Rp 0</h4>
                </div>
                <div>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary px-4"><i class="fa-solid fa-check"></i> Simpan Transaksi</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- PERULANGAN MODAL EDIT & HAPUS -->
<?php foreach (($isi_tabel?:[]) as $item): ?>
    
    <!-- MODAL EDIT -->
    <div class="modal fade" id="modalEdit<?= ($item['id']) ?>" tabindex="-1">
        <div class="modal-dialog">
            <form action="<?= ($BASE) ?>/penjualan/edit" method="POST" class="modal-content">
                <div class="modal-header bg-warning">
                    <h5 class="modal-title fs-6"><i class="fa-solid fa-pen-to-square"></i> Edit Penjualan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id" value="<?= ($item['id']) ?>">
                    
                    <div class="mb-3">
                        <label class="form-label">Nama Produk</label>
                        <input type="text" class="form-control bg-light" name="nama_produk" value="<?= ($item['nama_produk']) ?>" disabled>
                        <small class="text-danger">*Produk tidak bisa diubah untuk menjaga akurasi stok.</small>
                    </div>
                    
                    <div class="row">
                        <div class="col-6 mb-3">
                            <label class="form-label">Harga Satuan</label>
                            <!-- Input harga diedit sebagai disabled agar data historis terjaga -->
                            <input type="number" class="form-control bg-light edit-harga" name="harga_jual" value="<?= ($item['harga_jual']) ?>" disabled>
                        </div>
                        <div class="col-6 mb-3">
                            <label class="form-label">Jumlah Jual</label>
                            <input type="number" class="form-control edit-jumlah" name="jumlah_jual" value="<?= ($item['jumlah_jual']) ?>" min="1" required>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-6">
                            <label class="form-label">Tanggal</label>
                            <input type="date" class="form-control" name="tanggal_jual" value="<?= ($item['tanggal_jual']) ?>" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label">Waktu</label>
                            <input type="time" class="form-control" name="waktu_jual" value="<?= ($item['waktu_jual']) ?>" step="1" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer p-2">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning btn-sm">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL HAPUS -->
    <div class="modal fade" id="modalHapus<?= ($item['id']) ?>" tabindex="-1">
        <div class="modal-dialog modal-sm">
            <form action="<?= ($BASE) ?>/penjualan/hapus" method="POST" class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title fs-6"><i class="fa-solid fa-triangle-exclamation"></i> Konfirmasi Batal</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center">
                    <input type="hidden" name="id" value="<?= ($item['id']) ?>">
                    <p class="mb-0">Hapus riwayat penjualan <strong><?= ($item['nama_produk']) ?></strong>?<br><small class="text-success">Stok produk akan dikembalikan.</small></p>
                </div>
                <div class="modal-footer p-2 d-flex justify-content-center">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger btn-sm">Ya, Hapus!</button>
                </div>
            </form>
        </div>
    </div>
<?php endforeach; ?>