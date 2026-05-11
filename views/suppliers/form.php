<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

<div class="card shadow">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0">
            <i class="fas <?= isset($supplier) ? 'fa-edit' : 'fa-plus' ?>"></i> 
            <?= isset($supplier) ? 'Edit Supplier' : 'Tambah Supplier Baru' ?>
        </h5>
    </div>
    <div class="card-body">
        <form method="POST" action="<?= BASE_URL . (isset($supplier) ? 'supplier/update/' . $supplier['id'] : 'supplier/store') ?>">
            <div class="mb-3">
                <label class="form-label">Nama Supplier <span class="text-danger">*</span></label>
                <input type="text" name="supplier_name" class="form-control" 
                       value="<?= isset($supplier) ? htmlspecialchars($supplier['supplier_name']) : '' ?>" required>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Telepon</label>
                <input type="text" name="phone" class="form-control" 
                       value="<?= isset($supplier) ? htmlspecialchars($supplier['phone'] ?? '') : '' ?>">
            </div>
            
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" 
                       value="<?= isset($supplier) ? htmlspecialchars($supplier['email'] ?? '') : '' ?>">
            </div>
            
            <div class="mb-3">
                <label class="form-label">Alamat</label>
                <textarea name="address" class="form-control" rows="3"><?= isset($supplier) ? htmlspecialchars($supplier['address'] ?? '') : '' ?></textarea>
            </div>
            
            <div class="d-flex justify-content-between">
                <a href="<?= BASE_URL ?>supplier" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Simpan
                </button>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>