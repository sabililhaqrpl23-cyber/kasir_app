<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

<h2>Data Produk</h2>
<a href="<?= BASE_URL ?>product/create" class="btn btn-success mb-3">Tambah Produk</a>

<?php if(isset($_SESSION['success'])): ?>
    <div class="alert alert-success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
<?php endif; ?>

<table class="table table-bordered">
    <thead class="table-dark">
        <tr><th>ID</th><th>Kode</th><th>Nama</th><th>Harga</th><th>Stok</th><th>Aksi</th></tr>
    </thead>
    <tbody>
        <?php if(isset($products) && !empty($products)): ?>
            <?php foreach($products as $p): ?>
            <tr>
                <td><?= $p['id'] ?></td>
                <td><?= $p['product_code'] ?></td>
                <td><?= $p['product_name'] ?></td>
                <td>Rp <?= number_format($p['selling_price']) ?></td>
                <td><?= $p['stock'] ?></td>
                <td>>
                    <a href="<?= BASE_URL ?>product/edit/<?= $p['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                    <a href="<?= BASE_URL ?>product/delete/<?= $p['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin?')">Hapus</a>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="6" class="text-center">Belum ada data</td></tr>
        <?php endif; ?>
    </tbody>
</table>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>