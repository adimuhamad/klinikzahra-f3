<div>
    <!-- Bagian Header Halaman -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2><i class="fa-solid fa-building text-primary me-2"></i>Data Pemasok</h2>
            <p class="text-muted">Kelola informasi kontak dari supplier produk kesehatan klinik.</p>
        </div>
        <button class="btn btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambahPemasok">
            <i class="fa-solid fa-plus me-1"></i> Tambah Pemasok
        </button>
    </div>

    <!-- Bagian Tabel Data -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <div class="table-responsive">
                <!-- DataTables Simple diurutkan berdasarkan kolom ke-2 (Nama Pemasok) -->
                <table class="table table-hover table-striped align-middle datatable-simple" data-order='[[ 1, "asc" ]]'>
                    <thead class="table-dark">
                        <tr>
                            <th width="5%">No</th>
                            <th>Nama Pemasok</th>
                            <th>Email</th>
                            <th>No. Telepon</th>
                            <th>Alamat</th>
                            <th width="12%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $counter='1'; ?>
                        <?php foreach (($isi_tabel?:[]) as $item): ?>
                            <tr>
                                <td><?= ($counter) ?></td>
                                <td><span class="fw-bold"><?= ($item['nama_pemasok']) ?></span></td>
                                <td><i class="fa-regular fa-envelope text-muted me-1"></i> <?= ($item['email_pemasok']) ?></td>
                                <td><i class="fa-solid fa-phone text-muted me-1"></i> <?= ($item['nomor_pemasok']) ?></td>
                                <td><?= ($item['alamat']) ?></td>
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

<!-- MODAL TAMBAH -->
<div class="modal fade" id="modalTambahPemasok" tabindex="-1">
    <div class="modal-dialog">
        <form action="<?= ($BASE) ?>/pemasok/tambah" method="POST" class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title fs-6"><i class="fa-solid fa-plus"></i> Tambah Data Pemasok</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Nama Pemasok / Perusahaan</label>
                    <input type="text" class="form-control" name="nama_pemasok" placeholder="Contoh: PT. ABC Medica" required>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Email</label>
                        <!-- type="email" otomatis melakukan validasi format email bawaan browser -->
                        <input type="email" class="form-control" name="email_pemasok" placeholder="email@contoh.com" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nomor Telepon</label>
                        <!-- type="text" digunakan agar angka 0 di depan tidak hilang -->
                        <input type="text" class="form-control" name="nomor_pemasok" placeholder="Contoh: 081234567890" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Alamat Lengkap</label>
                    <textarea class="form-control" name="alamat" rows="3" required></textarea>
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
        <div class="modal-dialog">
            <form action="<?= ($BASE) ?>/pemasok/edit" method="POST" class="modal-content">
                <div class="modal-header bg-warning">
                    <h5 class="modal-title fs-6"><i class="fa-solid fa-pen-to-square"></i> Edit Data Pemasok</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id" value="<?= ($item['id']) ?>">
                    
                    <div class="mb-3">
                        <label class="form-label">Nama Pemasok / Perusahaan</label>
                        <input type="text" class="form-control" name="nama_pemasok" value="<?= ($item['nama_pemasok']) ?>" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" name="email_pemasok" value="<?= ($item['email_pemasok']) ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nomor Telepon</label>
                            <input type="text" class="form-control" name="nomor_pemasok" value="<?= ($item['nomor_pemasok']) ?>" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Alamat Lengkap</label>
                        <textarea class="form-control" name="alamat" rows="3" required><?= ($item['alamat']) ?></textarea>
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
            <form action="<?= ($BASE) ?>/pemasok/hapus" method="POST" class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title fs-6"><i class="fa-solid fa-triangle-exclamation"></i> Konfirmasi Hapus</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center">
                    <input type="hidden" name="id" value="<?= ($item['id']) ?>">
                    <p class="mb-0">Hapus data pemasok <strong><?= ($item['nama_pemasok']) ?></strong>?</p>
                </div>
                <div class="modal-footer p-2 d-flex justify-content-center">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger btn-sm">Ya, Hapus!</button>
                </div>
            </form>
        </div>
    </div>

<?php endforeach; ?>