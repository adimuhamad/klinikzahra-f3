<div>
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h2><i class="fa-solid fa-list text-primary me-2"></i>Daftar Produk</h2>
            <p class="text-muted">Kelola data obat dan produk medis.</p>
        </div>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambah">
            <i class="fa-solid fa-plus me-1"></i> Tambah Produk
        </button>
    </div>

    <div class="card shadow-sm mt-3">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-striped align-middle datatable" data-order='[[ 1, "asc" ]]'>
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Nama Produk</th>
                            <th>Jenis Produk</th>
                            <th>Harga Beli</th>
                            <th>Harga Jual</th>
                            <th>Laba</th>
                            <th>Stok</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $counter='1'; ?>
                        <?php foreach (($isi_tabel?:[]) as $item): ?>
                            <tr>
                                <td><?= ($counter) ?></td>
                                <td><?= ($item['nama_produk']) ?></td>
                                <td><span class="badge bg-info text-dark"><?= ($item['jenis_produk']) ?></span></td>
                                
                                <!-- Kolom Harga Beli -->
                                <td>
                                    <!-- Jika nilainya setrip, cetak setrip. Jika angka, formatkan. -->
                                    <?php if ($item['harga_beli'] === '-'): ?>
                                        -
                                        <?php else: ?>Rp. <?= (number_format($item['harga_beli'], 0, ',', '.')) ?>,-
                                    <?php endif; ?>
                                </td>

                                <!-- Kolom Harga Jual -->
                                <td>Rp. <?= (number_format($item['harga_jual'], 0, ',', '.')) ?>,-</td>
                                
                                <!-- Kolom Laba -->
                                <td>
                                    <?php if ($item['laba'] === '-'): ?>
                                        -
                                        <?php else: ?>
                                            <!-- Kita beri warna teks merah jika labanya minus (rugi) -->
                                            <span class="<?= ($item['laba'] < 0 ? 'text-danger fw-bold' : 'text-success fw-bold') ?>">
                                                Rp. <?= (number_format($item['laba'], 0, ',', '.')) ?>,-
                                            </span>
                                        
                                    <?php endif; ?>
                                </td>
                                
                                <!-- Kolom Stok -->
                                <td><?= ($item['stok']) ?></td>
                                
                                <td>
                                    <!-- Tombol Edit dan Hapus -->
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

<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog">
        <form action="<?= ($BASE) ?>/produk/tambah" method="POST" class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title"><i class="fa-solid fa-plus"></i> Tambah Produk Baru</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Nama Produk</label>
                    <input type="text" class="form-control" name="nama_produk" placeholder="Misal: Paracetamol" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Jenis Produk</label>
					<select class="form-select" name="jenis_produk" required>
					    <option value="" disabled selected>-- Pilih Kategori --</option>
					    <?php foreach (($kategori_list?:[]) as $kat): ?>
					        <option value="<?= ($kat['nama_kategori']) ?>"><?= ($kat['nama_kategori']) ?></option>
					    <?php endforeach; ?>
					</select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Harga Jual</label>
                    <input type="number" class="form-control" name="harga_jual" placeholder="Misal: 15000" min="0" step="100" required>
                </div>
                <div class="alert alert-info py-2">
                    <small><i class="fa-solid fa-circle-info me-1"></i> Stok awal otomatis 0, tambah stok di halaman Restok Produk.</small>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Data</button>
            </div>
        </form>
    </div>
</div>

<?php foreach (($isi_tabel?:[]) as $item): ?>
    
    <div class="modal fade" id="modalEdit<?= ($item['id']) ?>" tabindex="-1">
        <div class="modal-dialog">
            <form action="<?= ($BASE) ?>/produk/edit" method="POST" class="modal-content">
                <div class="modal-header bg-warning">
                    <h5 class="modal-title"><i class="fa-solid fa-pen-to-square"></i> Edit Produk</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id" value="<?= ($item['id']) ?>">
                    <div class="mb-3">
                        <label class="form-label">Nama Produk</label>
                        <input type="text" class="form-control" name="nama_produk" value="<?= ($item['nama_produk']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jenis Produk</label>
                        <select class="form-select" name="jenis_produk" required>
                            <option value="" disabled selected>-- Pilih Kategori --</option>
                            <?php foreach (($kategori_list?:[]) as $kat): ?>
                                <option value="<?= ($kat['nama_kategori']) ?>" <?php if (trim($item['jenis_produk']) == trim($kat['nama_kategori'])): ?>selected<?php endif; ?>>
                                    <?= ($kat['nama_kategori'])."
" ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Harga Jual</label>
                        <input type="number" class="form-control" name="harga_jual" value="<?= ($item['harga_jual']) ?>" min="0" step="100" required>
                    </div>
                    <div class="alert alert-info py-2">
                        <small><i class="fa-solid fa-circle-info me-1"></i> Tambah stok di halaman Restok Produk.</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    <div class="modal fade" id="modalHapus<?= ($item['id']) ?>" tabindex="-1">
        <div class="modal-dialog">
            <form action="<?= ($BASE) ?>/produk/hapus" method="POST" class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title"><i class="fa-solid fa-triangle-exclamation"></i> Konfirmasi Hapus</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id" value="<?= ($item['id']) ?>">
                    <p>Apakah kamu yakin ingin menghapus produk <strong><?= ($item['nama_produk']) ?></strong>?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Ya, Hapus!</button>
                </div>
            </form>
        </div>
    </div>

<?php endforeach; ?>