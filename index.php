<?php 
require_once 'database.php';
$db = new Database();

if (isset($_POST['delete_id'])) {
    $db->deleteProduct($_POST['delete_id']);
    header("Location: index.php");
    exit();
}

$products = $db->getAllProducts();
require_once 'layout/web_header.php'; 
?> 

<style>
    .bg-maroon { background-color: #800000 !important; }
    .text-maroon { color: #800000 !important; }
    .card-product:hover { transform: translateY(-10px); transition: 0.3s; }
</style>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h2 class="fw-bold mb-0 text-maroon"><i class="bi bi-headset me-2"></i>Maroon Audio</h2>
            <p class="text-secondary">Premium Earphone & Sound Systems</p>
        </div>
        <a href="tambah.php" class="btn bg-maroon text-white rounded-pill px-4 shadow-sm">
            <i class="bi bi-plus-lg me-1"></i> Tambah Produk
        </a>
    </div>

    <div class="row g-4">
        <?php foreach ($products as $row): ?>
        <div class="col-12 col-md-6 col-lg-4 col-xl-3">
            <div class="card h-100 shadow-sm border-0 rounded-4 card-product">
                <div class="p-4 text-center bg-body-tertiary rounded-top-4">
                    <i class="bi bi-speaker fs-1 text-maroon"></i>
                </div>
                <div class="card-body">
                    <span class="badge bg-maroon bg-opacity-10 text-maroon mb-2"><?= htmlspecialchars($row['kategori']) ?></span>
                    <h5 class="fw-bold mb-1"><?= htmlspecialchars($row['nama_produk']) ?></h5>
                    <p class="text-muted small mb-3"><?= htmlspecialchars($row['merk']) ?></p>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="fw-bold text-maroon">Rp <?= number_format($row['harga'], 0, ',', '.') ?></span>
                        <div class="btn-group">
                            <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-warning rounded-circle me-1"><i class="bi bi-pencil"></i></a>
                            <form method="POST" class="d-inline" onsubmit="return confirm('Hapus produk ini?');">
                                <input type="hidden" name="delete_id" value="<?= $row['id'] ?>">
                                <button type="submit" class="btn btn-sm btn-outline-danger rounded-circle"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<?php require_once 'layout/web_footer.php' ?>