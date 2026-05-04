<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Klinik Zahra - <?= ($judul_halaman) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= ($BASE) ?>/assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
</head>
<body>
    <div class="container-fluid p-0 d-flex vh-100 overflow-hidden">
        
        <div id="sidebar" class="bg-dark text-white d-flex flex-column transition-sidebar">
            <script>
                if (localStorage.getItem('sidebarState') === 'collapsed') {
                    document.getElementById('sidebar').classList.add('collapsed');
                }
            </script>

            <div class="d-flex align-items-center p-3 border-bottom border-secondary brand-container" style="height: 56px;">
                <div class="icon-wrapper d-flex justify-content-center">
                    <i class="fa-solid fa-notes-medical text-success fs-4"></i>
                </div>
                <span class="fs-5 fw-bold sidebar-text ms-2">Klinik Zahra</span>
            </div>
            
            <ul class="nav nav-pills flex-column mb-auto w-100 mt-2" id="menu">
                <li class="nav-item w-100">
                    <a href="<?= ($BASE) ?>/" class="nav-link text-white d-flex align-items-center py-2 px-3 <?= ($menu_aktif == 'dashboard' ? 'active' : '') ?>" title="Dashboard">
                        <div class="icon-wrapper d-flex justify-content-center">
                            <i class="fa-solid fa-house fs-5"></i>
                        </div>
                        <span class="sidebar-text ms-2">Dashboard</span>
                    </a>
                </li>
                <li class="nav-item w-100">
                    <a href="<?= ($BASE) ?>/produk" class="nav-link text-white d-flex align-items-center py-2 px-3 mt-2 <?= ($menu_aktif == 'produk' ? 'active' : '') ?>" title="Daftar Produk">
                        <div class="icon-wrapper d-flex justify-content-center">
                            <i class="fa-solid fa-pills fs-5"></i>
                        </div>
                        <span class="sidebar-text ms-2">Daftar Produk</span>
                    </a>
                </li>
                <li class="nav-item w-100">
                    <a href="<?= ($BASE) ?>/kategori" class="nav-link text-white d-flex align-items-center py-2 px-3 mt-2 <?= ($menu_aktif == 'kategori' ? 'active' : '') ?>" title="Kategori Produk">
                        <div class="icon-wrapper d-flex justify-content-center">
                            <i class="fa-solid fa-tags fs-5"></i>
                        </div>
                        <span class="sidebar-text ms-2">Kategori Produk</span>
                    </a>
                </li>
                <li class="nav-item w-100">
                    <a href="<?= ($BASE) ?>/restok" class="nav-link text-white d-flex align-items-center py-2 px-3 mt-2 <?= ($menu_aktif == 'restok' ? 'active' : '') ?>" title="Restok Produk">
                        <div class="icon-wrapper d-flex justify-content-center">
                            <i class="fa-solid fa-truck-fast fs-5"></i>
                        </div>
                        <span class="sidebar-text ms-2">Restok Produk</span>
                    </a>
                </li>
                <li class="nav-item w-100">
                    <a href="<?= ($BASE) ?>/pemasok" class="nav-link text-white d-flex align-items-center py-2 px-3 mt-2 <?= ($menu_aktif == 'pemasok' ? 'active' : '') ?>" title="Pemasok Produk">
                        <div class="icon-wrapper d-flex justify-content-center">
                            <i class="fa-solid fa-building fs-5"></i>
                        </div>
                        <span class="sidebar-text ms-2">Pemasok Produk</span>
                    </a>
                </li>
                <li class="nav-item w-100">
                    <a href="<?= ($BASE) ?>/penjualan" class="nav-link text-white d-flex align-items-center py-2 px-3 mt-2 <?= ($menu_aktif == 'penjualan' ? 'active' : '') ?>" title="Penjualan Produk">
                        <div class="icon-wrapper d-flex justify-content-center">
                            <i class="fa-solid fa-cart-shopping fs-5"></i>
                        </div>
                        <span class="sidebar-text ms-2">Penjualan Produk</span>
                    </a>
                </li>
            </ul>
        </div>

        <div class="d-flex flex-column flex-grow-1 overflow-hidden">
            
            <header class="d-flex justify-content-between align-items-center py-2 px-3 border-bottom bg-light z-1">
                <div class="d-flex align-items-center">
                    <button id="toggleSidebar" class="btn btn-outline-secondary btn-sm me-3"><i class="fa-solid fa-bars"></i></button>
                    <h5 class="mb-0 text-secondary fs-6">Sistem Manajemen Klinik</h5>
                </div>
                <div class="dropdown">
                    <button class="btn btn-light btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        <i class="fa-solid fa-user-doctor"></i> Admin
                    </button>
                </div>
            </header>

            <div class="overflow-auto d-flex flex-column flex-grow-1 bg-white">
                <main class="flex-grow-1 p-3">
                    <?php echo $this->render($konten_halaman,NULL,get_defined_vars(),0); ?>
                </main>

                <footer class="py-2 border-top text-center text-muted bg-light mt-auto">
                    <small>&copy; 2026 Klinik Zahra. Dibuat dengan Fat-Free Framework.</small>
                </footer>
            </div>

        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    
    <script src="<?= ($BASE) ?>/assets/js/script.js"></script>
</body>
</html>