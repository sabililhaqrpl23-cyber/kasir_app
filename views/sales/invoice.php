<?php
require_once __DIR__ . '/../layouts/header.php';

// Ambil pengaturan toko dari database
$settingModel = new Setting();
$storeName = $settingModel->get('store_name') ?? 'Aplikasi Kasir';
$storeAddress = $settingModel->get('store_address') ?? 'Jl. Contoh No. 123, Kota Contoh';
$storePhone = $settingModel->get('store_phone') ?? '(021) 12345678';
?>

<div class="container mt-4">
    <div class="no-print text-center mb-3">
        <a href="<?= BASE_URL ?>dashboard" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
        </a>
        <button onclick="window.print()" class="btn btn-primary">
            <i class="fas fa-print"></i> Cetak Invoice
        </button>
    </div>
    
    <div class="invoice-box" style="max-width: 500px; margin: 0 auto; padding: 20px; border: 1px solid #ddd; background: white;">
        <div class="text-center">
            <h3><?= htmlspecialchars($storeName) ?></h3>
            <p><?= nl2br(htmlspecialchars($storeAddress)) ?></p>
            <p>Telp: <?= htmlspecialchars($storePhone) ?></p>
            <hr>
        </div>
        
        <div class="row mb-3">
            <div class="col-6">
                <strong>No. Invoice:</strong> <?= $sale['invoice_number'] ?><br>
                <strong>Tanggal:</strong> <?= date('d/m/Y H:i:s', strtotime($sale['sale_date'])) ?><br>
                <strong>Kasir:</strong> <?= $sale['cashier_name'] ?>
            </div>
            <div class="col-6">
                <strong>Pelanggan:</strong> <?= $sale['customer_name'] ?? 'Umum' ?><br>
                <strong>Metode:</strong> <?= strtoupper($sale['payment_method']) ?>
            </div>
        </div>
        
        <hr>
        
        <table class="table table-sm" width="100%">
            <thead>
                <tr>
                    <th>Produk</th>
                    <th class="text-center">Qty</th>
                    <th class="text-end">Harga</th>
                    <th class="text-end">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($sale['items'] as $item): ?>
                <tr>
                    <td><?= $item['product_name'] ?></td>
                    <td class="text-center"><?= $item['qty'] ?></td>
                    <td class="text-end">Rp <?= number_format($item['price']) ?></td>
                    <td class="text-end">Rp <?= number_format($item['subtotal']) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="3" class="text-end">TOTAL:</th>
                    <th class="text-end">Rp <?= number_format($sale['total_price']) ?></th>
                </tr>
                <tr>
                    <th colspan="3" class="text-end">Bayar:</th>
                    <th class="text-end">Rp <?= number_format($sale['paid_amount']) ?></th>
                </tr>
                <tr>
                    <th colspan="3" class="text-end">Kembali:</th>
                    <th class="text-end">Rp <?= number_format($sale['change_amount']) ?></th>
                </tr>
            </tfoot>
        </table>
        
        <hr>
        
        <div class="text-center">
            <p><strong>Terima kasih telah berbelanja!</strong></p>
            <p class="small">Barang yang sudah dibeli tidak dapat dikembalikan</p>
        </div>
    </div>
</div>

<style>
    @media print {
        .no-print {
            display: none;
        }
        .invoice-box {
            border: none;
            padding: 0;
        }
    }
</style>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>