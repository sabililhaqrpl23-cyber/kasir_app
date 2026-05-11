<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

<div class="row">
    <div class="col-md-8">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="fas fa-shopping-cart"></i> Keranjang Belanja</h5>
            </div>
            <div class="card-body">
                <?php if(isset($_SESSION['success'])): ?>
                    <div class="alert alert-success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
                <?php endif; ?>
                
                <?php if(isset($_SESSION['error'])): ?>
                    <div class="alert alert-danger"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
                <?php endif; ?>
                
                <form method="POST" action="<?= BASE_URL ?>sale/updateCart">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead class="table-dark">
                                <tr>
                                    <th>Kode</th>
                                    <th>Nama Produk</th>
                                    <th>Harga</th>
                                    <th>Jumlah</th>
                                    <th>Subtotal</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(empty($cart)): ?>
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">
                                        <i class="fas fa-inbox fa-3x d-block mb-2"></i>
                                        Keranjang kosong
                                    </td>
                                </tr>
                                <?php else: ?>
                                    <?php foreach($cart as $id => $item): ?>
                                    <tr>
                                        <td><?= $item['product_code'] ?></td>
                                        <td><?= $item['product_name'] ?></td>
                                        <td>Rp <?= number_format($item['selling_price']) ?></td>
                                        <td>
                                            <input type="number" name="qty[<?= $id ?>]" 
                                                   value="<?= $item['qty'] ?>" 
                                                   class="form-control" style="width:80px" min="1">
                                        </td>
                                        <td>Rp <?= number_format($item['selling_price'] * $item['qty']) ?></td>
                                        <td>
                                            <a href="<?= BASE_URL ?>sale/removeFromCart/<?= $id ?>" 
                                               class="btn btn-danger btn-sm"
                                               onclick="return confirm('Hapus item ini?')">
                                                <i class="fas fa-trash"></i> Hapus
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                            <tfoot class="table-info">
                                <tr>
                                    <th colspan="4" class="text-end">Total:</th>
                                    <th colspan="2">Rp <?= number_format($total) ?></th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                    
                    <?php if(!empty($cart)): ?>
                    <button type="submit" class="btn btn-warning">
                        <i class="fas fa-sync-alt"></i> Update Keranjang
                    </button>
                    <?php endif; ?>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <!-- Form Tambah Produk -->
        <div class="card shadow mb-4">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0"><i class="fas fa-plus"></i> Tambah Produk</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="<?= BASE_URL ?>sale/addToCart">
                    <div class="mb-3">
                        <label class="form-label">ID / Kode Produk</label>
                        <input type="text" name="product_id" class="form-control" placeholder="Masukkan ID produk" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jumlah</label>
                        <input type="number" name="qty" class="form-control" value="1" min="1" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-cart-plus"></i> Tambah ke Keranjang
                    </button>
                </form>
            </div>
        </div>
        
        <!-- Form Checkout -->
        <?php if(!empty($cart)): ?>
        <div class="card shadow">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0"><i class="fas fa-check"></i> Checkout</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="<?= BASE_URL ?>sale/checkout">
                    <div class="mb-3">
                        <label class="form-label">Nama Pelanggan</label>
                        <input type="text" name="customer_name" class="form-control" placeholder="Umum">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Metode Pembayaran</label>
                        <select name="payment_method" class="form-control">
                            <option value="cash">Cash</option>
                            <option value="transfer">Transfer</option>
                            <option value="qris">QRIS</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Total Bayar</label>
                        <input type="number" name="paid_amount" class="form-control" 
                               value="<?= $total ?>" required>
                    </div>
                    <button type="submit" class="btn btn-success w-100" onclick="return confirm('Lanjutkan checkout?')">
                        <i class="fas fa-check"></i> Proses Checkout
                    </button>
                </form>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>