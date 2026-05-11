<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

<div class="card shadow">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0">
            <i class="fas <?= isset($category) ? 'fa-edit' : 'fa-plus' ?>"></i> 
            <?= isset($category) ? 'Edit Kategori' : 'Tambah Kategori Baru' ?>
        </h5>
    </div>
    <div class="card-body">
        <form method="POST" action="<?= BASE_URL . (isset($category) ? 'category/update/' . $category['id'] : 'category/store') ?>">
            <div class="mb-3">
                <label class="form-label">Nama Kategori <span class="text-danger">*</span></label>
                <input type="text" name="category_name" class="form-control" 
                       value="<?= isset($category) ? htmlspecialchars($category['category_name']) : '' ?>" required>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Deskripsi</label>
                <textarea name="description" class="form-control" rows="3"><?= isset($category) ? htmlspecialchars($category['description'] ?? '') : '' ?></textarea>
            </div>
            
            <div class="d-flex justify-content-between">
                <a href="<?= BASE_URL ?>category" class="btn btn-secondary">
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