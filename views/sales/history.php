<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-history"></i> Riwayat Transaksi</h2>
</div>

<div class="card shadow">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>No. Invoice</th>
                        <th>Tanggal</th>
                        <th>Kasir</th>
                        <th>Pelanggan</th>
                        <th>Total</th>
                        <th>Metode</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach($sales as $sale): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><strong><?= $sale['invoice_number'] ?></strong></td>
                        <td><?= date('d/m/Y H:i', strtotime($sale['sale_date'])) ?></td>
                        <td><?= $sale['cashier_name'] ?></td>
                        <td><?= $sale['customer_name'] ?? 'Umum' ?></td>
                        <td>Rp <?= number_format($sale['total_price']) ?></td>
                        <td><?= strtoupper($sale['payment_method']) ?></td>
                        <td>
                            <a href="<?= BASE_URL ?>sale/invoice/<?= $sale['id'] ?>" class="btn btn-sm btn-primary">
                                <i class="fas fa-receipt"></i> Detail
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>