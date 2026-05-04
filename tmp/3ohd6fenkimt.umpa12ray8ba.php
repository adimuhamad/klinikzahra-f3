<div>
    <h2><i class="fa-solid fa-chart-pie text-primary me-2"></i>Dashboard</h2>
    <p class="text-muted">Ringkasan informasi Klinik Zahra.</p>

    <div class="row mt-4">
        <div class="col-md-4 col-sm-6 mb-3">
            <div class="card text-white bg-success shadow-sm">
                <div class="card-body d-flex align-items-center">
                    <i class="fa-solid fa-boxes-stacked fa-3x me-3"></i>
                    <div>
                        <h5 class="card-title mb-0">Total Produk</h5>
                        <h2 class="mb-0"><?= ($total_produk) ?></h2>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-4 col-sm-6 mb-3">
            <div class="card text-white bg-info shadow-sm">
                <div class="card-body d-flex align-items-center">
                    <i class="fa-solid fa-cubes-stacked fa-3x me-3"></i>
                    <div>
                        <h5 class="card-title mb-0">Total Stok Tersedia</h5>
                        <h2 class="mb-0"><?= ($total_stok ?: 0) ?></h2>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>