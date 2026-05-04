<div>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2><i class="fa-solid fa-truck-fast text-primary me-2"></i>Pengadaan Produk</h2>
            <p class="text-muted">Kelola data barang masuk dan pemasok (supplier).</p>
        </div>
        <button class="btn btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambah">
            <i class="fa-solid fa-plus me-1"></i> Catat Restok
        </button>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-striped align-middle datatable" data-order='[[ 6, "desc" ]]'>
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Nama Produk</th>
                            <th>Pemasok</th>
                            <th>Harga Satuan</th>
                            <th>Jumlah</th>
                            <th>Harga Pak</th>
                            <th>Tanggal</th>
                            <th>Pukul</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $counter='1'; ?>
                        <?php foreach (($isi_tabel?:[]) as $item): ?>
                            <tr>
                                <td><?= ($counter) ?></td>
                                <td><?= ($item['nama_produk']) ?></td>
                                <td><?= ($item['pemasok']) ?></td>
                                <td>Rp. <?= (number_format($item['harga_beli'], 0, ',', '.')) ?>,-</td>
                                <td><span class="badge bg-success"><?= ($item['restok']) ?></span></td>
                                <td>Rp. <?= (number_format($item['harga_pak'], 0, ',', '.')) ?>,-</td>
                                <td><i class="fa-regular fa-calendar text-muted me-1"></i> <?= (date('d-m-Y', strtotime($item['tanggal_restok']))) ?></td>
                                <td><i class="fa-regular fa-clock text-muted me-1"></i> <?= ($item['waktu_restok']) ?></td>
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

<!-- ================= AREA MODAL (DI LUAR TABEL) ================= -->

<!-- MODAL TAMBAH -->
<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form action="<?= ($BASE) ?>/restok/tambah" method="POST" class="modal-content form-kalkulasi">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title fs-6"><i class="fa-solid fa-plus"></i> Catat Pengadaan Baru</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nama Produk</label>
                        <select class="form-select" name="nama_produk" required>
                            <option value="" disabled selected>-- Pilih Produk --</option>
                            <?php foreach (($produk_list?:[]) as $prod): ?>
                                <option value="<?= ($prod['nama_produk']) ?>"><?= ($prod['nama_produk']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nama Pemasok</label>
                        <select class="form-select" name="pemasok" required>
                            <option value="" disabled selected>-- Pilih Pemasok --</option>
                            <?php foreach (($pemasok_list?:[]) as $sup): ?>
                                <option value="<?= ($sup['nama_pemasok']) ?>"><?= ($sup['nama_pemasok']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="row bg-light p-2 rounded mb-3 border">
                    <div class="col-md-4 mb-3 mb-md-0">
                        <label class="form-label">Harga Beli Satuan</label>
                        <input type="number" class="form-control calc-beli" name="harga_beli" min="0" step="100" required>
                    </div>
                    <div class="col-md-4 mb-3 mb-md-0">
                        <label class="form-label">Jumlah Satuan</label>
                        <input type="number" class="form-control calc-qty" name="restok" min="1" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Harga Pak</label>
                        <input type="number" class="form-control calc-pak" name="harga_pak" min="0" step="100" required>
                    </div>
                </div>
                <label class="form-label">Tanggal & Waktu Restok</label>
                <div class="row gx-2 mb-3">
                    <div class="col-5">
                        <input type="date" class="form-control" name="tanggal_restok" required>
                    </div>
                    <div class="col-4">
                        <input type="time" class="form-control" name="waktu_restok" step="1" required>
                    </div>
                    <div class="col-3">
                        <button type="button" class="btn btn-outline-primary w-100 btn-terkini"><i class="fa-solid fa-bolt"></i> Terkini</button>
                    </div>
                </div>
            </div>
            <div class="modal-footer p-2">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary btn-sm">Simpan Data</button>
            </div>
        </form>
    </div>
</div>

<!-- PERULANGAN MODAL EDIT & HAPUS -->
<?php foreach (($isi_tabel?:[]) as $item): ?>
    
    <!-- MODAL EDIT -->
    <div class="modal fade" id="modalEdit<?= ($item['id']) ?>" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <form action="<?= ($BASE) ?>/restok/edit" method="POST" class="modal-content form-kalkulasi">
                <div class="modal-header bg-warning">
                    <h5 class="modal-title fs-6"><i class="fa-solid fa-pen-to-square"></i> Edit Data Pengadaan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id" value="<?= ($item['id']) ?>">
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nama Produk</label>
                            <input type="text" class="form-control bg-light" name="nama_produk" value="<?= ($item['nama_produk']) ?>" readonly>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nama Pemasok</label>
                            <select class="form-select" name="pemasok" required>
                                <?php foreach (($pemasok_list?:[]) as $sup): ?>
                                    <option value="<?= ($sup['nama_pemasok']) ?>" <?php if (trim($item['pemasok']) == trim($sup['nama_pemasok'])): ?>selected<?php endif; ?>><?= ($sup['nama_pemasok']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    
                    <div class="row bg-light p-2 rounded mb-3 border">
                        <div class="col-md-4 mb-3 mb-md-0">
                            <label class="form-label">Harga Beli Satuan</label>
                            <input type="number" class="form-control calc-beli" name="harga_beli" value="<?= ($item['harga_beli']) ?>" min="0" step="100" required>
                        </div>
                        <div class="col-md-4 mb-3 mb-md-0">
                            <label class="form-label">Jumlah Satuan</label>
                            <input type="number" class="form-control calc-qty" name="restok" value="<?= ($item['restok']) ?>" min="1" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Harga Pak</label>
                            <input type="number" class="form-control calc-pak" name="harga_pak" value="<?= ($item['harga_pak']) ?>" min="0" step="100" required>
                        </div>
                    </div>

                    <label class="form-label">Tanggal & Waktu Restok</label>
                    <div class="row gx-2 mb-3">
                        <div class="col-5">
                            <input type="date" class="form-control" name="tanggal_restok" value="<?= ($item['tanggal_restok']) ?>" required>
                        </div>
                        <div class="col-4">
                            <input type="time" class="form-control" name="waktu_restok" step="1" value="<?= ($item['waktu_restok']) ?>" required>
                        </div>
                        <div class="col-3">
                            <button type="button" class="btn btn-outline-primary w-100 btn-terkini"><i class="fa-solid fa-bolt"></i> Terkini</button>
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
            <form action="<?= ($BASE) ?>/restok/hapus" method="POST" class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title fs-6"><i class="fa-solid fa-triangle-exclamation"></i> Konfirmasi Hapus</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center">
                    <input type="hidden" name="id" value="<?= ($item['id']) ?>">
                    <p class="mb-0">Hapus data pengadaan <strong><?= ($item['nama_produk']) ?></strong>?</p>
                </div>
                <div class="modal-footer p-2 d-flex justify-content-center">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger btn-sm">Ya, Hapus!</button>
                </div>
            </form>
        </div>
    </div>

<?php endforeach; ?>