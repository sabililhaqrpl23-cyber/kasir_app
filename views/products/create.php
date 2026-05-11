<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

<h2>Tambah Produk</h2>

<form method="POST" action="<?= BASE_URL ?>product/store">
    <div class="mb-3">
        <label>Kode Produk</label>
        <input type="text" name="product_code" class="form-control">
    </div>
    <div class="mb-3">
        <label>Nama Produk</label>
        <input type="text" name="product_name" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Kategori</label>
        <select name="category_id" class="form-control" required>
            <option value="">Pilih Kategori</option>
            <?php foreach($categories as $cat): ?>
            <option value="<?= $cat['id'] ?>"><?= $cat['category_name'] ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="mb-3">
        <label>Harga Beli</label>
        <input type="number" name="purchase_price" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Harga Jual</label>
        <input type="number" name="selling_price" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Stok</label>
        <input type="number" name="stock" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="<?= BASE_URL ?>product" class="btn btn-secondary">Batal</a>
</form>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>