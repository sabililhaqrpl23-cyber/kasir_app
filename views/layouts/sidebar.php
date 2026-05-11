<div class="container-fluid">
    <div class="row">
        <div class="col-md-3 col-lg-2 p-0 sidebar">
            <div class="text-center py-4">
                <i class="fas fa-cash-register fa-3x text-white"></i>
                <h4 class="text-white mt-2 fw-bold">Kasir App</h4>
                <p class="text-white-50 small">Sistem Kasir Modern</p>
                <hr class="bg-white opacity-25">
            </div>
            <nav class="nav flex-column">
                <a href="<?= BASE_URL ?>dashboard" class="nav-link">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </a>
                <a href="<?= BASE_URL ?>sale/cart" class="nav-link">
                    <i class="fas fa-shopping-cart"></i> Transaksi Baru
                </a>
                <a href="<?= BASE_URL ?>sale/history" class="nav-link">
                    <i class="fas fa-history"></i> Riwayat Transaksi
                </a>
                
                <?php if(Auth::isAdmin()): ?>
                <hr class="bg-white opacity-25">
                <span class="text-white-50 small px-3 py-2">MENU ADMIN</span>
                <a href="<?= BASE_URL ?>product" class="nav-link">
                    <i class="fas fa-box"></i> Kelola Produk
                </a>
                <a href="<?= BASE_URL ?>category" class="nav-link">
                    <i class="fas fa-tags"></i> Kelola Kategori
                </a>
                <a href="<?= BASE_URL ?>supplier" class="nav-link">
                    <i class="fas fa-truck"></i> Kelola Supplier
                </a>
                <a href="<?= BASE_URL ?>report" class="nav-link">
                    <i class="fas fa-chart-line"></i> Laporan
                </a>
                <a href="<?= BASE_URL ?>setting" class="nav-link">
                    <i class="fas fa-cog"></i> Pengaturan Toko
                </a>
                <?php endif; ?>
                
                <hr class="bg-white opacity-25">
                <a href="<?= BASE_URL ?>auth/logout" class="nav-link text-danger">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </nav>
            <div class="text-center py-3 mt-auto">
                <small class="text-white-50">© 2026 Kasir App</small>
            </div>
        </div>
        <div class="col-md-9 col-lg-10 p-4">