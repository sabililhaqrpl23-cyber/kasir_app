<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-truck"></i> Data Supplier</h2>
    <a href="<?= BASE_URL ?>supplier/create" class="btn btn-success">
        <i class="fas fa-plus"></i> Tambah Supplier
    </a>
</div>

<?php if(isset($_SESSION['success'])): ?>
    <div class="alert alert-success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
<?php endif; ?>

<?php if(isset($_SESSION['error'])): ?>
    <div class="alert alert-danger"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
<?php endif; ?>

<div class="card shadow">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Nama Supplier</th>
                        <th>Telepon</th>
                        <th>Email</th>
                        <th>Alamat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach($suppliers as $sup): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($sup['supplier_name']) ?></td>
                        <td><?= htmlspecialchars($sup['phone'] ?? '-') ?></td>
                        <td><?= htmlspecialchars($sup['email'] ?? '-') ?></td>
                        <td><?= htmlspecialchars($sup['address'] ?? '-') ?></td>
                        <td>
                            <a href="<?= BASE_URL ?>supplier/edit/<?= $sup['id'] ?>" class="btn btn-sm btn-warning">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <a href="<?= BASE_URL ?>supplier/delete/<?= $sup['id'] ?>" 
                               class="btn btn-sm btn-danger"
                               onclick="return confirm('Yakin hapus supplier ini?')">
                                <i class="fas fa-trash"></i> Hapus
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