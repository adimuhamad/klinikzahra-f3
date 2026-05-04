<div>
    <div class="mb-4">
        <h2><i class="fa-solid fa-tags text-primary me-2"></i>Kategori Produk</h2>
        <p class="text-muted">Kelola pengelompokan jenis obat dan produk medis.</p>
    </div>

    <div class="row">
        
        <div class="col-md-8 mb-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped align-middle datatable-simple" data-order='[[ 1, "asc" ]]'>
                            <thead class="table-dark">
                                <tr>
                                    <th width="10%">No</th>
                                    <th>Nama Kategori</th>
                                    <th width="20%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $counter='1'; ?>
                                <?php foreach (($isi_tabel?:[]) as $item): ?>
                                    <tr>
                                        <td><?= ($counter) ?></td>
                                        <td><?= ($item['nama_kategori']) ?></td>
                                        <td>
                                            <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#modalEditKat<?= ($item['id']) ?>"><i class="fa-solid fa-pen-to-square"></i></button>
                                            <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#modalHapusKat<?= ($item['id']) ?>"><i class="fa-solid fa-trash"></i></button>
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

        <div class="col-md-4 mb-4">
            <div class="card shadow-sm sticky-top" style="top: 20px;">
                <div class="card-header bg-primary text-white py-3">
                    <h5 class="mb-0 fs-6"><i class="fa-solid fa-plus me-2"></i>Tambah Kategori</h5>
                </div>
                <div class="card-body">
                    <form action="<?= ($BASE) ?>/kategori/tambah" method="POST">
                        <div class="mb-3">
                            <label class="form-label">Nama Kategori Baru</label>
                            <input type="text" class="form-control" name="nama_kategori" placeholder="Misal: Alat Medis" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fa-solid fa-floppy-disk me-1"></i> Simpan Data
                        </button>
                    </form>
                </div>
            </div>
        </div>
        
    </div>
</div>

<?php foreach (($isi_tabel?:[]) as $item): ?>
    
    <div class="modal fade" id="modalEditKat<?= ($item['id']) ?>" tabindex="-1">
        <div class="modal-dialog modal-sm">
            <form action="<?= ($BASE) ?>/kategori/edit" method="POST" class="modal-content">
                <div class="modal-header bg-warning">
                    <h5 class="modal-title fs-6"><i class="fa-solid fa-pen-to-square"></i> Edit Kategori</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id" value="<?= ($item['id']) ?>">
                    <div class="mb-3">
                        <label class="form-label">Nama Kategori</label>
                        <input type="text" class="form-control" name="nama_kategori" value="<?= ($item['nama_kategori']) ?>" required>
                    </div>
                </div>
                <div class="modal-footer p-2">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning btn-sm">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <div class="modal fade" id="modalHapusKat<?= ($item['id']) ?>" tabindex="-1">
        <div class="modal-dialog modal-sm">
            <form action="<?= ($BASE) ?>/kategori/hapus" method="POST" class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title fs-6"><i class="fa-solid fa-triangle-exclamation"></i> Hapus Kategori</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center">
                    <input type="hidden" name="id" value="<?= ($item['id']) ?>">
                    <p class="mb-0">Hapus kategori <br><strong><?= ($item['nama_kategori']) ?></strong>?</p>
                </div>
                <div class="modal-footer p-2 d-flex justify-content-center">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger btn-sm">Ya, Hapus!</button>
                </div>
            </form>
        </div>
    </div>

<?php endforeach; ?>