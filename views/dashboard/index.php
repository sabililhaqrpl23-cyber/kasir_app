<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

<?php
$isAdmin = Auth::isAdmin();
$user = $_SESSION['user']['username'] ?? 'User';
?>

<!-- Welcome Banner -->
<div class="welcome-banner">
    <div class="row align-items-center">
        <div class="col-md-8">
            <h2 class="fw-bold mb-2">
                <i class="fas fa-smile-wink"></i> Selamat Datang, <?= htmlspecialchars($user) ?>!
            </h2>
            <p class="mb-0 opacity-75">Senang melihat Anda kembali. Semoga hari Anda menyenangkan!</p>
        </div>
        <div class="col-md-4 text-end">
            <i class="fas fa-chart-line fa-4x opacity-50"></i>
        </div>
    </div>
</div>

<!-- Stats Cards -->
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card card-stats bg-gradient-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="mb-1 opacity-75">Total Produk</p>
                        <h2 class="mb-0 fw-bold"><?= number_format($productCount ?? 0) ?></h2>
                    </div>
                    <div class="rounded-circle bg-white bg-opacity-25 p-3">
                        <i class="fas fa-box fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card card-stats bg-gradient-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="mb-1 opacity-75">Transaksi Hari Ini</p>
                        <h2 class="mb-0 fw-bold"><?= number_format($todaySales['count'] ?? 0) ?></h2>
                    </div>
                    <div class="rounded-circle bg-white bg-opacity-25 p-3">
                        <i class="fas fa-shopping-cart fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card card-stats bg-gradient-info text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="mb-1 opacity-75">Pendapatan Hari Ini</p>
                        <h2 class="mb-0 fw-bold">Rp <?= number_format($todaySales['total'] ?? 0) ?></h2>
                    </div>
                    <div class="rounded-circle bg-white bg-opacity-25 p-3">
                        <i class="fas fa-money-bill-wave fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card card-stats bg-gradient-warning text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="mb-1 opacity-75">Bulan Ini</p>
                        <h2 class="mb-0 fw-bold">Rp <?= number_format($monthlySales['total'] ?? 0) ?></h2>
                    </div>
                    <div class="rounded-circle bg-white bg-opacity-25 p-3">
                        <i class="fas fa-calendar-alt fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions & Recent Sales -->
<div class="row g-4">
    <div class="col-md-4">
        <div class="card h-100 border-0 shadow-sm">
            <div class="card-header bg-white border-0 pt-4">
                <h5 class="fw-bold"><i class="fas fa-bolt text-primary"></i> Aksi Cepat</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-3">
                    <a href="<?= BASE_URL ?>sale/cart" class="btn btn-primary btn-custom">
                        <i class="fas fa-cart-plus me-2"></i> Transaksi Baru
                    </a>
                    
                    <?php if($isAdmin): ?>
                    <!-- Menu khusus ADMIN -->
                    <a href="<?= BASE_URL ?>product/create" class="btn btn-success btn-custom">
                        <i class="fas fa-plus me-2"></i> Tambah Produk
                    </a>
                    <a href="<?= BASE_URL ?>report" class="btn btn-info btn-custom text-white">
                        <i class="fas fa-chart-line me-2"></i> Lihat Laporan
                    </a>
                    <?php else: ?>
                    <!-- Menu khusus KASIR -->
                    <a href="<?= BASE_URL ?>sale/history" class="btn btn-secondary btn-custom">
                        <i class="fas fa-history me-2"></i> Riwayat Transaksi
                    </a>
                    <button class="btn btn-outline-secondary btn-custom" disabled>
                        <i class="fas fa-lock me-2"></i> Fitur Terbatas (Hubungi Admin)
                    </button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 pt-4">
                <h5 class="fw-bold"><i class="fas fa-clock text-primary"></i> Transaksi Terbaru</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>No. Invoice</th>
                                <th>Tanggal</th>
                                <th>Kasir</th>
                                <th>Total</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(isset($recentSales) && !empty($recentSales)): ?>
                                <?php foreach($recentSales as $sale): ?>
                                <tr>
                                    <td><span class="fw-bold"><?= $sale['invoice_number'] ?></span></td>
                                    <td><?= date('d/m/Y H:i', strtotime($sale['sale_date'])) ?></td>
                                    <td><?= $sale['cashier_name'] ?></td>
                                    <td>Rp <?= number_format($sale['total_price']) ?></td>
                                    <td><span class="badge bg-success">Selesai</span></td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">
                                        <i class="fas fa-inbox fa-3x mb-2 d-block"></i>
                                        Belum ada transaksi
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .bg-gradient-primary { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
    .bg-gradient-success { background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); }
    .bg-gradient-info { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); }
    .bg-gradient-warning { background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); }
    .card-stats { border-radius: 20px; }
    .btn-custom { border-radius: 10px; padding: 10px 20px; font-weight: 500; transition: all 0.3s; }
    .btn-custom:hover { transform: translateY(-2px); }
    .welcome-banner {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 20px;
        padding: 30px;
        color: white;
        margin-bottom: 30px;
    }
</style>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>