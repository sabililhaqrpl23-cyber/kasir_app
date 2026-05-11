<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

<div class="card shadow">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0"><i class="fas fa-cog"></i> Pengaturan Toko</h5>
    </div>
    <div class="card-body">
        <?php if(isset($_SESSION['success'])): ?>
            <div class="alert alert-success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
        <?php endif; ?>
        
        <form method="POST" action="<?= BASE_URL ?>setting/update">
            <div class="mb-3">
                <label class="form-label">Nama Toko</label>
                <input type="text" name="store_name" class="form-control" 
                       value="<?= htmlspecialchars($settings['store_name'] ?? 'Aplikasi Kasir') ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Alamat Toko</label>
                <textarea name="store_address" class="form-control" rows="3" required><?= htmlspecialchars($settings['store_address'] ?? 'Jl. Contoh No. 123, Kota Contoh') ?></textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Nomor Telepon</label>
                <input type="text" name="store_phone" class="form-control" 
                       value="<?= htmlspecialchars($settings['store_phone'] ?? '(021) 12345678') ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Email Toko</label>
                <input type="email" name="store_email" class="form-control" 
                       value="<?= htmlspecialchars($settings['store_email'] ?? 'info@kasir.com') ?>" required>
            </div>
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Simpan Pengaturan
            </button>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>