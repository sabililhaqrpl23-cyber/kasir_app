<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

<h2 class="mb-4"><i class="fas fa-chart-line"></i> Laporan Penjualan</h2>

<!-- Statistik Cards -->
<div class="row mb-4">
    <div class="col-md-4">
        <div class="card bg-primary text-white card-stats shadow">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6>Total Transaksi</h6>
                        <h3><?= array_sum(array_column($dailySales, 'total_transactions')) ?></h3>
                    </div>
                    <i class="fas fa-shopping-cart fa-3x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-success text-white card-stats shadow">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6>Total Pendapatan</h6>
                        <h3>Rp <?= number_format(array_sum(array_column($dailySales, 'total_income'))) ?></h3>
                    </div>
                    <i class="fas fa-money-bill fa-3x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-info text-white card-stats shadow">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6>Rata-rata per Transaksi</h6>
                        <h3>Rp <?= number_format(array_sum(array_column($dailySales, 'total_income')) / max(1, array_sum(array_column($dailySales, 'total_transactions')))) ?></h3>
                    </div>
                    <i class="fas fa-chart-line fa-3x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Daily Sales -->
<div class="card shadow mb-4">
    <div class="card-header bg-dark text-white">
        <h5 class="mb-0"><i class="fas fa-calendar-day"></i> Penjualan 7 Hari Terakhir</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>Tanggal</th>
                        <th>Jumlah Transaksi</th>
                        <th>Total Pendapatan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($dailySales as $day): ?>
                    <tr>
                        <td><?= date('d/m/Y', strtotime($day['date'])) ?></td>
                        <td><?= $day['total_transactions'] ?> transaksi</td>
                        <td>Rp <?= number_format($day['total_income']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Top Products -->
<div class="card shadow mb-4">
    <div class="card-header bg-dark text-white">
        <h5 class="mb-0"><i class="fas fa-trophy"></i> Top 10 Produk Terlaris</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Nama Produk</th>
                        <th>Terjual</th>
                        <th>Total Pendapatan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach($topProducts as $p): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= $p['product_name'] ?></td>
                        <td><?= $p['total_sold'] ?> pcs</td>
                        <td>Rp <?= number_format($p['total_revenue']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Monthly Summary -->
<div class="card shadow">
    <div class="card-header bg-dark text-white">
        <h5 class="mb-0"><i class="fas fa-calendar-month"></i> Ringkasan Bulanan</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>Bulan</th>
                        <th>Jumlah Transaksi</th>
                        <th>Total Pendapatan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($monthlySummary as $month): ?>
                    <tr>
                        <td><?= date('F Y', strtotime($month['month'] . '-01')) ?></td>
                        <td><?= $month['total_transactions'] ?> transaksi</i></td>
                        <td>Rp <?= number_format($month['total_income']) ?></i></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>