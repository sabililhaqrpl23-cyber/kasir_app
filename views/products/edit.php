<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

<div class="card shadow">
    <div class="card-header bg-warning">
        <h5 class="mb-0"><i class="fas fa-edit"></i> Edit Produk</h5>
    </div>
    <div class="card-body">
        <form method="POST" action="<?= BASE_URL ?>product/update/<?= $product['id'] ?>">
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Kode Produk</label>
                        <input type="text" class="form-control" value="<?= $product['product_code'] ?>" disabled>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Nama Produk <span class="text-danger">*</span></label>
                        <input type="text" name="product_name" class="form-control" 
                               value="<?= htmlspecialchars($product['product_name']) ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Kategori <span class="text-danger">*</span></label>
                        <select name="category_id" class="form-control" required>
                            <option value="">Pilih Kategori</option>
                            <?php foreach($categories as $cat): ?>
                            <option value="<?= $cat['id'] ?>" <?= $cat['id'] == $product['category_id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($cat['category_name']) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Supplier</label>
                        <select name="supplier_id" class="form-control">
                            <option value="">Pilih Supplier</option>
                            <?php foreach($suppliers as $sup): ?>
                            <option value="<?= $sup['id'] ?>" <?= $sup['id'] == $product['supplier_id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($sup['supplier_name']) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Harga Beli (Rp) <span class="text-danger">*</span></label>
                        <input type="number" name="purchase_price" class="form-control" 
                               value="<?= $product['purchase_price'] ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Harga Jual (Rp) <span class="text-danger">*</span></label>
                        <input type="number" name="selling_price" class="form-control" 
                               value="<?= $product['selling_price'] ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Stok <span class="text-danger">*</span></label>
                        <input type="number" name="stock" class="form-control" 
                               value="<?= $product['stock'] ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Satuan</label>
                        <input type="text" name="unit" class="form-control" 
                               value="<?= $product['unit'] ?>">
                    </div>
                </div>
                
                <div class="col-12">
                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="description" class="form-control" rows="3"><?= htmlspecialchars($product['description'] ?? '') ?></textarea>
                    </div>
                </div>
            </div>
            
            <div class="d-flex justify-content-between">
                <a href="<?= BASE_URL ?>product" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Update
                </button>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>